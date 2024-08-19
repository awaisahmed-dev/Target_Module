<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeOff $model
 */

$this->title = 'Create Time Off';
$this->params['breadcrumbs'][] = ['label' => 'Time Offs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="time-off-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'providers' => $providers,
    ]) ?>

</div>
