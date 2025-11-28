<?php

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\grid\GridView;
use yii\helpers\Url;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Provider;
use backend\modules\general_options\models\Service;
use yii\helpers\ArrayHelper;
use kartik\date\DatePicker;




/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\ContractSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Assigned Contracts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contract-index">
    <div class="card">
        <div class="card-header">
            <!-- Hide Create Button  -->
            <?php if (Yii::$app->user->role != "office-admin-scheduler" && Yii::$app->user->role != "operation-assistant-data-entry" && Yii::$app->user->role != "finance-manager" && Yii::$app->user->role != "client"): ?>
          
        <?php echo GhostHtml::a('Create Contract', ['create'], ['class' => 'btn btn-success']) ?>
    <?php endif; ?>
            <?php //echo Html::a('Process Payments', ['index?process=1'], ['class' => 'btn btn-primary float-right']) ?>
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
                    ['attribute' => 'service_id', 'value' => function($model) { return $model->service->name; }
                    ,'filter' => ArrayHelper::map(Service::find()->active()->all(), 'id', 'name'),],
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client" and Yii::$app->user->role != "provider",
                    'filter' => ArrayHelper::map(Client::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'),
                    ],
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider" and Yii::$app->user->role != "client",
                    'filter' => ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'),],
                    'title',
                    
                    // 'details:ntext',

                    [
                        'attribute' => 'type',
                        'value' => function($model) {
                            return $model->types[$model->type];
                        },
                        'label' => 'Type',
                        'filter' => \backend\modules\timetrack\models\Contract::TYPES, 
                        
                    ],
                    [
                        'attribute' => 'type_client_contract',
                        'value' => function($model) {
                            return $model->type_client_contract? $model->types[$model->type_client_contract]: $model->types[$model->type];
                        },
                        'label' => 'Client Contract',
                        'filter' => \backend\modules\timetrack\models\Contract::TYPES, 
                        
                    ],
                    
                   

                    
                    // ['attribute' => 'provider_fee', 'visible'=> Yii::$app->user->role != "client"],
                    // [ 'attribute' =>'client_charges', 'visible'=> Yii::$app->user->role != "provider"],
                    // 'additional_fee_label',
                    // 'additional_fee',
                    
                    // 'currency',
                    [
                        'attribute' => 'status',
                        'format'=>'statuslabel',
                        'label' => 'Status',
                        'filter' => Contract::getContractStatusOptions(),
                    ],
                    [
                        'attribute' => 'start_date',
                        'format'=>'date',
'filter' => \kartik\date\DatePicker::widget([
    'model' => $searchModel,
    'attribute' => 'start_date',
    'pluginOptions' => [
        'format' => 'yyyy-mm-dd',
        'autoclose' => true,
        'todayHighlight' => true,
    ],
]),
                    ],
                    
                    [
                        'attribute' => 'end_date',
                        'format'=>'date',
'filter' => \kartik\date\DatePicker::widget([
    'model' => $searchModel,
    'attribute' => 'end_date',
    'pluginOptions' => [
        'format' => 'yyyy-mm-dd',
        'autoclose' => true,
        'todayHighlight' => true,
    ],
]),
                    ],
                    
                    
                    // 'created_by',
                    // 'updated_by',
                    [
                        'attribute' => 'updated_by',
                        
                        'label' => 'Updated By',
                        'format'=>'userlabel',
                        'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'updated_by', $searchModel->getUserList(), [
                            'prompt' => 'Select User',
                            'class' => 'form-control',
                        ]),
                        'visible' => Yii::$app->user->role != 'provider' && !Yii::$app->user->role != 'client',
                    ],
                    [
                        'attribute' => 'created_by',
                        
                        'label' => 'Created By',
                        'format'=>'userlabel',
                        'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'created_by', $searchModel->getUserList(), [
                            'prompt' => 'Select User',
                            'class' => 'form-control',
                        ]),
                        'visible' => Yii::$app->user->role != 'provider' && !Yii::$app->user->role != 'client',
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
                    // 'updated_at',
                    
                    ['class' => \common\widgets\ActionColumn::class,
                    'headerOptions' => ['style' => 'width:10%'],   
                    'visibleButtons' => [
                        
                         'update' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='trackAdmin' || Yii::$app->user->role =='executive-manager') ,
                         'create-schedule' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='trackAdmin' || Yii::$app->user->role =='executive-manager') ,
                         'delete' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='school-admin') 
                        ],   
                   'template' => '{view}&nbsp;&nbsp;{update}&nbsp;&nbsp;{create-time-entry}&nbsp;&nbsp;{create-multiple-time-entries}&nbsp;{create-schedule}&nbsp;{delete}  ',  
                   'buttons'=>[                
                       'create-schedule' => function ($a, $data)  {
                               $url = Url::to(['/time-track/schedule/create?contract_id='.$data->id]);
                               
                           return Html::a('<span class="fas fa-plus"></span> Schedule', $url, [
                                       'title' => Yii::t('app', 'Add Schedule') , 'class'=>'btn btn-success btn-xs  text-white', 'data-pjax' => 0
                           ]);
                       },
                       'create-time-entry' => function ($a, $data)  {
                               //$url = Url::to(['/time-track/time-entry/create?contract_id='.$data->id]);
                               $url = Url::to(['/time-track/schedule/index?calendar=1']);
                           return Html::a('<span class="fas fa-plus"></span>Time Entry', $url, [
                                       'title' => Yii::t('app', 'Add Time Entry') , 'class'=>'btn btn-primary btn-xs  text-white', 'data-pjax' => 0
                           ]);
                       },
                       'create-multiple-time-entries' => function ($a, $data)  {
                               $url = Url::to(['/time-track/time-entry/create-multiple?schedule_contract='.$data->id]);
                           return Html::a('<span class="fas fa-list"></span>Multiple Time Entry', $url, [
                                       'title' => Yii::t('app', 'Add Multiple Time Entry') , 'class'=>'btn btn-primary btn-xs  text-white', 'data-pjax' => 0
                           ]);
                       },
                    ],
                    ],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
