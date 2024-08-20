<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Schedule $model
 */

$this->title = 'Create Schedule';
$this->params['breadcrumbs'][] = ['label' => 'Schedules', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="schedule-create">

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
