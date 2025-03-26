<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DuePayments $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="due-payments-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php //echo $form->field($model, 'organization_id')->textInput() ?>
                <?php //echo $form->field($model, 'provider_id')->textInput() ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'date')->textInput() ?>
                <?php //echo $form->field($model, 'total_amount')->textInput() ?>
                
                <?php echo $form->field($model, 'payment_status')->dropdownList(['1' => 'Due Payment', '5' => 'Paid', '0' => 'Inactive']) ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
                <?php //echo $form->field($model, 'contract_id')->textInput() ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
