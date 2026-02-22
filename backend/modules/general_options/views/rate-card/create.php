<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\RateCard $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Rate Card',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Rate Cards'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rate-card-create">

    <?php echo $this->render('_form', [
        'model' => $model, 'object'=> $object,
        'services' => $services,
        'clients' => $clients,
        'providers' => $providers,
    ]) ?>

</div>
