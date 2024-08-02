<?php

namespace backend\modules\timetrack\models;

use Yii;

/**
 * This is the model class for table "developer_progress".
 *
 * @property int $id
 * @property int|null $developer_id
 * @property int|null $issue_id
 * @property string|null $date
 * @property string|null $type
 * @property float|null $above_beyond_coding
 * @property float|null $superb_documentation
 * @property float|null $fail_to_communicate_understanding
 * @property float|null $fail_to_test_work
 * @property float|null $poor_error_handling
 * @property float|null $fail_to_update_status
 * @property float|null $delayed_rebase
 * @property float|null $excessive_time_spent
 * @property float|null $missing_work_log
 * @property float|null $grammatical_errors
 * @property float|null $total_score
 * @property int|null $status
 * @property int|null $privacy_level
 * @property int|null $created_at
 * @property string|null $import_key
 */
class DeveloperProgress extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'developer_progress';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['developer_id', 'issue_id', 'status', 'privacy_level', 'created_at'], 'integer'],
            [['date'], 'safe'],
            [['above_beyond_coding', 'superb_documentation', 'fail_to_communicate_understanding', 'fail_to_test_work', 'poor_error_handling', 'fail_to_update_status', 'delayed_rebase', 'excessive_time_spent', 'missing_work_log', 'grammatical_errors', 'total_score'], 'number'],
            [['type', 'import_key'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'developer_id' => 'Developer ID',
            'issue_id' => 'Issue ID',
            'date' => 'Date',
            'type' => 'Type',
            'above_beyond_coding' => 'Above Beyond Coding',
            'superb_documentation' => 'Superb Documentation',
            'fail_to_communicate_understanding' => 'Fail To Communicate Understanding',
            'fail_to_test_work' => 'Fail To Test Work',
            'poor_error_handling' => 'Poor Error Handling',
            'fail_to_update_status' => 'Fail To Update Status',
            'delayed_rebase' => 'Delayed Rebase',
            'excessive_time_spent' => 'Excessive Time Spent',
            'missing_work_log' => 'Missing Work Log',
            'grammatical_errors' => 'Grammatical Errors',
            'total_score' => 'Total Score',
            'status' => 'Status',
            'privacy_level' => 'Privacy Level',
            'created_at' => 'Created At',
            'import_key' => 'Import Key',
        ];
    }
}
