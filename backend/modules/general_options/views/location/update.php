<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Location $model
 */

$this->title = 'Update Location: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Locations', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="location-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'clients' => $clients,
    ]) ?>

</div>
