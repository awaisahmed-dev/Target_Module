<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\Expense $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Expenses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-view">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
           
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'expense_report_by_user:userlabel',
                    'subject',
                    [
                        'attribute' => 'billable_to',
                        'value' => function($model) {
                            return backend\modules\expense\models\Expense::getBillableOptions()[$model->billable_to] ?? $model->billable_to;
                        },
                    ],
                    [
                        'attribute' => 'type',
                        'value' => function($model) {
                            return backend\modules\expense\models\Expense::TYPES[$model->type] ?? 'Unknown';
                        },
                    ],
                    [
                        'attribute' => 'contract_id',
                        'value' => function($model) {
                            return $model->contract ? $model->contract->title : '-';
                        },
                        'visible' => $model->billable_to === backend\modules\expense\models\Expense::BILLABLE_CLIENT,
                    ],
                    'details_description:ntext',
                    'status:expensestatuslabel',
                    'date:date',
                    'total_amount:currency',
                    'is_approved:boolean',
                    'approved_by:userlabel',
                    ['attribute'=>'upload_receipt',
                    'format' =>'raw', 
                        'value'=>function($model){
                            return Html::a(
                                Html::img($model->upload_receipt_base_url.'/'.$model->upload_receipt, ['width' => 100]), 
                        $model->upload_receipt_base_url.'/'.$model->upload_receipt,['target'=>'_blank']
                        );
                    }],
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:date',
                    'updated_at:date',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
