<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use webvimark\modules\UserManagement\components\GhostHtml;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 */

$this->title = $model->provider->title . ' - ' .'Time Entry for date '. Yii::$app->formatter->asDate($model->start_time);
$this->params['breadcrumbs'][] = ['label' => 'Time Entries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="time-entry-view">
    <div class="card">
        <div class="card-header">
        <?php if (Yii::$app->user->role != "client"): ?>
            <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
            <?php echo GhostHtml::a('Go to Start', ['index', 'rs' => 1, 'TimeEntrySearch[provider_id]' => $model->provider_id], ['class' => 'btn btn-primary']) ?>
        </div>
        <div class="card-body">
            <?php //echo Yii::$app->timeZone; ?>
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    ["attribute" => "client.title", "label" => "Clinic Group/Clients"],
                    ["attribute" => "provider.title", "label" => "Provider"],
                    // 'title',
                    'location.name',
                    'contract.title',
                    ['attribute' => 'provider_fee', 'format'=> 'currency', 'visible'=> Yii::$app->user->role!="client" && Yii::$app->user->can('viewDollarAmount')],
                    ['attribute' => 'client_charge', 'format'=> 'currency', 'visible'=> Yii::$app->user->role!="provider" && Yii::$app->user->can('viewDollarAmount')],
                    'hours',
                    'start_time:timelabel',
                    'end_time:timelabel',
                    // 'start_time:datetime',
                    // 'end_time:datetime',
                    'count',
                    ['attribute' => 'reason_for_change', 'value' => function($model) { return $model->reasons[$model->reason_for_change]; }],
                    'total_fee:currency',
                    'details:ntext',
                    'feedback:ntext',
                    'remarks:ntext',
                    ['attribute'=> 'is_locked', 'format' => 'locklabel'],
                    [
                        'attribute' => 'in_person',
                        'label' => 'In Person',
                        'value' => function($model) { return $model->in_person ? 'Yes' : 'No'; },
                    ],
                    ['attribute' =>'type', 'value' => function($model) { return Yii::$app->params['time-entry-types'][$model->type]; }],
                    'status:testatuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:datetime',
                    'updated_at:datetime',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
