<?php

namespace backend\modules\timetrack\models;

use backend\modules\expense\models\Expense;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "due_payments".
 *
 * @property int $id
 * @property int $organization_id
 * @property int $provider_id
 * @property string|null $title
 * @property string|null $details
 * @property string|null $date
 * @property float|null $total_amount
 * @property int|null $payment_status
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $contract_id
 *
 * @property Contract $contract
 * @property Organization $organization
 * @property Provider $provider
 */
class DuePayments extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'due_payments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['organization_id', 'provider_id'], 'required'],
            [['organization_id', 'provider_id', 'payment_status', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at', 'contract_id'], 'integer'],
            [['details'], 'string'],
            [['date'], 'safe'],
            [['total_amount'], 'number'],
            [['title'], 'string', 'max' => 255],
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
            'organization_id' => 'Organization ID',
            'provider_id' => 'Provider ID',
            'title' => 'Title',
            'details' => 'Details',
            'date' => 'Date',
            'total_amount' => 'Total Amount',
            'payment_status' => 'Payment Status',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'contract_id' => 'Contract ID',
        ];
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
     * Gets query for [[TimeEntry]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ProviderQuery
     */
    public function getTimeEntries()
    {
        return $this->hasMany(TimeEntry::className(), ['is_locked' => 'id']);
    }

    public function getNPBreakDown(){

        return TimeEntry::find()->where(['type'=>107, 'status'=>1])
                                    ->select('provider_id, sum(duration) as sum_hours')
                                    ->andFilterWhere(['month(start_time)'=>date('m', strtotime($this->date)), 'year(start_time)'=>date('Y', strtotime($this->date))])
                                    ->andFilterWhere(['in', 'provider_id',
                                
                                Provider::find()->select('id')
                                ->where(['supervisor_id'=>$this->provider_id
                                ])])
                                    ->groupBy('provider_id')
                                    ->asArray()
                                    ->all();
    }

    /**
     * Gets query for [[Expense]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\expense\models\query\ExpenseQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expense::className(), ['is_locked' => 'id']);
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\DuePaymentsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\DuePaymentsQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
        }

        return parent::beforeSave($insert);
    }
}
