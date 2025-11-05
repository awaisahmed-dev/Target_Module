<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\Expense $model
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Expense',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Expenses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="expense-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'clients' => $clients,
        'contracts' => $contracts ?? [],
    ]) ?>

</div>
