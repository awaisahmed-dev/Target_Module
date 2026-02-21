<?php

namespace backend\modules\timetrack\models;

use Yii;
use backend\modules\general_options\models\Location;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
/**
 * This is the model class for table "time_entry".
 *
 * @property int $id
 * @property int $organization_id
 * @property int $provider_id
 * @property int $client_id
 * @property string|null $title
 * @property string|null $details
 * @property int|null $contract_id
 * @property float|null $provider_fee
 * @property float|null $client_charge
 * @property string|null $start_time
 * @property string|null $end_time
 * @property int|null $count
 * @property int|null $is_locked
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
class TimeEntry extends \yii\db\ActiveRecord
{
    public $reasons = [0=>'Clinic Went Over', 1 =>'Complicated Patient', 5=>'Sick Day', 7=>'Requested Off', 9=>'Holiday', 11=>'JV-220', 3=>'Other (Provide more deatils )'];
    const SCENARIO_NON_SCHEDULED = 'non-scheduled'; // This senarios selected for validate contract and location selectio for non scheduled time entries
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'time_entry';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[ 'contract_id', 'duration', 'start_time'], 'required'],  [['provider_id', 'client_id', 'contract_id'], 'required','except' => self::SCENARIO_NON_SCHEDULED],
            [['type'], 'required','on' => self::SCENARIO_NON_SCHEDULED], [['location_id'], 'realtedToContract','on' => self::SCENARIO_NON_SCHEDULED],// This validates contract and location selectio for non scheduled time entries
            [['organization_id', 'provider_id', 'client_id', 'contract_id', 'service_id', 'schedule_id', 'location_id', 'reason_for_change', 'is_private', 'is_approved', 'approved_by', 'count', 'initial_count', 'is_locked', 'invoice_locked', 'in_person', 'type', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details', 'remarks', 'feedback'], 'string'],
            [['provider_fee', 'client_charge', 'duration', 'per_hour_rate', 'addon_sum', 'total_fee', 'rate',], 'number'],
            ['duration', 'validateDurationIfReasonChanged'],
            [['start_time', 'end_time', 'approval_date'], 'safe'],
            [['title'], 'string', 'max' => 255],
            ['start_time', 'validateOverlap'],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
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
            'organization_id' => 'Organization ID',
            'provider_id' => 'Provider',
            'client_id' => 'Clinic Group/Clients',
            'location_id' => 'Location',
            'title' => ' Title/Label',
            'details' => 'Details',
            'contract_id' => 'Contract',
            'schedule_id' => 'Schedule',
            'provider_fee' => 'Provider Fee',
            'client_charge' => 'Client Charge',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'count' => 'Pts. Count',
            'is_locked' => 'Is Locked',
            'in_person' => 'In Person',
            'type' => 'Type',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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

    public function getLocation()
    {
        return $this->hasOne(Location::className(), ['id' => 'location_id']);
    }
    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContract()
    {
        return $this->hasOne(Contract::className(), ['id' => 'contract_id']);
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

    public function getSchedule(){
        return $this->hasOne(Schedule::className(), ['id' => 'schedule_id']);
    }
    public function getRelevantSchedule(){
        // Find relevant schedule where contract. locatoin, day of week and start time matches.

        return Schedule::find()->where(['contract_id'=>$this->contract_id, //'location_id'=>$this->location_id,
        'day_of_week' => date('N', strtotime ($this->start_time)), 'TIME(start_time)' => $this->start_time
        ])->one();
    }

    public function getDurationHours() { return round((strtotime($this->end_time) - strtotime($this->start_time))/60,2) ; }

    /**
     * Return the difference in hours between start and end time provided
     *  */
    public function getDifferenceHours($datetime, $datetime2) {
        $date1=date_create($datetime);
        $date2=date_create($datetime2);
        $diff=date_diff($date1,$date2);
        return [$diff->format('%h'), $diff->format('%m')];
    }

    /**
     * Return the difference in hours between start and end time of this time entry
     *  */ 
    public function getHours() { $hours = round((strtotime($this->end_time) - strtotime($this->start_time))/60/60,2);return  $hours > 0? $hours: "N/A"; }

    public function calculateTotalFee(){
        
        $totalFee =  (float) ( (float) $this->duration * (float) $this->provider_fee); // Per Hour
        if($this->contract->providerRateCard){
            if($this->contract->providerRateCard->contract_type == 1){  // Per Pt
                $totalFee = ( ( (int) $this->count* $this->provider_fee + (int) $this->initial_count* $this->provider->per_occurence_initial_fee) );
            }
            if($this->contract->providerRateCard->contract_type == 2){  // Per Day
                $totalFee = ( (int)  $this->provider_fee  );
            }
            if($this->contract->providerRateCard->contract_type == 110){ //NP Supervision/Mo
                $totalFee = $this->provider->np_supervision_fee;  ;
            }
        }else{ // Contract amounts 
            if($this->contract->type == 1){  // Per Pt
                $totalFee = ( ( (int) $this->count* $this->provider_fee + (int) $this->initial_count* $this->provider->per_occurence_initial_fee) );
            }
            if($this->contract->type == 2){  // Per Day
                $totalFee = ( (int)  $this->provider_fee  );
            }
            if($this->type == 110){ //NP Supervision/Mo
                $totalFee = $this->provider->np_supervision_fee;  ;
            }
        }
        return $totalFee;
    }
    public function calculateTotalRate(){
        
        $totalFee = (float) ( (float) $this->duration * (float)  $this->client_charge); // Per Hour
        if($this->contract->clientRateCard){

         if($this->contract->clientRateCard->contract_type == 1 ){
                $totalFee = ( ( (int) $this->count + (int) $this->initial_count) * $this->client_charge); // per hour
            }else{
                if($this->contract->clientRateCard->contract_type == 4 or $this->contract->clientRateCard->contract_type == 3){ // per month, do not set rate
                    $totalFee = null;
                }

            }

            if($this->contract->clientRateCard->contract_type == 2){  // Per Day
                $totalFee = ( (int)  $this->client_charge  );
            }

            if($this->type == 110){ //NP Supervision/Mo
                $totalFee = $this->provider->np_supervision_fee;  ;
            }

        }else{ // For Contract amounts
            if($this->contract->type == 1 && ($this->contract->type_client_contract == 1 or $this->contract->type_client_contract == null)){
                $totalFee = ( ( (int) $this->count + (int) $this->initial_count) * $this->client_charge); // per hour
            }else{
                if($this->contract->type_client_contract == 4 or $this->contract->type_client_contract == 3){ // per month, do not set rate
                    $totalFee = null;
                }

            }

            if($this->contract->type == 2){  // Per Day
                $totalFee = ( (int)  $this->client_charge  );
            }

            if($this->type == 110){ //NP Supervision/Mo
                $totalFee = $this->provider->np_supervision_fee;  ;
            }
        }
        return $totalFee;
    }

    public function realtedToContract($attribute, $params)
    { // This validates contract and location selectio for non scheduled time entries
        if($this->client_id != Location::findOne($this->location_id)->client_id )
        $this->addError($attribute, Yii::t('user', 'You entered an location not relevant to contract.'));
    }

    public static function getTotal($provider, $fieldName)
    {
        $total = 0;

        foreach ($provider as $item) {
            $total += $item[$fieldName];
        }

        return $total;
    }

    public static function getNPStats($supervisor_id, $month, $year)
    {
        $midlevel = Timeentry::find()
                    ->where(['type'=>107, 'status'=>1]) // Met with Provider and status submitted
                    ->andFilterWhere(['month(start_time)'=>$month, 'year(start_time)'=>$year])
                    ->andFilterWhere(['in', 'provider_id', Provider::find()->select('id')->where(['supervisor_id'=>$supervisor_id]) ])
                    ->sum('duration');
        $overage = Timeentry::find()
                    ->where(['type'=>110, 'status'=>1]) // NP Supervision with Provider and status submitted
                    ->andFilterWhere(['month(start_time)'=>$month, 'year(start_time)'=>$year])
                    ->andFilterWhere(['provider_id'=>$supervisor_id])
                    ->sum('duration');
        $chartReviewes = Timeentry::find()
                    ->where(['type'=>109, 'status'=>1]) // Chart with Provider and status submitted
                    ->andFilterWhere(['month(start_time)'=>$month, 'year(start_time)'=>$year])
                    ->andFilterWhere(['provider_id'=>$supervisor_id])
                    // ->andFilterWhere(['provider_id'=>
                    // Yii::$app->user->role == "provider"? Yii::$app->user->id: Yii::$app->request->get('TimeEntrySearch')['provider_id']])
                    ->sum('duration');

        $npCount = Provider::find()->select('id')->where(['status'=>1 , 'supervisor_id'=>Yii::$app->request->get('TimeEntrySearch')['provider_id']])->count();     
        $currentNpCount = is_array(self::getNPBreakDown($supervisor_id, $month, $year))?count(self::getNPBreakDown($supervisor_id, $month, $year)):0;
        $supervisor = Provider::find()->where(['id'=>$supervisor_id])->one();
        $totalDueAmount = ($currentNpCount*$supervisor->np_supervision_fee)+($overage*$supervisor->per_hour_fee)+($chartReviewes*$supervisor->per_hour_fee);       

                    return ['midlevel'=>$midlevel, 'overage'=>$overage, 'chartReviewes'=>$chartReviewes, 'total'=>$midlevel+$overage+$chartReviewes, 'npCount'=>$npCount, 'totalDueAmount'=>$totalDueAmount];
        
    }

    public static function getNPBreakDown($supervisor_id, $month, $year){
        return TimeEntry::find()->where(['type'=>107, 'status'=>1])
                                    ->select('provider_id, sum(duration) as sum_hours')
                                    ->andFilterWhere(['month(start_time)'=>$month, 'year(start_time)'=>$year])
                                    ->andFilterWhere(['in', 'provider_id',
                                
                                Provider::find()->select('id')
                                ->where(['supervisor_id'=>$supervisor_id
                                ])])
                                    ->groupBy('provider_id')
                                    ->asArray()
                                    ->all();
    }

    public function validateOverlap($attribute, $params)
    {
    // Skip validation if the model is new and has no ID yet
        if (!$this->hasErrors() && $this->isNewRecord) {
            $query = static::find()->where([
                'and',
                ['<', 'start_time', $this->end_time],
                ['>', 'end_time', $this->start_time],
            ])->andWhere(['contract_id' => $this->contract_id])
            ->andWhere([ '!=', 'status', Schedule::STATUS_INACTIVE]);

            if (!$this->isNewRecord) {
                $query->andWhere(['!=', 'id', $this->id]);
            }

            if ($query->exists()) {
                $this->addError($attribute, 'The time range overlaps with an existing event.');
            }
        }
    }

    public function validateDurationIfReasonChanged($attribute, $params)
    {
        // Check if reason_of_change is NOT 5 or 7
        if ($this->reason_for_change != 5 && $this->reason_for_change != 7 && $this->reason_for_change != 9) {
            // Check if duration is zero or empty
            if (empty($this->duration) || $this->duration == 0) {
                $this->addError($attribute, 'Duration cannot be zero when Reason of Change is not Holiday, Sick Day or Requested Off.');
            }
        }
    }
        /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\TimeEntryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\TimeEntryQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

            
              // required for create non scheduled time entries
            if($this->provider_id == null){       $this->provider_id = $this->contract->provider_id; }
            if($this->client_id == null){       $this->client_id = $this->contract->client_id; }
              // required for create multiple time entries
            if($this->end_time == null){  //Add duration to start time to get endtime
                $this->end_time = date('Y-m-d H:i:s', strtotime($this->start_time."+".($this->duration*60)." minutes")); 
            }
            $this->addon_sum = $this->in_person == 1 ? $this->provider->in_person : 0; 
            $this->total_fee = $this->calculateTotalFee();

            $this->rate = $this->calculateTotalRate();

        }

        return parent::beforeSave($insert);
    }
}
