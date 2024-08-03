<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Invoice $model
 */

$this->title = 'Update Invoice: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="invoice-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
