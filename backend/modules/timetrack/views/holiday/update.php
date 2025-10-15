<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Holiday $model
 * @var array $states
 * @var array $providers  
 * @var array $clients
 * @var array $existingExceptions
 */

$this->title = 'Update Holiday: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Holidays', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="holiday-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'states' => $states,
        'providers' => $providers,
        'clients' => $clients,
        'existingExceptions' => $existingExceptions,
    ]) ?>

</div>