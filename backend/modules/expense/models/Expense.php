<?php

namespace backend\modules\expense\models;
use trntv\filekit\behaviors\UploadBehavior;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Organization;
use common\models\User;
use common\commands\SendEmailCommand;

use Yii;

/**
 * This is the model class for table "expense".
 *
 * @property int $id
 * @property string $expense_report_by_user
 * @property string $subject
 * @property string|null $details_description
 * @property string $type
 * @property string $client
 * @property int|null $status
 * @property string $date
 * @property float|null $total_amount
 * @property string|null $upload_receipt
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $is_approved
 * @property string|null $approval_date
 * @property int|null $approved_by
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string $TYPES
 */
class Expense extends \yii\db\ActiveRecord
{

    public const STATUS_DRAFT = 1;
    public const STATUS_SUBMITTED = 2;
    public const STATUS_PAID = 3;

    // public const TYPES = [0 => 'Client billable', 1 => 'Internal Billable'];
    public const TYPES = [0 => 'License', 1 => 'Malpractice', 2 =>'DEA Registration', 3=>'Shipping', 4=>'QIC mandated CME Registration',
    5 =>'BLS Training', 6=>'Other'
    ];

    public $uploadAttr;

    // public static function getTypeOptions()
    // {
    //     return [
    //         self::TYPE_CLIENT_BILLABLE => 'Client Billable',
    //         self::TYPE_INTERNAL_BILLABLE => 'Internal Billable',
    //     ];
    // }
    
    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_SUBMITTED => 'Submitted',
        self::STATUS_PAID => 'Paid',
    ];

    
    public static function getStatusOptions(){
        $statuses = self::STATUSES;
        if (Yii::$app->user->role === 'provider' || Yii::$app->user->role === 'ma') {
            unset($statuses[self::STATUS_PAID]);
        }
        return $statuses;
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expense';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[ 'subject', 'type', 'date', 'total_amount'], 'required'],
            // [['client_id'], 'required', 
            //'when' => function($model) {return $model->type == 0;},'skipOnEmpty' => true, 'enableClientValidation' => false
            // ],
             [['expense_report_by_user','type', 'date'], 'unique', 'targetAttribute' => ['expense_report_by_user', 'type', 'date'], 'message' => 'A similar entry exists for the same type of expense for Date and Type are you sure you want to create/edit this expense entry'],
            [['details_description'], 'string'],
            [['client_id','status', 'created_by', 'updated_by', 'created_at', 'updated_at','organization_id', 'is_approved', 'approved_by'], 'integer'],
            [['date', 'uploadAttr'], 'safe'],
            [['total_amount'], 'number'],
            [['expense_report_by_user', 'subject', 'type', 'upload_receipt', 'upload_receipt_base_url'], 'string', 'max' => 255],
        ];
    }
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
            [
                'class' => UploadBehavior::class,
                'attribute' => 'uploadAttr',
                'pathAttribute' => 'upload_receipt',
                'baseUrlAttribute' => 'upload_receipt_base_url',
            ],
        ];    
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'expense_report_by_user' => 'By Provider / User',
            'subject' => 'Subject',
            'details_description' => 'Details Description',
            'type' => 'Type',
            'client_id' => 'Client',
            'status' => 'Status',
            'date' => 'Date',
            'total_amount' => 'Total Amount',
            'uploadAttr' =>  'Upload Receipt',
            'upload_receipt' =>  'Upload Receipt',
            'created_by' => 'Created By',
            'approved_by' => 'Approved By',
            'approval_date' => 'Approval Date',
            'is_approved' => 'Approved',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * {@inheritdoc}
     * @return ExpenseQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new ExpenseQuery(get_called_class());
    }

    public function getClient()
    {
        return $this->hasOne(Client::className(), ['id' => 'client_id']);
    }
    public function getOrganization()
    {
        return $this->hasOne(Organization::className(), ['id' => 'organization_id']);
    }
    public function getLoggedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
    
    public function getExpenseReportUser()
    {
        return $this->hasOne(User::class, ['id' => 'expense_report_by_user']);
    }

    public function sendEmailNotification() {
        try {         
            // Trigger email when status changes to SUBMITTED (2)
            if ($this->status == self::STATUS_SUBMITTED) { 
                // Get provider name
                $providerName = 'Provider';
                if ($this->expenseReportUser && $this->expenseReportUser->userProfile) {
                    $providerName = $this->expenseReportUser->userProfile->full_name ?: $this->expenseReportUser->username;
                }
                
                // Email to approvers: Cortney and Brandi
                $to = [
                    'brandi.t@pmpitelemed.com' => 'Brandi',
                    'cortneys@pmpitelemed.com' => 'Cortney'
                ];
                
                Yii::$app->commandBus->handle(new SendEmailCommand([
                    'subject' => Yii::t('frontend', $providerName . ' has submitted a new expense for your review'),
                    'view' => 'expense-submitted',
                    'to' => $to,
                    'from' => [Yii::$app->params['robotEmail'] => 'PMPI Time Track'],
                    'params' => [
                        'expense' => $this,
                        'providerName' => $providerName
                    ]
                ]));
            }
        } catch(\Exception $e) {
            // Silently fail to not interrupt the save process
        }
    }

    public function beforeSave($insert) {
        
        if (parent::beforeSave($insert)) {
            
            if(!isset($this->organization_id) && $insert)
              $this->organization_id = Yii::$app->user->organization->id;
            if(Yii::$app->user->role == 'provider' && $insert)
              $this->expense_report_by_user = Yii::$app->user->id;

            $this->client_id = $this->client_id ?? 1; // Set this timebeing to 1 to avoid FK error. later decied about this 

        }

        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        // Send email notification when expense is submitted
        if (isset($changedAttributes['status']) || ($insert && $this->status == self::STATUS_SUBMITTED)) {
            $this->sendEmailNotification();
        }
        parent::afterSave($insert, $changedAttributes);
    }
}
