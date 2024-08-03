<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Contract $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="contract-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'organization_id') ?>
    <?php echo $form->field($model, 'client_id') ?>
    <?php echo $form->field($model, 'provider_id') ?>
    <?php echo $form->field($model, 'title') ?>
    <?php // echo $form->field($model, 'details') ?>
    <?php // echo $form->field($model, 'type') ?>
    <?php // echo $form->field($model, 'provider_fee') ?>
    <?php // echo $form->field($model, 'additional_fee_label') ?>
    <?php // echo $form->field($model, 'additional_fee') ?>
    <?php // echo $form->field($model, 'client_charges') ?>
    <?php // echo $form->field($model, 'currency') ?>
    <?php // echo $form->field($model, 'start_date') ?>
    <?php // echo $form->field($model, 'end_date') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
