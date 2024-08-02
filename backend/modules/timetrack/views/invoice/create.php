<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Invoice $model
 */

$this->title = 'Create Invoice';
$this->params['breadcrumbs'][] = ['label' => 'Invoices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="invoice-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
