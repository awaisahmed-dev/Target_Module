<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\TimeEntry;
use yii\helpers\ArrayHelper;
use webvimark\extensions\GridPageSize\GridPageSize;
use yii\helpers\Url;
use yii\widgets\Pjax;
use kartik\datetime\DateTimePicker;
use yii\data\ArrayDataProvider;


/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\TimeEntrySearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Time Entries';
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="time-entry-index">
    <div class="card">
        <div class="card-header">
        <?php if (Yii::$app->user->role != "client"): ?>
            <?php if(Yii::$app->user->role != "provider" and Yii::$app->user->role != "medical-assistant")echo Html::a('Create Time Entry', ['create'], ['class' => 'btn btn-success']) ?>
            <?php echo Html::a('Process Schedule Time Entries', ['create-multiple'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
            <div class="dropdown float-right ml-2">
                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-print"></i> Print 
                </button>
                <div class="dropdown-menu">
                    <a href="null"class="dropdown-item grid-print" data= '<?php echo GuzzleHttp\json_encode(array('grid_name'=>'time-entry-grid', 'hide_col' => '100', 'printType'=>'all', 
                    'sub_title'=>'Time Entries List','logo_image' => Yii::$app->user->organization->id, 'main_title' => Yii::$app->user->organization->title)) ?>' >All</a>
                    <a href="null"class="dropdown-item grid-print" data= '<?php echo GuzzleHttp\json_encode(array('grid_name'=>'time-entry-grid', 'hide_col' => '100', 'printType'=>'client-print', 
                    'sub_title'=>'Time Entries List','logo_image' => Yii::$app->user->organization->id, 'main_title' => Yii::$app->user->organization->title, 
                    'client' =>['_name'=>$client->title, '_phone'=>$client->phone, '_address'=>$client->address],
                    '_month'=>Yii::$app->params['_months'][Yii::$app->request->get('_month')] , '_year'=>Yii::$app->request->get('_year') )) ?>'>Client</a>
                    <a href="null"class="dropdown-item grid-print" data= '<?php echo GuzzleHttp\json_encode(array('grid_name'=>'time-entry-grid', 'hide_col' => '100', 'printType'=>'provider-print', 
                    'sub_title'=>'Time Entries List','logo_image' => Yii::$app->user->organization->id, 'main_title' => Yii::$app->user->organization->title ,
                     'provider' =>['_name'=>$provider->title, '_dba'=>$provider->user->profile->work_at, '_phone'=>$provider->user->profile->phone, '_address'=>$provider->user->profile->address], 
                     '_month'=>Yii::$app->params['_months'][Yii::$app->request->get('_month')] , '_year'=>Yii::$app->request->get('_year') )) ?>' >Provider</a>
                </div>
            </div>

            <?php if(Yii::$app->request->get('TimeEntrySearch')['provider_id'] and Yii::$app->user->role != "client"):
                 echo Html::a('Approve Payments', ['index?approval=1&TimeEntrySearch[provider_id]='.Yii::$app->request->get('TimeEntrySearch')['provider_id'].''], ['class' => 'btn btn-success float-right']);
             endif; ?>

            <div class="ml-2 mr-2 float-right">
            <?=  webvimark\extensions\GridPageSize\GridPageSize::widget([        'pjaxId'=>'time-entry-grid-pjax', 'class'=>'float-right']) ?>
            </div>
        </div>
        <?php yii\widgets\Pjax::begin([        'id'=>'time-entry-grid-pjax','timeout' => 5000 ]) ?>

        <div class="card-body p-0">
             
            <?php  echo $this->render('_search', ['model' => $searchModel]); ?>


             <?php if(Yii::$app->request->get('TimeEntrySearch')['type'] == 110): // NP Supervision?>
                <?php  $supervisor_id = Yii::$app->user->role == "provider"? Yii::$app->user->id: Yii::$app->request->get('TimeEntrySearch')['provider_id'];
                    extract (TimeEntry::getNPStats($supervisor_id, Yii::$app->request->get('_month'), Yii::$app->request->get('_year')));
                                ?>
            <div class="card-body p-0">
            <!-- Key Metrics Section -->
            <div class="p-3">
                <h2>Supervision Summary</h2>
                <!-- Summary Widgets: Providers, Clients, Locations -->
                
                <div class="row mb-4">
                    <?php if($midlevel):?>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-success">
                            <div class="inner">
                                <h3><?php echo $midlevel?></h3>
                                <p>Mid-level Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                       
                    </div>
                    <?php endif;?>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-info">
                            <div class="inner">
                                <h3><?php echo $overage;?></h3>
                                <p>Overage Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-danger">
                            <div class="inner">
                                <h3><?php echo $chartReviewes?></h3>
                                <p>Chart Reviewes Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-secondary">
                            <div class="inner">
                                <h3><?php echo $midlevel+$overage+$chartReviewes;?></h3>
                                <p>Total Hours</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <!-- <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a> -->
                        </div>
                    </div>
                </div>


                 <div class="row mb-4">
                        <div class="col-lg-12">
                            <h2>Supervision Breakdown</h2>
                            <?php 
                                 $supervisionDataProvider = new ArrayDataProvider([
                                    'allModels' => TimeEntry::find()->where(['type'=>107, 'status'=>1])
                                    ->select('provider_id, sum(duration) as sum_hours')
                                    ->andFilterWhere(['in', 'provider_id',
                                
                                Provider::find()->select('id')->where(['supervisor_id'=>Yii::$app->request->get('TimeEntrySearch')['provider_id']
                                ])])
                                    ->groupBy('provider_id')
                                    ->asArray()
                                    ->all(),
                                    'pagination' => [
                                        'pageSize' => 10, // Items per page
                                    ],
                                    'sort' => [
                                        'attributes' => ['provider_id', 'sum_hours'], // Allow sorting by these columns
                                    ],
                                ]);
                            ?>
                            <?php echo GridView::widget([
                                    'layout' => "{items}\n{pager}",
                                    'options' => [
                                        'class' => ['gridview', 'table-responsive'],
                                    ],
                                    'tableOptions' => [
                                        'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                                    ],
                                    'id'=>'supervsion-provider-grid',
                                    'showFooter' => true,
                                    'dataProvider' => $supervisionDataProvider,
                                    
                                    
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        
                                        ['attribute'=> 'provider_id', 'label'=>'Provider', 'value'=> function($model) 
                                            { return Provider::find()->where(['id'=>$model['provider_id']])->one()->title; 
                                            },
                                        ], 
                                        
                                        ['attribute'=> 'sum_hours', 'label'=>'Supervision Hours',
                                         'footer' => TimeEntry::getTotal($supervisionDataProvider->models, 'sum_hours'),
                                        ]
                                    ]
                            ]);?>    

                        </div>
                 </div>
            </div>


            <?php endif;?>
    
            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'id'=>'time-entry-grid',
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'showFooter' =>true,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    ['class' => \common\widgets\ActionColumn::class,
                    'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                    'options' => ['style' => 'width: 5%'],
                    'visibleButtons' => [
                            'update' => function ($model) {
                                return Yii::$app->user->role == 'trackAdmin' or (Yii::$app->user->role != "client" && $model->is_locked == 0); 
                            },
                            
                        ],
                    'template' => Yii::$app->user->role == 'client' ? '{view} {delete}' : '{view} {update} {delete}',

                    
                    ],

                    'id',
                    // 'organization_id',
                    [
                        'attribute' => 'start_time',
                        
                        'format' => 'timelabel',
                        'filter' => DateTimePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'start_time',
                        ]),
                    ],
                    [
                        'attribute' => 'end_time',
                        
                        'format' => 'timelabel',
                        'filter' => DateTimePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'end_time',
                        ]),
                    ],
                    ['attribute' =>'schedule.hours',
                    'contentOptions' => ['class' => 'client-non-print'],  'headerOptions' => ['class' => 'client-non-print'] ,  'footerOptions' => ['class' => 'client-non-print'],
                    ],
                    ['attribute' => 'location_id', 'label'=>'Site Name', 'value' => function($model) { return $model->location->name; }, 'filter' => ArrayHelper::map(Location::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'), 'visible'=> Yii::$app->user->role != "client"],
                    ['label'=>'Billing Type', 'value' => function($model){return Contract::TYPES[$model->contract->type];}],
                    
                    ['attribute' =>'duration', 'label'=>'Billed Hour', 'format'=>'html', 'value'=> function($model) {  $inPerson = $model->in_person? ' <i class="fa-fw fas fa-user text-success" title="in person"></i>': ""; return $model->duration. $inPerson ; }, 'visible'=> Yii::$app->request->get('TimeEntrySearch')['contract_id'] == null || Contract::findOne(Yii::$app->request->get('TimeEntrySearch')['contract_id'])->type ==0,
                        'footer' => (Yii::$app->request->get('TimeEntrySearch')['provider_id'] or Yii::$app->request->get('TimeEntrySearch')['client_id'])?
                            TimeEntry::getTotal($dataProvider->models, 'duration')
                            :""
                    ],
                    
                    ['attribute' => 'contract_id', 'value' => function($model) { return $model->contract->title; }, 'filter' => ArrayHelper::map(Contract::find()->getContractsList()->active()->all(), 'id', 'title'), 'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],],
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; },'filter' => ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'), 'visible'=> (Yii::$app->user->role != "provider" && Yii::$app->request->get('TimeEntrySearch')['provider_id'] == null),
                    'footer' => Yii::$app->request->get('TimeEntrySearch')['provider_id']?
                    'Provider Total'
                    :""
                    ],
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'filter' => ArrayHelper::map(Client::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'), 'visible'=> (Yii::$app->user->role != "client" and Yii::$app->user->role !='provider' ) && Yii::$app->request->get('TimeEntrySearch')['client_id'] == null,
                    'contentOptions' => ['class' => 'provider-non-print'],  'headerOptions' => ['class' => 'provider-non-print'] ,  'footerOptions' => ['class' => 'provider-non-print'],
                    ],
                    
                   [ 'attribute' => 'title', 
                    'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                   ],
                    // 'details:ntext',
                    
                    // ['attribute'=> 'provider_fee', 'visible'=> Yii::$app->user->role != "client"],
                    // ['attribute' =>'client_charge',  'visible'=> Yii::$app->user->role != "provider"],
                    
                    ['attribute' =>'initial_count', 'label'=>'Initial', 'visible'=> Yii::$app->request->get('TimeEntrySearch')['contract_id'] == null || Contract::findOne(Yii::$app->request->get('TimeEntrySearch')['contract_id'])->type ==1,
                        'footer' => (Yii::$app->request->get('TimeEntrySearch')['provider_id'] or Yii::$app->request->get('TimeEntrySearch')['client_id'])?
                            TimeEntry::getTotal($dataProvider->models, 'initial_count')
                            :""
                    ],
                    ['attribute' =>'count', 'label'=>'Follow-up', 'visible'=> Yii::$app->request->get('TimeEntrySearch')['contract_id'] == null || Contract::findOne(Yii::$app->request->get('TimeEntrySearch')['contract_id'])->type ==1,
                        'footer' => (Yii::$app->request->get('TimeEntrySearch')['provider_id'] or Yii::$app->request->get('TimeEntrySearch')['client_id'])?
                            TimeEntry::getTotal($dataProvider->models, 'count')
                            :""
                    ],
                    ['attribute'=>'reason_for_change',
                        'value'=> function($model) {  return $model->reasons[$model->reason_for_change]; }, 
                        'contentOptions' => ['class' => 'client-non-print'],  'headerOptions' => ['class' => 'client-non-print'] ,  'footerOptions' => ['class' => 'client-non-print'],
                        'visible'=> ( Yii::$app->request->get('TimeEntrySearch')['provider_id'] != null)
                    ],
                        
                    ['attribute'=>'type',
                        'value'=> function($model) {  return $model->type> 0 ? Yii::$app->params['time-entry-types'][$model->type]: ""; }, 
                        'contentOptions' => ['class' => 'client-non-print'],  'headerOptions' => ['class' => 'client-non-print'] ,  'footerOptions' => ['class' => 'client-non-print'],
                        'visible'=> ( Yii::$app->request->get('TimeEntrySearch')['provider_id'] != null)
                    ],    
                    ['attribute'=>'total_fee', 'format'=>'currency', 
                        'contentOptions' => ['class' => 'client-non-print'],  'headerOptions' => ['class' => 'client-non-print'] ,  'footerOptions' => ['class' => 'client-non-print'],
                        'visible'=> Yii::$app->user->can('viewDollarAmount'),
                        'footer' => Yii::$app->request->get('TimeEntrySearch')['provider_id']?
                        Yii::$app->formatter->asCurrency( TimeEntry::getTotal($dataProvider->models, 'total_fee'))
                        :""
                    ],
                    ['attribute'=>'addon_sum', 'format'=>'currency',
                        'contentOptions' => ['class' => 'client-non-print'],  'headerOptions' => ['class' => 'client-non-print'] ,  'footerOptions' => ['class' => 'client-non-print'],
                        'visible'=> Yii::$app->user->can('viewDollarAmount'),
                        'footer' => Yii::$app->request->get('TimeEntrySearch')['provider_id']?
                        Yii::$app->formatter->asCurrency( TimeEntry::getTotal($dataProvider->models, 'addon_sum'))
                        :""] ,
                    ['label'=>'Total', 'format'=>'currency', 'value'=> function($model) { return $model->total_fee + $model->addon_sum; },
                        'contentOptions' => ['class' => 'client-non-print'],  'headerOptions' => ['class' => 'client-non-print'] ,  'footerOptions' => ['class' => 'client-non-print'],
                        'visible'=> Yii::$app->user->can('viewDollarAmount'),
                        'footer' => Yii::$app->request->get('TimeEntrySearch')['provider_id']?
                        Yii::$app->formatter->asCurrency( TimeEntry::getTotal($dataProvider->models, 'addon_sum')+TimeEntry::getTotal($dataProvider->models, 'total_fee'))
                        :""] ,
                    ['attribute'=>'rate', 'format'=>'currency', 'label' =>'Client Total',
                        'contentOptions' => ['class' => 'provider-non-print'],  'headerOptions' => ['class' => 'provider-non-print'] ,  'footerOptions' => ['class' => 'provider-non-print'],
                        'visible'=> Yii::$app->user->can('viewDollarAmount') and Yii::$app->user->role != "provider",
                        'footer' => Yii::$app->request->get('TimeEntrySearch')['client_id']?
                        Yii::$app->formatter->asCurrency( TimeEntry::getTotal($dataProvider->models, 'rate'))
                        :""
                    ],
                    
                    // 'start_time:timelabel',
                    // 'end_time:timelabel',
                   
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
                        'attribute' => 'status',
                        
                        'filter' => [
                            1 => 'Submitted',
                            5 => 'Approved',
                            0 => 'Inactive'
                        ],
                        'format' => 'testatuslabel', 
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                    ],
                    // 'created_by',
                    // 'updated_by',
                    [
                        'attribute' => 'updated_by',
                        
                        'label' => 'Updated By',
                        'format'=>'userlabel',
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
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
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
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
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                        'filter' => \common\widgets\DateRangePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'updated_at',
                        ]),
                    ],
                    [
                        'attribute' => 'created_at',
                        
                        'format' => 'datetime',
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                        'filter' => \common\widgets\DateRangePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'created_at',
                           
                        ]),
                    ],
                    // 'updated_at',
                ],
            ]); ?>
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
        <?php yii\widgets\Pjax::end() ?>
    </div>

</div>
