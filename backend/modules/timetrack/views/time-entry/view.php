<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Time Entries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="time-entry-view">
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
            <?php echo Yii::$app->timeZone; ?>
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    ["attribute" => "client.title", "label" => "Clinic Group/Clients"],
                    ["attribute" => "provider.title", "label" => "Provider"],
                    'title',
                    'details:ntext',
                    'contract_id',
                    'provider_fee:currency',
                    'client_charge:currency',
                    'hours',
                    'start_time:timelabel',
                    'end_time:timelabel',
                    // 'start_time:datetime',
                    // 'end_time:datetime',
                    'count',
                    'is_locked:statuslabel',
                    'in_person:statuslabel',
                    'type',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:datetime',
                    'updated_at:date',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
