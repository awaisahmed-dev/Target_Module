<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use backend\modules\general_options\models\Location;

/**
 * This is the model class for table "service_feedback".
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $provider_id
 * @property int|null $time_entry_id
 * @property string|null $time_entry_date
 * @property int|null $scheduled_patients
 * @property int|null $new_patients
 * @property int|null $follow_up
 * @property int|null $no_show
 * @property int|null $canceled_patients
 * @property int|null $unutilized_time
 * @property string|null $details
 * @property int|null $is_private
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Organization $organization
 * @property Provider $provider
 * @property TimeEntry $timeEntry
 */
class ServiceFeedback extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'service_feedback';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['time_entry_date', 'provider_id', 'location_id'], 'required'],
            [['organization_id', 'location_id', 'provider_id', 'time_entry_id', 'scheduled_patients', 'new_patients', 'follow_up', 'no_show', 'no_show_new', 'canceled_patients', 'unutilized_time', 'is_private', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['time_entry_date'], 'safe'],
            [['duration'], 'number'],
            [['details'], 'string'],
            ['time_entry_date', 'validateOverlap'],
            ['time_entry_date', 'limitOlderDates'],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
            [['time_entry_id'], 'exist', 'skipOnError' => true, 'targetClass' => TimeEntry::className(), 'targetAttribute' => ['time_entry_id' => 'id']],
        ];
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];    
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'organization_id' => 'Organization ID',
            'provider_id' => 'Provider ID',
            'time_entry_id' => 'Time Entry ID',
            'duration' => 'Hrs Worked',
            'time_entry_date' => 'Time Entry Date',
            'scheduled_patients' => 'Scheduled Patients',
            'new_patients' => 'New Patients',
            'follow_up' => 'Follow Up',
            'no_show_new' => 'New - No Show',
            'no_show' => 'F/U - No Show',
            'unutilized_time' => 'Unutilized Units', //changed lable as requested by PMPI staff
            'details' => 'Details',
            'is_private' => 'Is Private',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Organization]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\OrganizationQuery
     */
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    /**
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ProviderQuery
     */
    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'provider_id']);
    }
    /**
     * Gets query for [[Location]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ProviderQuery
     */
    public function getLocation()
    {
        return $this->hasOne(Location::className(), ['id' => 'location_id']);
    }

    /**
     * Gets query for [[TimeEntry]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\TimeEntryQuery
     */
    public function getTimeEntry()
    {
        return $this->hasOne(TimeEntry::className(), ['id' => 'time_entry_id']);
    }

    public function validateOverlap($attribute, $params)
    {
        // Skip validation if the model is new and has no ID yet
            if (!$this->hasErrors() && $this->isNewRecord) {
                $query = static::find()
                ->where(['time_entry_date' => $this->time_entry_date])
                ->andWhere(['provider_id' => $this->provider_id])
                // ->where([
                //     'and',
                //     ['<', 'start_time', $this->end_time],
                //     ['>', 'end_time', $this->start_time],
                // ])
                ->andWhere([ '!=', 'status', Schedule::STATUS_INACTIVE]);

                if (!$this->isNewRecord) {
                    $query->andWhere(['!=', 'id', $this->id]);
                }

                if ($query->exists()) {
                    $this->addError($attribute, 'The time range overlaps with an existing event.');
                }
            }
    }

    public function limitOlderDates($attribute, $params)
    {
        if(Yii::$app->user->role != 'trackAdmin' && ((time()-strtotime($this->time_entry_date))/ (60 * 60 * 24) >= 45))
            $this->addError($attribute, 'Date cannot be older than 45 days.');
    }

    public static function getWeighted($provider, $fieldName){
        $total = 0; $weighted = 0;

        foreach ($provider as $item) {
            // $total += $item[$fieldName];
            $weightedPr += $item['productivity'][$fieldName]*$item['hours'];
            
            $weightedHours += $item['hours'];
        }
        $weighted = 0;
        if($weightedHours > 0)
            $weighted = $weightedPr/$weightedHours;

        return round($weighted);
    }

    public function getUnutilizedUnits(){
        return round($this->duration * ($this->location->client->clientEvaluation?$this->location->client->clientEvaluation->getMaxFollwUpExpected(): 0))-($this->new_patients + $this->follow_up);
         // Max Expected Pts -Total Pts Seen
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\ServiceFeedbackQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\ServiceFeedbackQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

        }

        return parent::beforeSave($insert);
    }
}
