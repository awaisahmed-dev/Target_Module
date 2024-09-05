<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Credentials $model
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Credentials',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Credentials'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="credentials-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'providers' => $providers
    ]) ?>

</div>
