<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\timetrack\models\ClinicGroup;
use backend\modules\timetrack\models\Provider;
use yii\helpers\ArrayHelper;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\TimeOffSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Time Offs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="time-off-index">
    <div class="card">
        <div class="card-header">
        <?php if (Yii::$app->user->role != "client"): ?>
            <?php echo Html::a('Create Time Off', ['create'], ['class' => 'btn btn-success']) ?>
            <?php endif; ?>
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
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"
                    ,'filter' => ArrayHelper::map(Provider::find()->all(), 'id', 'title'),],
                    // 'details:ntext',
                    // 'start_date:date',
                    'start_time:timelabel',
                    // 'start_time:date',
                    // 'end_date:date',
                    // 'end_time:date',
                   'end_time:timelabel',
                   'approved_at:date',
                    'approved_by:userlabel',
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
                    
                    [
                        'class' => \common\widgets\ActionColumn::class,
                        'visibleButtons' => [
                            'update' => function ($model) {
                                return Yii::$app->user->role != "client"; 
                            },
                            'delete' => true, 
                            'view' => true,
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
