<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\expense\models\Expense; 
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use yii\helpers\ArrayHelper;

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\search\expenseSearch $searchModel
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
            <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    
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
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'id',
                    'expense_report_by_user',
                    'subject',
                    'details_description:ntext',
                    //['attribute' => 'type', 'value' => function($model) { return $model->types[$model->type]; }],
                    ['attribute' => 'type', 'value' => function($model) { return Expense::TYPES[$model->type]; }],

                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client",
                    'filter' => ArrayHelper::map(Client::find()->all(), 'id', 'title'),
                    ],
                    // 'status',
                    // 'date',
                'total_amount:currency',
                    // 'upload_receipt',
                    // 'created_by',
                    // 'updated_by',
                    // 'created_at',
                    // 'updated_at',
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
