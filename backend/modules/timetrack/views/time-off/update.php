<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeOff $model
 */

$this->title = 'Update Time Off: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Time Offs', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="time-off-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'providers' => $providers,
    ]) ?>

</div>
