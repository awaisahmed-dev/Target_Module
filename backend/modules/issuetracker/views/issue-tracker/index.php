<?php

use yii\helpers\Html;
use yii\grid\GridView;
use kartik\date\DatePicker;
use backend\modules\issuetracker\models\IssueTracker;

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\search\IssueTrackerSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = Yii::t('backend', 'Issue Trackers');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="issue-tracker-index">
    <div class="card">
        <div class="card-header">
            <?php 
            echo Html::a(Yii::t('backend', 'Create {modelClass}', [
                'modelClass' => 'Issue Tracker',
            ]), ['create', 'related_to' => $relatedToValue], ['class' => 'btn btn-success']); 
            ?>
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
                    'logged_by',
                    'subject',
                    'details:ntext',
                    'related_to',
                    [
                        'attribute' => 'type',
                        'value'=>function($model){ return $model->type;},
                        'label' => 'Type',
                        'filter' => [
                            'Issue' => 'Issue',
                            'Question' => 'Question',
                            'Enhancement' => 'Enhancement',

                        ],
                        
                    ],
                    [
                        'attribute' => 'priority',
                        'value' => function ($model) {
                            return Yii::$app->formatter->asPrioritylabel($model->priority);
                        },
                        'label' => 'Priority',
                        'filter' => IssueTracker::getPriorityOptions(),
                    
                    'format'=>'raw',
                ],
                    [
                        'attribute' => 'status',
                        'value' => function ($model) {
                            return Yii::$app->formatter->asIssueStatuslabel($model->status);
                        },
                        'label' => 'Status',
                        'filter' => IssueTracker::getStatusOptions(),
                    
                    'format'=>'raw',
                ],
                
                    'related_to',
                    'date_created:date',
                    'date_requested_by:date',
                    'assigned_to',
                    'resolution:ntext',
                    'testing_steps:ntext',
                    'created_by:userlabel',
                    //'updated_by:userlabel',
                    [
                        'attribute' => 'created_at',
                        'format' => 'datetime',
                        'filter' => DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'created_at',
                            'type' => DatePicker::TYPE_COMPONENT_APPEND,
                            'pluginOptions' => [
                                'format' => 'dd-mm-yyyy',
                                'showMeridian' => true,
                                'todayBtn' => true,
                                'endDate' => '0d',
                            ]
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
