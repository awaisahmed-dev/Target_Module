<?php

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Schedule $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Schedules', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="schedule-view">
    <div class="card">
        <div class="card-header">

        <?php if (Yii::$app->user->role != "client"): ?>
    <?php echo GhostHtml::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    <?php echo GhostHtml::a('Go to Start', ['index', 'calendar'=>1, 'ScheduleSearch[provider_id]' => $model->provider_id], ['class' => 'btn btn-primary']) ?>
    <?php endif; ?>



            
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client"],
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"],
                    ['attribute' => 'contract_id', 'value' => function($model) { return $model->contract->title; }],
                    
                    'title',
                    'details:ntext',
                    'day_of_week:weekdaylabel',
                    ['attribute' =>'date', 'format' => 'date', 'visible' => $model->date != ''],
                    'start_time',
                    'end_time',
                    'follow_contract_dates:statuslabel',
                    'start_date:date',
                    'end_date:date',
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
