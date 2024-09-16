<?php

use yii\helpers\Html;
use yii\grid\GridView;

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
                    'type',
                    'priority',
                    'related_to',

                    // Format date_created column
                    [
                        'attribute' => 'date_created',
                        'value' => function($model) {
                            return Yii::$app->formatter->asDate($model->date_created, 'php:m.d.Y');
                        },
                    ],

                    // Format date_requested_by column
                    [
                        'attribute' => 'date_requested_by',
                        'value' => function($model) {
                            return Yii::$app->formatter->asDate($model->date_requested_by, 'php:m.d.Y');
                        },
                    ],

                    // Format status column
                    [
                        'attribute' => 'status',
                        'value' => function($model) {
                            return Yii::$app->formatter->asIssueStatuslabel($model->status);
                        },
                        'format' => 'raw',
                    ],

                    

                    'assigned_to',
                    'resolution:ntext',
                    'testing_steps:ntext',

                    [
                        'attribute' => 'created_by',
                        'value' => function($model) {
                            return $model->createdBy ? $model->createdBy->username : '(not set)';
                        },
                    ],

                    [
                        'attribute' => 'created_at',
                        'value' => function($model) {
                            return Yii::$app->formatter->asDate($model->created_at, 'php:m.d.Y');
                        },
                    ],
                    // [
                    //     'attribute' => 'updated_by',
                    //     'value' => function($model) {
                    //         return $model->updatedBy ? $model->updatedBy->username : '(not set)';
                    //     },
                    // ],
                    // [
                    //     'attribute' => 'updated_at',
                    //     'value' => function($model) {
                    //         return Yii::$app->formatter->asDate($model->updated_at, 'php:m.d.Y');
                    //     },
                    // ],
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>
