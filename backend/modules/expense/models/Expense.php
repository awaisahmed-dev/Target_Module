<?php

namespace backend\modules\expense\models;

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
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class Expense extends \yii\db\ActiveRecord
{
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
            [['expense_report_by_user', 'subject', 'type', 'client', 'date'], 'required'],
            [['details_description'], 'string'],
            [['status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['date'], 'safe'],
            [['total_amount'], 'number'],
            [['expense_report_by_user', 'subject', 'type', 'client', 'upload_receipt'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'expense_report_by_user' => 'Expense Report By User',
            'subject' => 'Subject',
            'details_description' => 'Details Description',
            'type' => 'Type',
            'client' => 'Client',
            'status' => 'Status',
            'date' => 'Date',
            'total_amount' => 'Total Amount',
            'upload_receipt' => 'Upload Receipt',
            'created_by' => 'Created By',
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
}
