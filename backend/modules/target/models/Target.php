<?php

namespace backend\modules\target\models;

use Yii;

/**
 * This is the model class for table "target".
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property int $organization_id
 * @property int $account_id
 * @property int|null $status
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 */
class Target extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'target';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'year', 'organization_id', 'account_id', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'required'],
            [['year', 'organization_id', 'account_id', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['title'], 'string', 'max' => 255],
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
            'year' => 'Year',
            'organization_id' => 'Organization ID',
            'account_id' => 'Account ID',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     * @return TargetQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new TargetQuery(get_called_class());
    }
}
