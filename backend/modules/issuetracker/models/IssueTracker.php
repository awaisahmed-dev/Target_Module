<?php

namespace backend\modules\issuetracker\models;
use common\models\User; 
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
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $updated_at
 */
class IssueTracker extends \yii\db\ActiveRecord
{


    const STATUS_NEW = 'New';
    const STATUS_HOLD = 'Hold-Future Fix';
    const STATUS_NEED_MORE_DETAILS = 'Need More Details';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_READY_FOR_TESTING = 'Ready for Testing';
    const STATUS_FIXED_COMPLETED = 'Fixed or Completed';

    /**
     * Get list of status options
     * @return array
     */
    public static function getStatusOptions()
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_HOLD => 'Hold-Future Fix',
            self::STATUS_NEED_MORE_DETAILS => 'Need More Details',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_READY_FOR_TESTING => 'Ready for Testing',
            self::STATUS_FIXED_COMPLETED => 'Fixed or Completed',
        ];
    }

public const PRIORITY_HIGH = 'high';
public const PRIORITY_MEDIUM = 'medium';
public const PRIORITY_LOW = 'low';

public const PRIORITIES = [
    self::PRIORITY_HIGH => 'High',
    self::PRIORITY_MEDIUM => 'Medium',
    self::PRIORITY_LOW => 'Low',
];

public static function getPriorityOptions()
{
    return self::PRIORITIES;
}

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
        [['date_created', 'date_requested_by', 'updated_at','created_at'], 'safe'],
        [['created_by', 'updated_by'], 'integer'],
        [['subject', 'type', 'status', 'priority', 'related_to'], 'string', 'max' => 255],
        [['logged_by', 'assigned_to'], 'string', 'max' => 255],
        ['status', 'in', 'range' => array_keys(self::getStatusOptions())],
        ['status', 'default', 'value' => self::STATUS_NEW],
    ];


    }

    /**
     * {@inheritdoc}
     */ 
    public function beforeSave($insert)
    {
        Yii::info('beforeSave called. Insert: ' . ($insert ? 'Yes' : 'No'), __METHOD__);
        if (parent::beforeSave($insert)) {
            if (!$insert) {
                Yii::info('Updating record', __METHOD__);
                $this->updated_at = date('Y-m-d H:i:s');
                $this->updated_by = Yii::$app->user->id;
            }
            return true;
        }
        return false;
    }
    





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
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'updated_at' => 'Updated At',
            'created_at' => 'Created At',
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
    
    /**
 * Get the status label
 * @return string
 */
public function getStatusLabel()
{
    return self::getStatusOptions()[$this->status] ?? 'Unknown';
}


public function behaviors()
{
    return [
        [
            'class' => \yii\behaviors\BlameableBehavior::class,
            'createdByAttribute' => 'created_by',
            
        ],
    ];
}


    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

}
