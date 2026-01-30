<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\RateCard $model
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Rate Card',
]) . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Rate Cards'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="rate-card-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'services' => $services,
        'clients' => $clients,
        'providers' => $providers,
    ]) ?>

</div>
