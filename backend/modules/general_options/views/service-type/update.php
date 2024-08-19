<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\ServiceType $model
 */

$this->title = 'Update Service Type: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Service Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="service-type-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
