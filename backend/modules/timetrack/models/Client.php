<?php

namespace backend\modules\timetrack\models;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

use Yii;
use backend\modules\UserManagement\models\iUser as User;
use backend\modules\general_options\models\Location;
use app\models\State;
use backend\modules\expense\models\Expense;

/**
 * This is the model class for table "client".
 *
 * @property int $id
 * @property int $organization_id
 * @property string|null $title
 * @property string|null $details
 * @property float|null $per_hour_charge
 * @property float|null $monthly_charge
 * @property float|null $fix_charge
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $user_id
 * @property string|null $phone
 * @property string|null $website
 * @property string|null $address
 * @property string|null $city
 * @property string|null $postal_code
 * @property string|null $state
 * @property string|null $county
 * @property string|null $type
 * @property string|null $dmh_level
 * @property string|null $clinic_license
 * @property string|null $dea_status
 * @property string|null $schedule_II_IV
 * @property string|null $emr
 * @property string|null $emr_staff_id
 * @property string|null $camera_ext
 * @property string|null $polycom_ip_address
 * @property int|null $ma_user_id
 * @property int|null $client_user_id
 *
 * @property Contract[] $contracts
 * @property Invoice[] $invoices
 * @property Location[] $locations
 * @property Expense[] $expenses
 * 
 * @property Organization $organization
 * @property Schedule[] $schedules
 * @property TimeEntry[] $timeEntries
 * @property User $user
 */
