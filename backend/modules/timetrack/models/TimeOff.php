<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use common\commands\SendEmailCommand;

/**
 * This is the model class for table "time_off".
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $provider_id
 * @property string|null $details
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string|null $shift
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Organization $organization
 * @property Provider $provider
 */
class TimeOff extends \yii\db\ActiveRecord
{
    public $isApproved;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'time_off';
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
    public function rules()
    {
        return [
            [['provider_id', 'start_time', 'end_time'], 'required'],
            [['organization_id', 'isApproved', 'provider_id', 'status', 'approved_by', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details'], 'string'],
            [['start_date', 'end_date', 'approved_at'], 'safe'],

            // [['start_time', 'end_time'], 'match', 'pattern' => '/^\d{2}:\d{2}(:\d{2})?$/', 'message' => 'Time should be in HH:MM format.'],
            // ['end_time', function ($attribute, $params) {
            //     if (strtotime($this->$attribute) > time()) {
            //         $this->addError($attribute, 'End time cannot be in the future.');
            //     }
            // }],           
            [['shift'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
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
            'provider_id' => 'Provider',
            'details' => 'Details',
            'start_date' => 'Start Date',
            'start_time' => 'Start Date/Time',
            'end_time' => 'End Date/Time',
            'end_date' => 'End Date',
            'shift' => 'Shift',
            'approved_at' => 'Approved At',
            'approved_by' => 'Approved By',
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
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\TimeOffQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\TimeOffQuery(get_called_class());
    }

    public function beforeSave($insert)
    {

        if (parent::beforeSave($insert)) {

            if (!isset($this->organization_id) && $insert)
                $this->organization_id = Yii::$app->user->organization->id;

        }

        if (($this->isApproved == 1 && $this->approved_by == null)) {
            $this->approved_at = date('Y-m-d H:i:s');
            $this->approved_by = Yii::$app->user->id;
        } else if ($this->isApproved == 0) {
            $this->approved_at = null;
            $this->approved_by = null;
        }

        return parent::beforeSave($insert);
    }

    public function sendEmailNotification() {
        $keyStorage = Yii::$app->keyStorage;
        
        try {
            // Only send email when a new time off request is created (not on updates)
            if ($this->isNewRecord || ($this->updated_at == $this->created_at)) {
                Yii::$app->commandBus->handle(new SendEmailCommand([
                    'subject' => Yii::t('frontend', 'New Time Off Request | #' . $this->id . ' | ' . $this->provider->title),
                    'view' => 'timeoff-requested',
                    'to' => json_decode($keyStorage->get('timetrack.'.\Yii::$app->user->identity->organization_id.'.timeoff.notificartion_to')) ,
                    'from' => [Yii::$app->params['robotEmail'] => 'PMPI Time Track'],
                    'params' => [
                        'timeoff' => $this
                    ]
                ]));
            }
        } catch (\Exception $e) {
            // Silent fail - don't block the save operation if email fails
        }
    }

    public function afterSave($insert, $changedAttributes)
    {
        // Send email notification for new time off requests
        $this->sendEmailNotification();

        $event = 'timeoff-processed';
        $flashMessage = 'Time Off request processed' . " for:" . $this->provider->title . " by:" . Yii::$app->user->username;
        if ($insert) {
            $event = 'timeoff-requested';
            $flashMessage = 'Time Off request created' . " by:" . Yii::$app->user->username;
        }

        $addToTimelineCommand = new \common\commands\AddToTimelineCommand([
            'category' => 'timeoff',
            'parent_id' => Yii::$app->user->organization->id,
            'event' => $event,
            'data' => [
                'id' => $this->owner->id,
                'approved' => $this->owner->approved_at ? 1 : 0,
                'status' => $this->owner->status,
                'content' => $flashMessage,
                'url' => "/time-track/time-off/view?id=" . $this->owner->id
            ]
        ]);
        Yii::$app->commandBus->handle($addToTimelineCommand);
        parent::afterSave($insert, $changedAttributes);
    }
}
