<?php

use yii\helpers\Html;
use yii\grid\GridView;

use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Provider;
use backend\modules\general_options\models\Service;
use yii\helpers\ArrayHelper;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\search\RateCardSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */
if(Yii::$app->controller->id == "rate-card"):
    $this->title = Yii::t('backend', 'Rate Cards');
    $this->params['breadcrumbs'][] = $this->title;
endif;
?>
<div class="rate-card-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Rate Card',
]), ['/general-options/rate-card/create?objectid='.Yii::$app->request->get('id').'&object_type='.Yii::$app->controller->id], ['class' => 'btn btn-success', 'target' => '_blank']) ?>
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
                    ['attribute' => 'service_id', 'value' => function($model) { return $model->service->name; }
                    ,'filter' => ArrayHelper::map(Service::find()->active()->all(), 'id', 'name'),],
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client" and Yii::$app->user->role != "provider",
                    'filter' => ArrayHelper::map(Client::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'),
                    'visible'=> Yii::$app->user->role != "client" && Yii::$app->controller->id != "client" && Yii::$app->controller->id != "provider",
                    ],
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider" and Yii::$app->user->role != "client",
                    'filter' => ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'),
                    'visible'=> Yii::$app->user->role != "provider" && Yii::$app->controller->id != "provider" && Yii::$app->controller->id != "client",
                    ],
                    'title',
                    
                    // 'details:ntext',

                    [
                        'attribute' => 'contract_type',
                        'value' => function($model) {
                            return $model->Types[$model->contract_type];
                        },
                        'label' => 'Type',
                        'filter' => \backend\modules\timetrack\models\Contract::TYPES, 
                        
                    ],
                    'amount:currency',
                    'start_date:datelabel',
                    // 'end_date',
                    'status:statuslabel',
                    // 'created_by',
                    // 'updated_by',
                    // 'created_at',
                    // 'updated_at',
                    
                    ['class' => \common\widgets\ActionColumn::class,'controller' => '/general-options/rate-card',],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
