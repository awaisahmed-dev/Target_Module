<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Schedule $model
 */

$this->title = 'Update Schedule: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Schedules', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="schedule-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'services' => $services,
        'clients' => $clients,
        'providers' => $providers,
        'contracts' => $contracts, 
        'locations' => $locations, 
        'weekdays' => $weekdays, 
    ]) ?>

</div>
