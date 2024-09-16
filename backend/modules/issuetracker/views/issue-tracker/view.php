<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\IssueTracker $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Issue Trackers'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="issue-tracker-view">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php echo Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                    'method' => 'post',
                ],
            ]) ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'logged_by',
                    'subject',
                    'details:ntext',
                    'type',
                    [
                        'attribute' => 'status',
                        'value' => function($model) {
                            return Yii::$app->formatter->asIssueStatuslabel($model->status);
                        },
                        'format' => 'raw', // Ensure that the formatter output is not escaped
                    ],
                    'priority',
                    'related_to',
                    'date_created',
                    'date_requested_by',
                    'assigned_to',
                    'resolution:ntext',
                    'testing_steps:ntext',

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
                
                ],
            ]) ?>
        </div>
    </div>
</div>
