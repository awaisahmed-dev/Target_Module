<?php

namespace backend\modules\general_options\models;

use Yii;
use backend\modules\timetrack\models\Organization;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\TimeEntry;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use app\models\State;

use backend\modules\UserManagement\models\iUser as User;
/**
 * This is the model class for table "location".
 *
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
 * @property User $user
 * @property Organization $organization
 * @property TimeEntry[] $timeEntries
 * @property Contract[] $contracts
 * @property Invoice[] $invoices
 * @property Location[] $locations
 
 * @property Schedule[] $schedules
 
 
 */
class Location extends \yii\db\ActiveRecord
{
    //public $ma_user; public $client_user;
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const YES_NO = [ 1=>'Yes', 2=>'No'];
    const ACTIVE_INACTIVE = [ 1=>'Active', 2=>'In Active', 3=>'Needed'];
    const DMH_LEVELS = [ 1=>'I', 2=>'II', 3=>'III', 4=>'IV', 5=>'V'];
    const TYPES = [
        1 => 'Outpatient',   
        2 => 'Outpatient DMH Specialty',   
        3 => 'Partial Hospital Day Treatment',   
        4 => 'Residential / IOP MH treatment',   
    ];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'location';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['state_id'], 'integer'],
            [['organization_id', 'client_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at','ma_user_id','client_user_id'], 'integer'],
            [['details'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['per_hour_charge', 'monthly_charge', 'fix_charge','per_pt','in_person'], 'number'],
            [['name', 'phone', 'website','fax', 'city', 'postal_code', 'state', 'county', 'type', 'dmh_level', 'clinic_license', 'dea_status', 'schedule_II_IV', 'emr', 'emr_staff_id', 'camera_ext', 'polycom_ip_address'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            //[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            [['ma_user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => ['ma_user_id' => 'id']],
            [['ma_user_id'],'safe']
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
            'name' => 'Site/Location',
            'details' => 'Details',
            'per_hour_charge' => 'Per-Hr',
            'monthly_charge' => 'Per-Mo',
            'fix_charge' => 'Per-Day',
            'per_pt' => 'Per-Pt',
            'in_person' => 'In-Person',
            'phone' => 'Phone',
            'fax' => 'Fax',
            'website' => 'Website',
            'address' => 'Address',
            'city' => 'City',
            'postal_code' => 'Postal Code',
            'state' => 'State',
            'county' => 'County',
            'type' => 'Type',
            'dmh_level' => 'DMH Level',
            'clinic_license' => ' Clinic Pharmacy License: and Dropdown needed',
            'dea_status' => 'DEA Status',
            'schedule_II_IV' => 'Schedule II IV',
            'emr' => 'EMR',
            'emr_staff_id' => 'EMR Staff ID',
            'camera_ext' => 'Camera Ext',
            'polycom_ip_address' => 'Polycom IP Address',
            'ma_user_id' => 'Ma User ID',
            'client_user_id' => 'Client User ID',
            'user_id' => 'User ID',
            'status' => 'Status',
            'client_id'=>'Clinic Group/Clients',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
             'state_id'=>"State"
        ];
    }

    /**
     * Gets query for [[Organization]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\OrganizationQuery
     */

     public function getContracts()
    {
        return $this->hasMany(Contract::className(), ['client_id' => 'id']);
    }
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }

    /**
     * Gets query for [[TimeEntries]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\TimeEntryQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['location_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\query\LocationQuery the active query used by this AR class.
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

    public function getStates()
    {
        return State::getStateList(); 
    }
    public function getState()
{
    return $this->hasOne(State::class, ['id' => 'state_id'])->from(['state' => 'states']);
}

    public static function find()
    {
        return new \backend\modules\general_options\models\query\LocationQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
        
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

        }

        return parent::beforeSave($insert);
    }
}
