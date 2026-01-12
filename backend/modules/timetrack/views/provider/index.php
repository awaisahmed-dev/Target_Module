<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\ProviderSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Providers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="provider-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Provider', ['create'], ['class' => 'btn btn-success']) ?>
            <?php echo Html::a('Search', '', ['class' => 'btn btn-success float-right', 'data-target'=>"#provider-search", 'data-toggle'=>"collapse"]) ?>
        </div>

        <div class="card-body p-0">
            <?php  echo $this->render('_search', ['model' => $searchModel, 'providers' => $providers]); ?>
    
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
                    // 'title',
                    ['attribute'=> 'title', 'format' => 'raw',
                     'value' => function ($model) {
                        return Html::a($model->title, ['view', 'id' => $model->id]); }],
                    ['attribute'=> 'user.profile.medical_concern', 'label'=>'DBA', 
                     'value' => function ($model) {
                        return substr($model->user->profile->medical_concern, 0, 25); }],
                    // 'details:ntext',
                    // 'per_hour_fee:currency',
                    // 'per_occurence_initial_fee:currency',
                    // 'per_occurence_follow_up_fee:currency',
                    // 'np_supervision_fee:currency',
                    // 'student_supervision_wk:currency',
                    // 'per_day_fee:currency',
                    // 'in_person',
                    ['attribute'=> 'user.profile.phone', 'label'=>'Phone'],
                    ['attribute'=> 'user.profile.cell_number', 'label'=>'Cell Number'],
                    ['attribute'=> 'user.profile.fax', 'label'=>'Fax'],
                    [
                        'attribute' => 'status',
                        
                        'filter' => [
                            1 => 'Active',
                            0 => 'Inactive'
                        ],
                        'format' => 'statuslabel', 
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
                    // 'updated_at',
                    
                    ['class' => \common\widgets\ActionColumn::class,
                    'headerOptions' => ['style' => 'width:10%'],   
                    'visibleButtons' => [
                        
                         'update' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='trackAdmin' || Yii::$app->user->role =='general-manager') ,
                         'create-schedule' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='trackAdmin' || Yii::$app->user->role =='general-manager') ,
                         'delete' =>  (Yii::$app->user->isSuperadmin || Yii::$app->user->role =='trackAdmin') 
                        ],   
                   'template' => '{view}&nbsp;&nbsp;{update}&nbsp;&nbsp;{update-profile}&nbsp;&nbsp;',  //{delete}
                   'buttons'=>[                
                       'update-profile' => function ($a, $data)  {
                               $url = Url::to('/user-management/user-profile/view?user_id=' . $data->user_id);
                               
                           return Html::a('<span class="fas fa-edit"></span> Profile', $url, [
                                       'title' => Yii::t('app', 'Upadte Profile') , 'class'=>'btn btn-success btn-xs  text-white', 'data-pjax' => 0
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
