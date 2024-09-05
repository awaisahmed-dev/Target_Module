<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Client $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="client-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'organization_id') ?>
    <?php echo $form->field($model, 'title') ?>
    <?php echo $form->field($model, 'details') ?>
    <?php echo $form->field($model, 'per_hour_charge') ?>
    <?php // echo $form->field($model, 'monthly_charge') ?>
    <?php // echo $form->field($model, 'fix_charge') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>
    <?php // echo $form->field($model, 'user_id') ?>
    <?php // echo $form->field($model, 'phone') ?>
    <?php // echo $form->field($model, 'website') ?>
    <?php // echo $form->field($model, 'address') ?>
    <?php // echo $form->field($model, 'city') ?>
    <?php // echo $form->field($model, 'postal_code') ?>
    <?php // echo $form->field($model, 'state') ?>
    <?php // echo $form->field($model, 'county') ?>
    <?php // echo $form->field($model, 'type') ?>
    <?php // echo $form->field($model, 'dmh_level') ?>
    <?php // echo $form->field($model, 'clinic_license') ?>
    <?php // echo $form->field($model, 'dea_status') ?>
    <?php // echo $form->field($model, 'schedule_II_IV') ?>
    <?php // echo $form->field($model, 'emr') ?>
    <?php // echo $form->field($model, 'emr_staff_id') ?>
    <?php // echo $form->field($model, 'camera_ext') ?>
    <?php // echo $form->field($model, 'polycom_ip_address') ?>
    <?php // echo $form->field($model, 'ma_user_id') ?>
    <?php // echo $form->field($model, 'client_user_id') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
