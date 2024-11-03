<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 */

$this->title = 'Update Provider: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Providers', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="provider-update">

    <?php echo $this->render('_form', [
        'model' => $model, 'profileModel' => $profileModel,
        'providers' => $providers,
    ]) ?>

</div>
