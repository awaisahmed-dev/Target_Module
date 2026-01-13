<?php
use yii\helpers\Url;

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Provider;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\DuePaymentsSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Due Payments';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="due-payments-index">
    <div class="card">
        <div class="card-header">
            
            <?php //echo GhostHtml::a('Create Due Payments', ['create'], ['class' => 'btn btn-success']) ?>
            
        </div>

        <div class="card-body p-0">
            <?php  echo $this->render('_search', ['model' => $searchModel]); ?>
    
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
                    // ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'filter' => ArrayHelper::map(Provider::find()->active()->all(), 'id', 'title'), 'visible'=> Yii::$app->user->role != "provider"],
                    [
                    'attribute' => 'provider_title', // Must match the Search model property
                    'value' => 'provider.title', // Path to the actual data
                    'label' => 'Provider',
                    'filter' => ArrayHelper::map(Provider::find()->active()->orderBy(['title' => SORT_ASC])->all(), 'id', 'title'),
                    'visible'=> Yii::$app->user->role != "provider"
                    ],
                    // ['attribute' => 'contract_id', 'value' => function($model) { return $model->contract->title; }, 'filter' => ArrayHelper::map(Contract::find()->getContractsList()->all(), 'id', 'title'),],
                    'total_amount:currency',
                    'title',
                    // 'details:ntext',
                    'date:date',
                    
                    'payment_status:paymentstatuslabel',
                    [
                        'attribute' => 'status',
                        
                        'filter' => [
                            1 => 'Active',
                            0 => 'Inactive'
                        ],
                        'format' => 'statuslabel', 
                    ],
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
                    // 'contract_id',
                    
                    ['class' => \common\widgets\ActionColumn::class,
                    'headerOptions' => ['style' => 'width:10%'],   
                    'visibleButtons' => [
                        
                         'update' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='trackAdmin' || Yii::$app->user->role =='general-manager') ,
                         
                         'delete' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='school-admin') 
                        ],   
                   'template' => '{view}&nbsp;&nbsp;{update}&nbsp;&nbsp;{print}  ',  
                   'buttons'=>[                
                       'print' => function ($a, $data)  {
                               $url = Url::to(['/time-track/due-payments/view?id='.$data->id.'&print=1']);
                               
                           return Html::a('<span class="fas fa-print"></span> Print', $url, [
                                     'target'=>'_blank',  'title' => Yii::t('app', 'Print') , 'class'=>'btn btn-success btn-xs  text-white', 'data-pjax' => 0
                           ]);
                       },],
                    ]
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
