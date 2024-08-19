<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="service-feedback-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'organization_id')->textInput() ?>
                <?php echo $form->field($model, 'provider_id')->textInput() ?>
                <?php echo $form->field($model, 'time_entry_id')->textInput() ?>
                <?php echo $form->field($model, 'time_entry_date')->textInput() ?>
                <?php echo $form->field($model, 'scheduled_patients')->textInput() ?>
                <?php echo $form->field($model, 'new_patients')->textInput() ?>
                <?php echo $form->field($model, 'follow_up')->textInput() ?>
                <?php echo $form->field($model, 'no_show')->textInput() ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'is_private')->textInput() ?>
                <?php echo $form->field($model, 'status')->textInput() ?>
                <?php echo $form->field($model, 'created_by')->textInput() ?>
                <?php echo $form->field($model, 'updated_by')->textInput() ?>
                <?php echo $form->field($model, 'created_at')->textInput() ?>
                <?php echo $form->field($model, 'updated_at')->textInput() ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
