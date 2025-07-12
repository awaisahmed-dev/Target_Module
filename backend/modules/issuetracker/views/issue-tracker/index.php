<?php

use yii\helpers\Html;
use yii\grid\GridView;
use kartik\date\DatePicker;
use common\widgets\DateRangePicker;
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
            <a  class="btn btn-primary float-right"  data-toggle="collapse" href="#collapseIssueSearch" role="button" aria-expanded="false" aria-controls="collapseIssueSearch">Search</a> 
            
                <a class="btn btn-primary float-right mr-2 ml-2" data-toggle="collapse" href="#collapseIssueHelp" role="button" aria-expanded="false" aria-controls="collapseIssueHelp">
                     Tickets SOP
                </a>
                
                
                <div class="collapse" id="collapseIssueHelp">
                <div class="card card-body">
                 <?php if(Yii::$app->user->organization->id == 15):?>
                    <div class="display-4">Tickets SOP </div>
                        <ul class="display-4">
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(1) ;?>: Client or Admin will create tickets in <?php echo Yii::$app->formatter->asissuestatuslabel(1) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(2) ;?>: Client /Admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(2) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(3) ;?>: Client /admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(3) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(4) ;?>: Developer /admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(4) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(105) ;?>: If Ticket/work is sync on repo and good to test, Developer /QA/admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(105) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(106) ;?>:  Client/QA/admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(106) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(5) ;?>: IF Ticket/work is updated on DEV SERVER and good to test by Client QA/admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(5) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(6) ;?>: Only Client will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(6) ;?></li>
                            <li><?php echo Yii::$app->formatter->asissuestatuslabel(7) ;?>: Client/admin will set tickets to <?php echo Yii::$app->formatter->asissuestatuslabel(7) ;?></li>
                        </ul>
                    <?php endif; ?>    
                </div>
                </div>
        </div>
        <?php yii\widgets\Pjax::begin([
                            'id'=>'issue-tracker-grid-pjax',
                    ]) ?>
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
                    ['class' => \common\widgets\ActionColumn::class],

                    'id',
                    // 'logged_by',
                    'subject',
                    
                    'related_to',
                    [
                        'attribute' => 'type',
                        // 'value'=>function($model){ return $model->type;},
                        'label' => 'Type',
                        'format' => 'issuetypelabel',
                        'filter' => [
                            0 => 'Issue',
                            1 => 'Question',
                            2 => 'Enhancement',

                        ],
                        'visible' =>( Yii::$app->request->get('IssueTrackerSearch')['display_details'] == 1),
                        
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
                   [ 'attribute' => 'assigned_to',
                        'visible' => Yii::$app->user->role != 'provider' && !Yii::$app->user->role != 'client',
                   ],
                    // 'resolution:ntext',
                    // 'testing_steps:ntext',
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
                    // 'details:limittext',
                    ['attribute' => 'details',
                     'format' => 'limittext',
                     'visible' =>( Yii::$app->request->get('IssueTrackerSearch')['display_details'] == 1),

                    ]

                    
                    
                   
                ],
            ]); ?>

        
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
        <?php yii\widgets\Pjax::end() ?>
    </div>
</div>
