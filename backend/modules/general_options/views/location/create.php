<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Location $model
 */

$this->title = 'Create Site/Location';
$this->params['breadcrumbs'][] = ['label' => 'Locations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'clients' => $clients,
    ]) ?>

</div>
