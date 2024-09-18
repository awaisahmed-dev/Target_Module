<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\expense $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="expense-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'expense_report_by_user')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'subject')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'details_description')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'type')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'client')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'status')->textInput() ?>
                <?php echo $form->field($model, 'date')->textInput() ?>
                <?php echo $form->field($model, 'total_amount')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'upload_receipt')->textInput(['maxlength' => true]) ?>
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
