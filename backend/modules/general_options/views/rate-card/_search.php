<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\RateCard $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="rate-card-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'title') ?>
    <?php echo $form->field($model, 'service_id') ?>
    <?php echo $form->field($model, 'contract_type') ?>
    <?php echo $form->field($model, 'client_id') ?>
    <?php // echo $form->field($model, 'provider_id') ?>
    <?php // echo $form->field($model, 'amount') ?>
    <?php // echo $form->field($model, 'start_date') ?>
    <?php // echo $form->field($model, 'end_date') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton(Yii::t('backend', 'Reset'), ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
