<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DuePayments $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Due Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="due-payments-view">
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
                    'organization_id',
                    'provider_id',
                    'title',
                    'details:ntext',
                    'date',
                    'total_amount',
                    'payment_status',
                    'status',
                    'created_by',
                    'updated_by',
                    'created_at',
                    'updated_at',
                    'contract_id',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
