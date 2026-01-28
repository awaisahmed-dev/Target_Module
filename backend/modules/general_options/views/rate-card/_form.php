<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\RateCard $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="rate-card-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'service_id')->textInput() ?>
                <?php echo $form->field($model, 'contract_type')->textInput() ?>
                <?php echo $form->field($model, 'client_id')->textInput() ?>
                <?php echo $form->field($model, 'provider_id')->textInput() ?>
                <?php echo $form->field($model, 'amount')->textInput() ?>
                <?php echo $form->field($model, 'start_date')->textInput() ?>
                <?php echo $form->field($model, 'end_date')->textInput() ?>
                <?php echo $form->field($model, 'status')->textInput() ?>
                <?php echo $form->field($model, 'created_by')->textInput() ?>
                <?php echo $form->field($model, 'updated_by')->textInput() ?>
                <?php echo $form->field($model, 'created_at')->textInput() ?>
                <?php echo $form->field($model, 'updated_at')->textInput() ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
