<?php

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\grid\GridView;
use backend\modules\timetrack\models\Provider;
use backend\modules\general_options\models\Location;
use yii\helpers\ArrayHelper;
use webvimark\extensions\GridPageSize\GridPageSize;
use yii\helpers\Url;
use yii\widgets\Pjax;
use kartik\datetime\DateTimePicker;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\ServiceFeedbackSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Service Feedbacks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-feedback-index">
    <div class="card">
        <div class="card-header"> 
            <div class="ml-2 mr-2 float-right">
                <?php echo Html::a('Reports', ['/dashboard/progress-feedback-reports'], ['class' => 'btn btn-primary']) ?>
                <a href="null"class="float-right ml-2 mr-2 grid-print btn btn-primary" data= '<?php echo GuzzleHttp\json_encode(array('grid_name'=>'service-feedback-grid', 'hide_col' => '19, 18, 17, 16, 15', 'printType'=>'all', 
                    'sub_title'=>'Service Feedback List','logo_image' => Yii::$app->user->organization->id, 'main_title' => Yii::$app->user->organization->title)) ?>' ><i class="fa fa-print"></i> Print</a>
            </div>
            <div class="ml-2 mr-2 float-right">
            <?=  webvimark\extensions\GridPageSize\GridPageSize::widget([        'pjaxId'=>'progress-feedback-grid-pjax', 'class'=>'float-right']) ?>
            </div>  
            
        <?php if (!in_array(Yii::$app->user->role, ["provider", "finance-manager","client"])): ?>

            <?php echo GhostHtml::a('Create Service Feedback', ['create'], ['class' => 'btn btn-success']) ?>
            <?php echo GhostHtml::a('Create Multiple Service Feedbacks', ['create-multiple'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>

         
         <?php yii\widgets\Pjax::begin([        'id'=>'progress-feedback-grid-pjax','timeout' => 5000 ]) ?>   

        <div class="card-body p-0">
            <?php echo $this->render('_search', ['model' => $searchModel]); ?>

            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}{summary}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'id'=>'service-feedback-grid',
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'id',
                    [
                        'attribute' => 'location_id',
                        'value' => function($model) { return $model->location->name; },
                        // 'visible'=> Yii::$app->user->role != "provider",
                        'filter' => ArrayHelper::map(Location::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'),
                    ],
                    [
                        'attribute' => 'provider_id',
                        'value' => function($model) { return $model->provider->title; },
                        'visible'=> Yii::$app->user->role != "provider",
                        'filter' => ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'),
                    ],
                    'time_entry_date:timelabel',
                    'duration',
                    'scheduled_patients',
                    'new_patients',
                    'follow_up',
                    [
                        'attribute'=> 'no_show_new', 
                        'value' => function($model) { 
                            if ($model->new_patients > 0) {
                                return $model->no_show_new . " (" . round($model->no_show_new * 100 / $model->new_patients, 2) . "%)";
                            }
                            return $model->no_show_new . " (N/A)";
                        }
                    ],
                    [
                        'attribute'=> 'no_show', 
                        'value' => function($model) { 
                            if ($model->scheduled_patients > 0) {
                                return $model->no_show . " (" . round($model->no_show * 100 / $model->scheduled_patients, 2) . "%)";
                            }
                            return $model->no_show . " (N/A)";
                        }
                    ],
                    [
                        'attribute'=> 'canceled_patients', 
                        'value' => function($model) { 
                            if ($model->scheduled_patients > 0) {
                                return $model->canceled_patients . " (" . round($model->canceled_patients * 100 / $model->scheduled_patients, 2) . "%)";
                            }
                            return $model->canceled_patients . " (N/A)";
                        }
                    ],
                    [
                        'label' => 'Total Pts Seen',
                        'value' => function($model) { return $model->new_patients + $model->follow_up; },
                    ],
                    // 'unutilized_time',
                    ['label' => 'Untilized Units', 
                    'value'=> function($model) { return round($model->duration * ($model->location->client->clientEvaluation?$model->location->client->clientEvaluation->getMaxFollwUpExpected(): 0))-($model->new_patients + $model->follow_up);
                        // Max Expected Pts -Total Pts Seen
                    }, ],
                    [
                        'attribute' => 'status',
                        'filter' => [
                            1 => 'Active',
                            0 => 'Inactive',
                        ],
                        'format' => 'statuslabel', 
                    ],
                    [
                        'attribute' => 'updated_by',
                        'label' => 'Updated By',
                        'format' => 'userlabel',
                        'filter' => \yii\helpers\Html::activeDropDownList(
                            $searchModel, 
                            'updated_by', 
                            $searchModel->getUserList() ?: [], 
                            [
                                'prompt' => 'Select User',
                                'class' => 'form-control',
                            ]
                        ),
                    ],
                    [
                        'attribute' => 'created_by',
                        'label' => 'Created By',
                        'format' => 'userlabel',
                        'filter' => \yii\helpers\Html::activeDropDownList(
                            $searchModel, 
                            'created_by', 
                            $searchModel->getUserList() ?: [], 
                            [
                                'prompt' => 'Select User',
                                'class' => 'form-control',
                            ]
                        ),
                    ],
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
                    [
                        'class' => \common\widgets\ActionColumn::class,
                        'visibleButtons' => [
                            'update' => function ($model, $key, $index) {// Do not display update button for 45 days older records
                                return  Yii::$app->user->role == 'trackAdmin' or ((time()-strtotime($model->time_entry_date))/ (60 * 60 * 24) <= 45) 
                                 && !in_array(Yii::$app->user->role, ["finance-manager", "client"]); 
                            },
                            'delete' => function ($model, $key, $index) {
                                return Yii::$app->user->role !== "finance-manager"; 
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
        <div class="card-footer">
            <?php //echo getDataProviderSummary($dataProvider) ?>
        </div>
        <?php yii\widgets\Pjax::end() ?>
    </div>
</div>