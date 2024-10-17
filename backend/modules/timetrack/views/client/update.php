<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Client $model
 */

$this->title = 'Update Clinic Group/Clients: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Clinic Group/Clients', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="client-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
