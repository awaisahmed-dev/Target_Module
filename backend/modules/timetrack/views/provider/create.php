<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 */

$this->title = 'Create Provider';
$this->params['breadcrumbs'][] = ['label' => 'Providers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="provider-create">

    <?php echo $this->render('_form', [
        'model' => $model, 'userModel' => $userModel, 'profileModel' => $profileModel,
        'providers' => $providers,
    ]) ?>

</div>
