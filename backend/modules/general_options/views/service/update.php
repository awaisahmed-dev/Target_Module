<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Service $model
 */

$this->title = 'Update Service: ' . ' ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="service-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
        'serviceTypes' => $serviceTypes
    ]) ?>

</div>
