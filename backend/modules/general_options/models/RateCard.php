<?php

namespace backend\modules\general_options\models;

use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use backend\modules\general_options\models\Service;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "rate_card".
 *
 * @property int $id
 * @property string|null $title
 * @property int $service_id
 * @property int|null $contract_type
 * @property int|null $client_id
 * @property int|null $provider_id
 * @property float $amount
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Client $client
 * @property Provider $provider
 * @property Service $service
 */
class RateCard extends \yii\db\ActiveRecord
{

    const TYPES = [0=>'Per Hr', 1=>'Per Pt', 2=>'Per Day', 3=>'Per Week', 4=>'Per Month'];
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rate_card';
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
            [['service_id', 'amount'], 'required'],
            [['service_id', 'contract_type', 'client_id', 'provider_id', 'in_person_rate', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['amount', 'follow_up_rate', 'in_person_rate'], 'number'],
            [['start_date', 'end_date'], 'safe'],
            [['title'], 'string', 'max' => 255],
            //[['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            //[['provider_id'], 'exist', 'skipOnError' => true, 'targetClass' => Provider::className(), 'targetAttribute' => ['provider_id' => 'id']],
            //[['service_id'], 'exist', 'skipOnError' => true, 'targetClass' => Service::className(), 'targetAttribute' => ['service_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'service_id' => 'Service ID',
            'contract_type' => 'Contract Type',
            'client_id' => 'Client ID',
            'provider_id' => 'Provider ID',
            'amount' => 'Amount',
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
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\ClientQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }

    /**
     * Gets query for [[Provider]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\ProviderQuery
     */
    public function getProvider()
    {
        return $this->hasOne(Provider::className(), ['id' => 'provider_id']);
    }

    /**
     * Gets query for [[Service]].
     *
     * @return \yii\db\ActiveQuery|\backend\modules\general_options\models\query\ServiceQuery
     */
    public function getService()
    {
        return $this->hasOne(Service::className(), ['id' => 'service_id']);
    }

    public function getTypes(){ return self::TYPES; }

    /**
     * {@inheritdoc}
     * @return \backend\modules\general_options\models\query\RateCardQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\general_options\models\query\RateCardQuery(get_called_class());
    }
}
