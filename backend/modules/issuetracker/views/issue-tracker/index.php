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
                    ['class' => \common\widgets\ActionColumn::class],

                    'id',
                    // 'logged_by',
                    'subject',
                    
                    'related_to',
                    [
                        'attribute' => 'type',
                        'value'=>function($model){ return $model->type;},
                        'label' => 'Type',
                        'format' => 'issuetypelabel',
                        'filter' => [
                            'Issue' => 'Issue',
                            'Question' => 'Question',
                            'Enhancement' => 'Enhancement',

                        ],
                        
                    ],
                    [
                        'attribute' => 'priority',
                        'format'=>'prioritylabel',
                        'label' => 'Priority',
                        'filter' => IssueTracker::getPriorityOptions(),
                    
                    
                    ],
                    [
                        'attribute' => 'status',
                        'format'=>'issuestatuslabel',
                        'label' => 'Status',
                        'filter' => IssueTracker::getStatusOptions(),
                    ],
                
                    
                    // 'date_created:date',
                    // 'date_requested_by:date',
                    'assigned_to',
                    // 'resolution:ntext',
                    // 'testing_steps:ntext',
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
                    'details:limittext',
                    
                    
                   
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>
