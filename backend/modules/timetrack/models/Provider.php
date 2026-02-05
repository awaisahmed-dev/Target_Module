<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\helpers\Html; 
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use backend\modules\UserManagement\models\iUser as User;
use backend\modules\timetrack\models\query\ProviderQuery;
use backend\modules\UserManagement\models\UserProfile;
use backend\modules\general_options\models\Location;
use app\models\State;
use backend\modules\expense\models\Expense;
use backend\modules\general_options\models\RateCard;

/**
 * This is the model class for table "provider".
 *
 * @property int $id
 * @property int $organization_id
 * @property string|null $title
 * @property string|null $details
 * @property float|null $per_hour_fee
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Contract[] $contracts
 * @property DuePayments[] $duePayments
 * @property Organization $organization
 * @property TimeEntry[] $timeEntries
 */
class Provider extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'provider';
    }

    /**
     * @return ProviderQuery
     */
    public static function find()
    {
        return new ProviderQuery(get_called_class());
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'required'],
            [['organization_id', 'user_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at','state_id','supervisor_id'], 'integer'],
            [['details'], 'string'],
            [['per_hour_fee', 'per_occurence_initial_fee', 'per_occurence_follow_up_fee', 'np_supervision_fee', 'per_day_fee','student_supervision_wk'], 'number'],
            [['title','in_person'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['supervisor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['supervisor_id' => 'id']],
        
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
            'user_id' => 'User Name',
            'title' => 'Provider Label',
            'details' => 'Details',
            'per_hour_fee' => 'Per-Hr',
            'per_occurence_initial_fee'=>'Initial Visit',
            'per_occurence_follow_up_fee'=>'Follow-up Visit',
            'np_supervision_fee'=>'NP Supervision/Mo',
            'per_day_fee'=>'Per-Day',
            'in_person' =>'In-Person',
            'student_supervision_wk'=>'Student Supervision/Wk',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'state_id' => 'State',
            'supervisor_id' => 'Supervisor',
        ];
    }

    /**
     * Gets query for [[Contracts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContracts()
    {
        return $this->hasMany(Contract::className(), ['provider_id' => 'id']);
    }
    public function getRateCards()
    {
        return $this->hasMany(RateCard::className(), ['provider_id' => 'id']);
    }
    public function getSchedules()
    {
    return $this->hasMany(Schedule::class, ['provider_id' => 'id']);
    }
    public function getLocations()
    {
        // return Location::find()->leftjoin('schedule', 'schedule.location_id = location.id')
        return Location::find()->leftjoin('contract', 'contract.client_id = location.client_id')
            ->where(['location.status' => 1])
            ->andWhere(['contract.provider_id' => Yii::$app->user->provider? Yii::$app->user->provider->id: $this->id])->all();
    }

    public function getStates()
{
    return State::getStateList(); // Call the method you defined in the State model
}
// In your Provider model
public function getState()
{
    return $this->hasOne(State::class, ['id' => 'state_id']);
}

public function getSupervisor()
    {
        return $this->hasOne(Provider::class, ['id' => 'supervisor_id']);
    }


    public function getSubordinates()
    {
        return $this->hasMany(Provider::class, ['supervisor_id' => 'id']);
    }

    
    public function getSubordinateLinks()
    {
        if ($this->subordinates) {
            return array_map(function($subordinate) {
                return Html::a($subordinate->title, ['view', 'id' => $subordinate->id]);
            }, $this->subordinates);
        }
        return ['No providers assigned under supervision.'];
    }

    /**
     * Gets query for [[Credentials]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCredentials()
    {
        return $this->hasMany(Credentials::className(), ['provider_id' => 'id'])->where(['status' => 1]);
    }

    /**
     * Gets query for [[DuePayments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDuePayments()
    {
        return $this->hasMany(DuePayments::className(), ['provider_id' => 'id']);
    }
    /**
     * Gets query for [[Expense]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expense::className(), ['expense_report_by_user' => 'user_id']);
    }

    /**
     * Gets query for [[Organization]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * Gets query for [[TimeEntries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['provider_id' => 'id']);
    }

    public function getNewTimeEntries($isLocked = 0, $status=1)
    {   $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        return $this->hasMany(TimeEntry::className(), ['provider_id' => 'id'])->where(['status' => $status, 'is_locked'=>$isLocked])
        ->andWhere(['Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear])
        ;
    }

    public function getActiveHours()
    {
        // return $this->timeEntries->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600')->where(['status' => 1, 'is_locked'=>0]);
        return $this->getNewTimeEntries()
        ->where(['provider_id' => $this->id])
        ->andWhere(['status' => 1, 'is_locked'=>0])
        ->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600')
        ;
    }

    
    public function getNewExpenses($isLocked = 0, $status=2)
    {   $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        return $this->hasMany(Expense::className(), ['expense_report_by_user' => 'user_id'])->where(['status' => $status, 'is_approved'=>1, 'is_locked'=>$isLocked])
        ->andWhere(['Month(date)' => $lastMonth, 'Year(date)' => $monthYear])
        ;
    }
    // public function getCellNumber()
    // {
    //     $profile = UserProfile::findOne(['user_id' => $this->user_id]);
    //     return $profile ? $profile->cell_number : 'Not Available';
    // }
    public function getDuePaymentsAmount()
    {   $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        //return $this->activeHours*$this->provider_fee;
        return $this->getNewTimeEntries()
        ->where(['provider_id' => $this->id])
        ->andWhere(['status' => 5, 'is_locked'=>0])
        ->andWhere(['Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear])// Added to filter only last month
        ->sum('total_fee+addon_sum')
        // ->sum('((UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600)*provider_fee')
        ;

    }
    public function getTotalFeeSum()
    {
        //return $this->activeHours*$this->provider_fee;
        return $this->getNewTimeEntries()
        ->where(['provider_id' => $this->id])
        ->andWhere(['status' => 5, 'is_locked'=>0])
        ->sum('total_fee')
        ;

    }

    public function getAddonSum()
    {
        //return $this->activeHours*$this->provider_fee;
        return $this->getNewTimeEntries()
        ->where(['provider_id' => $this->id])
        ->andWhere(['status' => 5, 'is_locked'=>0])
        ->sum('addon_sum')
        ;

    }
    public function getTotalSum()
    {
        //return $this->activeHours*$this->provider_fee;
        return $this->getAddonSum()+$this->getTotalFeeSum()
        ;

    }

    

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
        }

        return parent::beforeSave($insert);
    }
}
