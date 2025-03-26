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
           
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    //'organization_id',
                    'provider.title',
                    'title',
                    'details:ntext',
                    'date:date',
                    'total_amount:currency',
                    'payment_status:paymentstatuslabel',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:datetime',
                    'updated_at:datetime',
                    // 'contract_id',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
