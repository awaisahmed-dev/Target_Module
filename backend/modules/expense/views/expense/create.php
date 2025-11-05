<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\Expense $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Expense',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Expenses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expense-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'clients' => $clients,
        'contracts' => $contracts ?? [],
    ]) ?>

</div>
