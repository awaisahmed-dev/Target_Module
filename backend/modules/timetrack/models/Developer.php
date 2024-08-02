<?php

namespace backend\modules\timetrack\models;

use Yii;

/**
 * This is the model class for table "developer".
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $full_name
 * @property string|null $email
 * @property string|null $position
 * @property string|null $details
 * @property string|null $start_date
 * @property int|null $status
 * @property int|null $created_at
 * @property int|null $created_by
 */
class Developer extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'developer';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['details'], 'string'],
            [['start_date'], 'safe'],
            [['status', 'created_at', 'created_by'], 'integer'],
            [['title', 'full_name', 'email', 'position'], 'string', 'max' => 255],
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
            'full_name' => 'Full Name',
            'email' => 'Email',
            'position' => 'Position',
            'details' => 'Details',
            'start_date' => 'Start Date',
            'status' => 'Status',
            'created_at' => 'Created At',
            'created_by' => 'Created By',
        ];
    }
}
