<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Service Feedbacks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-feedback-view">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php echo Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this item?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"],
                    // 'time_entry_id:datetime',
                    'time_entry_date:date',
                    'scheduled_patients',
                    'new_patients',
                    'follow_up',
                    'no_show',
                    'canceled_patients',
                    'unutilized_time',
                    'details:ntext',
                    'is_private',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:date',
                    'updated_at:date',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