class Client extends \yii\db\ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    public $ma_user; public $client_user;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title',  'state_id', 'status'], 'required'],//[['organization_id'], 'required'],
            [['organization_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at', 'ma_user_id', 'client_user_id'], 'integer'],
            [['state_id'], 'integer'],
            [['state_id'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_id' => 'id']],
            [['details', 'address'], 'string'],
            [['per_hour_charge', 'monthly_charge', 'fix_charge','per_pt','in_person'], 'number'],
            [['title', 'phone', 'website', 'city', 'fax','postal_code', 'county', 'type', 'dmh_level', 'clinic_license', 'dea_status', 'schedule_II_IV', 'emr', 'emr_staff_id', 'camera_ext', 'polycom_ip_address'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [
                ['per_hour_charge', 'monthly_charge', 'fix_charge', 'per_pt', 'in_person'], 
                'required', 
                'when' => function ($model) {
                    return empty($model->per_hour_charge) &&
                           empty($model->monthly_charge) &&
                           empty($model->fix_charge) &&
                           empty($model->per_pt) &&
                           empty($model->in_person);
                },
                'whenClient' => "function (attribute, value) {
                    return $('#model-per_hour_charge').val() === '' &&
                           $('#model-monthly_charge').val() === '' &&
                           $('#model-fix_charge').val() === '' &&
                           $('#model-per_pt').val() === '' &&
                           $('#model-in_person').val() === '';
                }",
               
            ],
            
            //[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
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
            'title' => 'Name',
            'details' => 'Details',
            'per_hour_charge' => 'Per-Hr',
            'monthly_charge' => 'Per-Mo',
            'fix_charge' => 'Per-Day',
            'per_pt' => 'Per-Pt',
            'in_person'=>'In-person',
            'phone' => 'Phone',
            'website' => 'Website',
            'address' => 'Address',
            'city' => 'City',
            'postal_code' => 'Postal Code',
            'state_id' => 'State',
            'county' => 'County',
            'type' => 'Type',
            'dmh_level' => 'DMH Level',
            'clinic_license' => 'Clinic License',
            'dea_status' => 'DEA Status',
            'schedule_II_IV' => 'Schedule II IV',
            'emr' => 'EMR',
            'emr_staff_id' => 'EMR Staff ID',
            'camera_ext' => 'Camera Ext',
            'polycom_ip_address' => 'Polycom IP Address',
            'ma_user_id' => 'Ma User ID',
            'client_user_id' => 'Client User ID',
            //'user_id' => 'User ID',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Contracts]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ContractQuery
     */
    public function getContracts()
    {
        return $this->hasMany(Contract::className(), ['client_id' => 'id']);
    }

    public function getStates()
{
    return State::getStateList(); 
}
    
public function getClientState()
{
    return $this->hasOne(State::class, ['id' => 'state_id'])->from(['state' => 'states']);
}

    /**
     * Gets query for [[Invoices]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\InvoiceQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::className(), ['client_id' => 'id']);
    }

    /**
     * Gets query for [[Locations]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\LocationQuery
     */
    public function getLocations()
    {
        return $this->hasMany(Location::className(), ['client_id' => 'id']);
    }

    public function getExpenses()
    {
        return $this->hasMany(Expense::className(), ['client_id' => 'id']);
    }

    public function getNewExpenses($isInvoiceLocked = 0, $status=2)
    {   $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        return $this->hasMany(Expense::className(), ['client_id' => 'id'])->where(['status' => $status, 'is_approved'=>1, 'invoice_locked'=>$isInvoiceLocked])
        ->andWhere(['Month(date)' => $lastMonth, 'Year(date)' => $monthYear])
        ;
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
     * Gets query for [[Schedules]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ScheduleQuery
     */
    public function getSchedules()
    {
        return $this->hasMany(Schedule::className(), ['client_id' => 'id']);
    }

    /**
     * Gets query for [[TimeEntries]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\TimeEntryQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['client_id' => 'id']);
    }
    /**
     * Gets query for [[ClientEvaluation]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ClientEvaluationQuery
     */
    public function getClientEvaluation()
    {
        return $this->hasOne(ClientEvaluation::className(), ['client_id' => 'id']);
    }

    public function getNewTimeEntries($isLocked = 0, $status=1)
    {   $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        return $this->hasMany(TimeEntry::className(), ['client_id' => 'id'])->where(['status' => $status, 'invoice_locked'=>$isLocked])
        ->andWhere(['Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear])
        ;
    }

    public function getActiveHours()
    {
        // return $this->timeEntries->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600')->where(['status' => 1, 'is_locked'=>0]);
        return $this->getNewTimeEntries()
        ->where(['client_id' => $this->id])
        ->andWhere(['status' => 1, 'invoice_locked'=>0])
        ->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600')
        ;
    }

    public function getInvoiceAmount()
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $timeEntryRate = $this->getNewTimeEntries()
        ->where(['client_id' => $this->id])
        ->andWhere(['status' => 5, 'invoice_locked'=>0])
       ->andWhere(['Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear])// Added to filter only last month 
        ->sum('rate')
        // ->sum('((UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600)*client_charge')
        ;
        $monthlyContractFee = $this->getContracts()->where(['type_client_contract'=>4])->sum('client_charges');
        return $timeEntryRate+$monthlyContractFee;
    }

    public function getRateSum()
    {
        //return $this->activeHours*$this->provider_fee;
        return $this->getNewTimeEntries()
        ->where(['client_id' => $this->id])
        ->andWhere(['status' => 5, 'invoice_locked'=>0])
        ->sum('rate')
        ;

    }


    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\UserQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
    public function getMauser()
    {
        return $this->hasOne(User::className(), ['id' => 'ma_user_id']);
    }
    
    public function getClientuser()
    {
        return $this->hasOne(User::className(), ['id' => 'client_user_id']);
    }
    public function inActiveSchedules()
    {
        return Schedule::updateAll(['status' => 0], ['client_id' => $this->id]);
    }
    public function inActiveContracts()
    {
        $this->inActiveSchedules();
        return Contract::updateAll(['status' => 0], ['client_id' => $this->id]);
    }
    public function inActiveLocations()
    {
        $this->inActiveContracts();
        return Location::updateAll(['status' => 0], ['client_id' => $this->id]);
    }
    public function ActivateChilds()
    {
        Location::updateAll(['status' => 1], ['client_id' => $this->id]);
        Contract::updateAll(['status' => 1], ['client_id' => $this->id]);
        Schedule::updateAll(['status' => 1], ['client_id' => $this->id]);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\ClientQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\ClientQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

        }

        return parent::beforeSave($insert);
    }
}
