<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\expense\models\Expense; 
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use backend\modules\UserManagement\models\iUser as User;
use yii\helpers\ArrayHelper;

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\search\ExpenseSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = Yii::t('backend', 'Expenses');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-index">
    <div class="card">
        
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Expense',
]), ['create'], ['class' => 'btn btn-success']) ?>
        </div>

        <div class="card-body p-0">
            <?php echo $this->render('_search', ['model' => $searchModel]); ?>
    
            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'showFooter' =>true,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'id',
                    [ 'attribute' => 'expense_report_by_user', 'format' => 'userlabel',
                     'label' => 'Provider', 'visible'=> Yii::$app->user->role != "provider",
                    'filter' => ArrayHelper::map(User::find()->all(), 'id', 'username'),],
                    'subject',
                    // 'details_description:ntext',
                    [
                        'attribute' => 'billable_to',
                        'label' => 'Billable To',
                        'value' => function($model) {
                            return Expense::getBillableOptions()[$model->billable_to] ?? $model->billable_to;
                        },
                        'filter' => Expense::getBillableOptions(),
                        'filterInputOptions' => ['prompt' => 'All', 'class' => 'form-control'],
                    ],
                    [
                        'attribute' => 'type',
                        'label' => 'Expense Type',
                        'value' => function($model) { return Expense::TYPES[$model->type] ?? 'Unknown'; },
                        'filter' => Expense::TYPES
                    ],
                    [
                        'attribute' => 'client_id',
                        'label' => 'Clinic Group',
                        'value' => function($model) {
                            return $model->contract ? $model->client->title : '-';
                        },
                        'filter' => \yii\helpers\ArrayHelper::map(
                            \backend\modules\timetrack\models\Client::find()->active()->orderBy(['title' => SORT_ASC])->all(),
                            'id',
                            'title'
                        ),
                        'filterInputOptions' => ['prompt' => 'Client', 'class' => 'form-control'],
                        'visible' => Yii::$app->user->role != "client",
                    ],
                    [
                        'attribute' => 'contract_id',
                        'label' => 'Clinic Group Contract',
                        'value' => function($model) {
                            return $model->contract ? $model->contract->title : '-';
                        },
                        'filter' => \yii\helpers\ArrayHelper::map(
                            \backend\modules\timetrack\models\Contract::find()->active()->orderBy(['title' => SORT_ASC])->all(),
                            'id',
                            'title'
                        ),
                        'filterInputOptions' => ['prompt' => 'All', 'class' => 'form-control'],
                        'visible' => Yii::$app->user->role != "client",
                    ],
                //'status:expensestatuslabel',
                [
                    'attribute' => 'status',
                    
                    'filter' => [
                        1 => 'Draft',
                        2 => 'Submitted',
                        3 =>  'Paid'
                    ],
                    'format' => 'expensestatuslabel', 
                ],
                [
                    'attribute' => 'is_approved',
                    'format' => 'boolean',
                    'filter' => [0 => 'No', 1 => 'Yes'],
                ],
                
                'date:date',
               [ 'attribute' => 'total_amount',
                'format' => 'currency',
                'footer' => //Yii::$app->request->get('ExpenseSearch')['client_id'] && Yii::$app->request->get('ExpenseSearch')['expense_report_by_user']?
                        Yii::$app->formatter->asCurrency( Expense::getTotal($dataProvider->models, 'total_amount')) 
                        //:""
                ],
                [
                        'attribute' => 'is_locked',
                        
                        'filter' => [
                            1 => 'Locked',
                            0 => 'New'
                        ],
                        'format' => 'locklabel',
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                         
                ],
                [
                    'attribute' => 'updated_by',
                    
                    'label' => 'Updated By',
                    'format'=>'userlabel',
                    'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'updated_by', $searchModel->getUserList(), [
                        'prompt' => 'Select User',
                        'class' => 'form-control',
                    ]),
                ],
                [
                    'attribute' => 'created_by',
                    
                    'label' => 'Created By',
                    'format'=>'userlabel',
                    'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'created_by', $searchModel->getUserList(), [
                        'prompt' => 'Select User',
                        'class' => 'form-control',
                    ]),
                ],
                //'updated_by:userlabel',
                [
                    'attribute' => 'updated_at',
                    
                    'format' => 'datetime',
                    'filter' => \common\widgets\DateRangePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'updated_at',
                    ]),
                ],
                [
                    'attribute' => 'created_at',
                    
                    'format' => 'datetime',
                    'filter' => \common\widgets\DateRangePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'created_at',
                    ]),
                ],
                    
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
