<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DuePayments $model
 */

$this->title = 'Update Due Payments: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Due Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="due-payments-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
