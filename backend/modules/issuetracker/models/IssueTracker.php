<?php

namespace backend\modules\issuetracker\models;

use Yii;

/**
 * This is the model class for table "issue_tracker".
 *
 * @property int $id
 * @property int $logged_by
 * @property string $subject
 * @property string|null $details
 * @property string $type
 * @property string $status
 * @property string|null $priority
 * @property string|null $related_to
 * @property string $date_created
 * @property string|null $date_requested_by
 * @property int|null $assigned_to
 * @property string|null $resolution
 * @property string|null $testing_steps
 */
class IssueTracker extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'issue_tracker';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['logged_by', 'subject', 'type', 'date_created'], 'required'],
            [['details', 'resolution', 'testing_steps'], 'string'],
            [['date_created', 'date_requested_by'], 'safe'],
            [['subject', 'type', 'status', 'priority', 'related_to'], 'string', 'max' => 255],
            [['logged_by', 'assigned_to'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'logged_by' => 'Logged By',
            'subject' => 'Subject',
            'details' => 'Details',
            'type' => 'Type',
            'status' => 'Status',
            'priority' => 'Priority',
            'related_to' => 'Related To',
            'date_created' => 'Date Created',
            'date_requested_by' => 'Date Requested By',
            'assigned_to' => 'Assigned To',
            'resolution' => 'Resolution',
            'testing_steps' => 'Testing Steps',
        ];
    }

    /**
     * {@inheritdoc}
     * @return IssueTrackerQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new IssueTrackerQuery(get_called_class());
    }
}
