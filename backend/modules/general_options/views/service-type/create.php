<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\ServiceType $model
 */

$this->title = 'Create Service Type';
$this->params['breadcrumbs'][] = ['label' => 'Service Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-type-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
