<?php

namespace backend\modules\issuetracker\models;
use common\models\User; 
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\SluggableBehavior;
use yii\behaviors\TimestampBehavior;
use common\behaviors\LogTimeLineBehavior;
use common\components\StatusTrait;
use backend\modules\timetrack\models\Organization;
use common\models\TimelineEvent;
use common\commands\SendEmailCommand;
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
use StatusTrait;
public $logged_by_label; public $display_details;
    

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
        [['organization_id',],'integer'],
        [['details', 'resolution', 'testing_steps'], 'string'],
        [['date_created', 'date_requested_by', 'updated_at','created_at'], 'safe'],
        [['created_by', 'updated_by'], 'integer'],
        [['subject', 'type', 'status', 'priority', 'related_to'], 'string', 'max' => 255],
        [['logged_by', 'assigned_to'], 'string', 'max' => 255],
        ['status', 'in', 'range' => array_keys(self::getStatusOptions())],
        //['status', 'default', 'value' => self::STATUS_NEW],
    ];


    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
            'afterSaveBehavior' => [
                'class' =>LogTimeLineBehavior::class, 
                'category'=>'issuetracker', 'event'=>'ticket-updated', 'titleAttribute'=>'subject']
            
        ];    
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

    public function getTimelineEvents()
{
    return TimelineEvent::find()
        ->where(['category' => 'issuetracker', 'event' => 'ticket-updated']) 
        ->andWhere(['like', 'data', '"id":' . $this->id]) 
        ->orderBy(['created_at' => SORT_DESC])
        ->all();
}

    
    public function getLoggedBy()
    {
        return $this->hasOne(User::class, ['id' => 'logged_by']);
    }
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }

    public function sendEmailNotification() {
         try{         
            if($this->status == 1 && $this->updated_at == $this->created_at){ 
            Yii::$app->commandBus->handle(new SendEmailCommand([
					//'mailer' =>'mailer_student_portal',
                    'subject' => Yii::t('frontend', 'New ticket created | #'.$this->id),
                    'view' => 'ticket-created',
                    'to' => ['hgarewal@diginovis.com'=> 'PMPI IT'],
                    'bcc' => [ 'jawwad.euro@gmail.com'=> 'Jawwad Euro', 'garewalmd@pmpitelemed.com'=>'Jagdeep Garewal', 'sanskriti.w@pmpitelemed.com'=>'Sanskriti Walia'],
                    'from' => [Yii::$app->params['robotEmail'] => 'PMPI Time Track' ],
                    'params' => [ 'ticket' => $this
                    ]
                ]));
            }else{
                if($this->status == 5 ){ $to = ['sanskriti.w@pmpitelemed.com'=>'Sanskriti Walia']; } //ready for testing
                if($this->status == 51 or $this->status == 11 ){ $to = ['hgarewal@diginovis.com'=> 'PMPI IT']; } //Testing Complete or Design Review
                if($this->status == 12 ){ $to = ['jawwad.euro@gmail.com'=> 'Jawwad Euro']; } //Development Queue
                if($to != null) // do not send email if receiver is not set.
                Yii::$app->commandBus->handle(new SendEmailCommand([
					//'mailer' =>'mailer_student_portal',
                    'subject' => Yii::t('frontend', 'Ticket Processed | #'.$this->id. '| '. strip_tags(Yii::$app->formatter->asIssuestatuslabel($this->status))),
                    'view' => 'ticket-created',
                    'to' => $to,
                    'bcc' => [  'garewalmd@pmpitelemed.com'=>'Jagdeep Garewal'],
                    'from' => [Yii::$app->params['robotEmail'] => 'PMPI Time Track' ],
                    'params' => [ 'ticket' => $this
                    ]
                ]));
            }    
           }catch(\Exception $e){;}
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
            if(!isset($this->logged_by) && $insert)
              $this->logged_by = Yii::$app->user->id;
            if(!isset($this->assigned_to) && $insert)
              $this->assigned_to = "";

        }

        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
         $this->sendEmailNotification();
         parent::afterSave($insert, $changedAttributes);
    }    

}