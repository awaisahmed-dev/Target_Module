<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DuePayments $model
 */

$this->title = 'Create Due Payments';
$this->params['breadcrumbs'][] = ['label' => 'Due Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="due-payments-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
