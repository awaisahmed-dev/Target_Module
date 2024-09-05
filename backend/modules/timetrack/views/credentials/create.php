<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Credentials $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Credentials',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Credentials'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="credentials-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'providers' => $providers
    ]) ?>

</div>
