<?php

namespace backend\modules\timetrack\models;

use backend\modules\general_options\models\Service;
use backend\modules\general_options\models\RateCard;
use backend\modules\timetrack\models\query\ContractQuery;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use common\components\StatusTrait;
/**
 * This is the model class for table "contract".
 *
 * @property int $id
 * @property int $organization_id
 * @property int $client_id
 * @property int $provider_id
 * @property string|null $title
 * @property string|null $details
 * @property int|null $type
 * @property float|null $provider_fee
 * @property string|null $additional_fee_label
 * @property float|null $additional_fee
 * @property float|null $client_charges
 * @property int|null $currency
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Client $client
 * @property Organization $organization
 * @property Provider $provider
 */
class Contract extends \yii\db\ActiveRecord

{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    use StatusTrait;
    const TYPES = [0=>'Per Hr', 1=>'Per Pt', 2=>'Per Day', 3=>'Per Week', 4=>'Per Month'];
    public const BILLABLE = [0 => 'Client billable', 1 => 'Internal Billable'];
    const CURRENCIES = [ 0 => 'USD', 1 => 'INR'];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contract';
    }

    /**
     * @return ContractQuery
     */
    public static function find()
    {
        return new ContractQuery(get_called_class());
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[ 'client_id', 'provider_id', 'in_person_charge_method'], 'required'],
            [['organization_id', 'service_id',  'client_id', 'provider_id', 'type', 'currency', 'provider_rate_card_id', 'client_rate_card_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details'], 'string'],
            [['provider_fee', 'additional_fee', 'client_charges', 'threshold', 'per_occurence_initial_fee'], 'number'],
            [['start_date', 'end_date'], 'safe'],
            ['type', 'required', 'when' => function ($model) {
                return empty($model->provider_rate_card_id);
            }, 'whenClient' => "function (attribute, value) {
                return $('#contract-provider_rate_card_id').val() == '';
            }"],
            ['type_client_contract', 'required', 'when' => function ($model) {
                return empty($model->client_rate_card_id);
            }, 'whenClient' => "function (attribute, value) {
                return $('#contract-client_rate_card_id').val() == '';
            }"],
            ['end_date', 'required', 'when' => function ($model) {
                return !empty($model->start_date);
            }, 'whenClient' => "function (attribute, value) {
                return $('#startDate').val() !== '';
            }"],
            ['end_date', 'compare', 
                'compareAttribute' => 'start_date', 
                'operator' => '>=',
                'message' => 'End date must be greater than or equal to start date.'
            ],
        
            [['title', 'additional_fee_label'], 'string', 'max' => 255],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
            [['status'], 'in', 'range' => array_keys(self::getContractStatusOptions())]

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
            'client_id' => 'Clinic Group/Clients',
            'service_id'=> 'Service',
            'provider_id' => 'Provider',
            'provider_rate_card_id' => 'Provider Rate Card',
            'client_rate_card_id' => 'Client Rate Card',
            'title' => 'Contract Title',
            'details' => 'Details',
            'type' => ' Type',
            'type_client_contract' => 'Clinet Contract Type',
            'provider_fee' => 'Provider Fee',
            'additional_fee_label' => 'Additional Fee Label',
            'additional_fee' => 'Additional Fee',
            'client_charges' => 'Client Charges',
            'currency' => 'Currency',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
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
     * @return \yii\db\ActiveQuery
     */
    public function getService()
    {
        return $this->hasOne(Service::className(), ['id' => 'service_id']);
    }

    public function getStatusLabel()
    {
        return self::getContractStatusOptions()[$this->status] ?? 'Unknown';
    }
    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }

    /**
     * Gets query for [[RateCard]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientRateCard()
    {
        return $this->hasOne(RateCard::className(), ['id' => 'client_rate_card_id']);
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

    /**
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'provider_id']);
    }
    /**
     * Gets query for [[RateCard]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProviderRateCard()
    {
        return $this->hasOne(RateCard::className(), ['id' => 'provider_rate_card_id']);
    }

    /**
     * Gets query for [[Schedules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSchedules()
    {
        return $this->hasMany(Schedule::className(), ['contract_id' => 'id']);
    }


    /**
     * Gets query for [[TimeEntries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['contract_id' => 'id']);
    }
    public function getNewTimeEntries($isLocked = NULL)
    {   $lastMonth = ( date('m', strtotime('-1 month') ) );
        $monthYear = ( date('Y', strtotime('-1 month') ) );
        return $this->hasMany(TimeEntry::className(), ['contract_id' => 'id'])->where(['status' => 1, 'is_locked'=>$isLocked])
        ->andWhere(['Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear])
        ;
    }

    public function getActiveHours()
    {
        // return $this->timeEntries->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600')->where(['status' => 1, 'is_locked'=>0]);
        return TimeEntry::find()
        ->where(['contract_id' => $this->id])
        ->andWhere(['status' => 1, 'is_locked'=>NULL])
        ->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600')
        ;
    }

    public function getDuePaymentsAmount()
    {
        return $this->activeHours*$this->provider_fee;
    }

    public function getInvoiceAmount()
    {
        return $this->activeHours*$this->client_charges;
    }

    public function getTypes(){ return self::TYPES; }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

            if((!isset($this->end_date) or !$this->end_date) && ($this->start_date!=""))  // Set end date if left blank on create contract
              $this->end_date = date('Y-m-d', strtotime($this->start_date.' + 1 year'));


        }

        return parent::beforeSave($insert);
    }
}
