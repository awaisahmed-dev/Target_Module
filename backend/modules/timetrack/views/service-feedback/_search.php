<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="service-feedback-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'organization_id') ?>
    <?php echo $form->field($model, 'provider_id') ?>
    <?php echo $form->field($model, 'time_entry_id') ?>
    <?php echo $form->field($model, 'time_entry_date') ?>
    <?php // echo $form->field($model, 'scheduled_patients') ?>
    <?php // echo $form->field($model, 'new_patients') ?>
    <?php // echo $form->field($model, 'follow_up') ?>
    <?php // echo $form->field($model, 'no_show') ?>
    <?php // echo $form->field($model, 'details') ?>
    <?php // echo $form->field($model, 'is_private') ?>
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
