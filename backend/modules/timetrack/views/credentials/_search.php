<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Credentials $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="credentials-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'organization_id') ?>
    <?php echo $form->field($model, 'provider_id') ?>
    <?php echo $form->field($model, 'medical_license') ?>
    <?php echo $form->field($model, 'medical_license_expiration_date') ?>
    <?php // echo $form->field($model, 'medical_license_issuance_date') ?>
    <?php // echo $form->field($model, 'dea_number') ?>
    <?php // echo $form->field($model, 'dea_expiration_date') ?>
    <?php // echo $form->field($model, 'malpractice_insurance') ?>
    <?php // echo $form->field($model, 'malpractice_expiration_date') ?>
    <?php // echo $form->field($model, 'credentialing') ?>
    <?php // echo $form->field($model, 'pave_username') ?>
    <?php // echo $form->field($model, 'pave_password') ?>

    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton(Yii::t('backend', 'Reset'), ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
