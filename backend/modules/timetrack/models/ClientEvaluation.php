<?php

namespace backend\modules\timetrack\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "client_evaluation".
 *
 * @property int $id
 * @property int|null $organization_id
 * @property int $client_id
 * @property string|null $new_eval_time
 * @property string $follow_up_time
 * @property string|null $hours_standard
 * @property string|null $max_evals
 * @property string|null $max_folllow_up
 * @property string|null $type
 * @property string|null $details
 * @property int $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Client $client
 * @property Organization $organization
 */
class ClientEvaluation extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client_evaluation';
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
            [['organization_id', 'client_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['client_id', 'follow_up_time', 'status'], 'required'],
            [['details'], 'string'],
            [['new_eval_time', 'follow_up_time', 'hours_standard', 'max_evals', 'max_folllow_up', 'type'], 'string', 'max' => 255],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::className(), 'targetAttribute' => ['client_id' => 'id']],
            [['organization_id'], 'exist', 'skipOnError' => true, 'targetClass' => Organization::className(), 'targetAttribute' => ['organization_id' => 'id']],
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
            'client_id' => 'Clinic Group',
            'new_eval_time' => 'New Eval Time (min)',
            'follow_up_time' => 'Follow Up Time (min)',
            'hours_standard' => 'Hours Standard',
            'max_evals' => 'Max Evals',
            'max_folllow_up' => 'Max Folllow Up',
            'type' => 'Type',
            'details' => 'Details',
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
     * @return \yii\db\ActiveQuery|\backend\modules\timetrack\models\query\ClientQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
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

    public function getMaxFollwUpExpected() {
        $maxFollwUpExpected = ($this->max_folllow_up+$this->max_evals)/$this->hours_standard;
        return $maxFollwUpExpected;
    }

    /**
     * {@inheritdoc}
     * @return \backend\modules\timetrack\models\query\ClientEvaluationQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \backend\modules\timetrack\models\query\ClientEvaluationQuery(get_called_class());
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;

        }

        return parent::beforeSave($insert);
    }
}
