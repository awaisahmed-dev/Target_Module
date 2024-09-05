<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use backend\modules\UserManagement\models\iUser as User;
use backend\modules\timetrack\models\query\ProviderQuery;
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
            [['user_id', 'title', 'status'], 'required'],
            [['organization_id', 'user_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['details'], 'string'],
            [['per_hour_fee', 'per_occurence_initial_fee', 'per_occurence_follow_up_fee', 'np_supervision_fee', 'per_day_fee'], 'number'],
            [['title'], 'string', 'max' => 255],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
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
            'title' => 'Provider Name    ',
            'details' => 'Details',
            'per_hour_fee' => 'Per Hour Fee',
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
     * @return \yii\db\ActiveQuery
     */
    public function getContracts()
    {
        return $this->hasMany(Contract::className(), ['provider_id' => 'id']);
    }
    /**
     * Gets query for [[Credentials]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCredentials()
    {
        return $this->hasMany(Credentials::className(), ['provider_id' => 'id']);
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

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
        }

        return parent::beforeSave($insert);
    }
}
