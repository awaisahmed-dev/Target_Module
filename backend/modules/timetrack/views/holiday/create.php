<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Holiday $model
 * @var array $states
 * @var array $providers  
 * @var array $clients
 */

$this->title = 'Create Holiday';
$this->params['breadcrumbs'][] = ['label' => 'Holidays', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="holiday-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'states' => $states,
        'providers' => $providers,
        'clients' => $clients,
        'existingExceptions' => [],
    ]) ?>

</div>