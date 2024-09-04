<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Service $model
 */

$this->title = 'Create Service';
$this->params['breadcrumbs'][] = ['label' => 'Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'categories' => $categories,
        'serviceTypes' => $serviceTypes
    ]) ?>

</div>
