<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeOff $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Time Offs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="time-off-view">
    <div class="card">
        <div class="card-header">
        <?php if (Yii::$app->user->role != "client"): ?>
            <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    'provider.title',
                    'details:ntext',
                    'start_time:datetime',
                    'end_time:datetime',
                    // 'start_date:date',
                    // 'end_date:Date',
                    // 'shift',
                    'approved_by:userlabel',
                    'approved_at:datetime',
                    'start_time:date',
                    'end_time:date',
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
