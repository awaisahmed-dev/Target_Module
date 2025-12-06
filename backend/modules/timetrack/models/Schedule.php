<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use backend\modules\general_options\models\Service;
use backend\modules\general_options\models\Location;
/**
 * This is the model class for table "schedule".
 *
 * @property int $id
 * @property int $organization_id
 * @property int $provider_id
 * @property int $client_id
 * @property int $contract_id
 * @property string|null $title
 * @property int $day_of_week
 * @property string|null $date
 * @property string|null $start_time
 * @property string|null $end_time
 * @property string|null $expiry_date
 * @property string|null $details
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Client $client
 * @property Contract $contract
 * @property Organization $organization
 * @property Provider $provider
 */
class Schedule extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const TYPES = [0 => 'Hourly', 1 => 'Per Patient', 3 => 'Fixed'];
    const WEEKDAYS = [1=> 'Monday', 2=>'Tuesday', 3=>'Wednesday', 4=>'Thursday', 5=>'Friday', 6=>'Saturday',0=> 'Sunday'];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'schedule';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[ 'provider_id', 'client_id', 'contract_id','start_time', 'end_time', 'location_id'], 'required'],
            [['start_date', 'end_date'], 'required', 'when' => function ($model) { return $model->follow_contract_dates != 1;}, 
             'whenClient' => "function (attribute, value) {
                return !$('#schedule-follow_contract_dates').is(':checked');
            }" ],

            [['day_of_week'], 'required', 'when' => function ($model) { return !isset($model->date);}, // to skip day of week validation for single date schedule
             'whenClient' => "function (attribute, value) {
                return $('#schedule-date').val()==''; ;
            }" ],

             [['start_time', 'end_time'],'validateOverlap'],

            [['service_id', 'location_id', 'organization_id', 'provider_id', 'client_id', 'contract_id', 'max_hours_allowed', 'schedule_type', 'recurrence_interval', 'follow_contract_dates', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['date', 'expiry_date', 'day_of_week', 'start_date', 'end_date'], 'safe'],
            [['details', 'instructions'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['start_time', 'end_time', 'approval_date'], 'safe'],
            [['start_time', 'end_time'], 'string', 'max' => 255, 'min' => 5, 'tooShort'=>'Time Should be like HH:MM. (Two digits for Hours)', 'message' => 'Time Should be like HH:MM. (Two digits for Hours)'],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            [['contract_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contract::className(), 'targetAttribute' => ['contract_id' => 'id']],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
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
            'organization_id' => 'Organization',
            'service_id' => 'Service',
            'provider_id' => 'Provider',
            'client_id' => 'Clinic Group/Clients',
            'contract_id' => 'Contract',
            'location_id' => 'Location',
            'title' => 'Title',
            'day_of_week' => 'Day Of Week',
            'date' => 'Date',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'expiry_date' => 'Expiry Date',
            'details' => 'Details',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Service]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ServiceQuery
     */
    public function getService()
    {
        return $this->hasOne(Service::className(), ['id' => 'service_id']);
    }
    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ClientQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }

    /**
     * Gets query for [[Contract]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ContractQuery
     */
    public function getContract()
    {
        return $this->hasOne(Contract::className(), ['id' => 'contract_id']);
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
     * @return \yii\db\ActiveQuery|\backend\modules\genaral_options\models\query\LocationQuery
     */
    public function getLocation()
    {
        return $this->hasOne(Location::className(), ['id' => 'location_id']);
    }

    public function getWeekday()
    {
        return self::WEEKDAYS[$this->day_of_week];;
    }

    /**
     * Return the difference in hours between start and end time of this time entry
     *  */ 
    public function getHours() { $hours = round((strtotime($this->end_time) - strtotime($this->start_time))/60/60,2);return  $hours > 0? $hours: "N/A"; }
    public static function getRepeat() { return [0=>'Day', 1=>'Week', 2=>'Month', 3=>'Year']; }


    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\ScheduleQuery the active query used by this AR class.
     */

        public function validateOverlap($attribute, $params)
    {
        // Skip validation if the model is new and has no ID yet
        if (!$this->hasErrors() && $this->isNewRecord) {
            $query = static::find()->where([
                'and',
                ['<', 'start_time', $this->end_time],
                ['>', 'end_time', $this->start_time],
            ])
            ->andWhere(['day_of_week' => $this->day_of_week])
            ->andWhere(['follow_contract_dates' => 1])
            // ->andWhere('recurrence_interval is NULL') //validation do not work.
            ->andWhere(['contract_id' => $this->contract_id])->andWhere([ '!=', 'status', Schedule::STATUS_INACTIVE]);

            if (!$this->isNewRecord) {
                $query->andWhere(['!=', 'id', $this->id]);
            }

            if ($query->exists()) {
                $this->addError($attribute, 'The time range overlaps with an existing event.');
            }
        }
    }
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\ScheduleQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

        }
        if($this->date and $this->day_of_week== null) $this->day_of_week = date('w', strtotime($this->date));
        if($this->date and $this->schedule_type == null and $this->recurrence_interval == null){//for one time entry
                $this->day_of_week = date('w', strtotime($this->date));
                $this->start_date = $this->date;
                $this->end_date = date('Y-m-d', strtotime($this->date."1 day"));
                $this->follow_contract_dates = 0;
            }

        return parent::beforeSave($insert);
    }

    public function validateDates(){
        if(strtotime($this->end_date) <= strtotime($this->start_date)){
            $this->addError('start_date','Please give correct Start and End dates');
            $this->addError('end_date','Please give correct Start and End dates');
        }
    }
}
