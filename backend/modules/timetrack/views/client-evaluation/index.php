<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\timetrack\models\Client;
use yii\helpers\ArrayHelper;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\ClientEvaluationSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = Yii::t('backend', 'Client Evaluations');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-evaluation-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Client Evaluation',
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
                    // 'organization_id',
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client",
                    'filter' => ArrayHelper::map(Client::find()->active()->all(), 'id', 'title'),
                    ],
                    'type',
                    'new_eval_time',
                    'follow_up_time',
                    'hours_standard',
                    'max_evals',
                    'max_folllow_up',
                    // 'type',
                    // 'details:ntext',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:date',
                    'updated_at:date',
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
