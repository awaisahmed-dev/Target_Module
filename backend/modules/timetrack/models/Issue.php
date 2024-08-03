<?php

namespace backend\modules\timetrack\models;

use Yii;

/**
 * This is the model class for table "issue".
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $details
 * @property int|null $status
 * @property int|null $provider_id
 * @property int|null $developer_id
 */
class Issue extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'issue';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['details'], 'string'],
            [['status', 'provider_id', 'developer_id'], 'integer'],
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
            'details' => 'Details',
            'status' => 'Status',
            'provider_id' => 'Provider ID',
            'developer_id' => 'Developer ID',
        ];
    }
}
