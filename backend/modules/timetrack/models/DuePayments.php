<?php

namespace backend\modules\timetrack\models;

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
 *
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
            [['provider_id'], 'required'],
            [['organization_id', 'provider_id', 'payment_status', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details'], 'string'],
            [['date'], 'safe'],
            [['total_amount'], 'number'],
            [['title'], 'string', 'max' => 255],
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
        ];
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

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
        }

        return parent::beforeSave($insert);
    }
}
