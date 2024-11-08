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
        <div class="card-body ">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'logged_by:userlabel',
                    'subject',
                    'details:html',
                    'related_to',
                    'type:issuetypelabel',
                    'priority:prioritylabel',
                    'status:issuestatuslabel',
                    'date_created:date',
                    'date_requested_by:date',
                    'assigned_to',
                    'resolution:ntext',
                    'testing_steps:ntext',
                    'created_by:userlabel',
                    'created_at:date',
                    'updated_by:userlabel',
                    'updated_at:date',
                    //Yii::$app->user->can('admin') ? 'assigned_to' : null,
                ],
            ]) ?>
        </div>
    </div>
</div>
