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
        <?php if (Yii::$app->user->role == 'trackAdmin' or !in_array(Yii::$app->user->role, ["finance-manager","client"]) and ((time()-strtotime($model->time_entry_date))/ (60 * 60 * 24) <= 45)): ?>
            <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"],
                    ['attribute' => 'location_id', 'value' => function($model) { return $model->location->name; }],
                    // 'time_entry_id:datetime',
                    'time_entry_date:timelabel',
                    'duration',
                    'scheduled_patients',
                    'new_patients',
                    'follow_up',
                    'no_show',
                    'canceled_patients',
                    // 'unutilized_time',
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
