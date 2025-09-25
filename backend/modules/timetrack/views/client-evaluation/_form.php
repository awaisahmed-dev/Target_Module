<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ClientEvaluation $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="client-evaluation-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map($clients, 'id', 'title'), ['prompt' => 'Select Clinic Group','id' => 'client-dropdown']) ?>
                <?php echo $form->field($model, 'new_eval_time')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'follow_up_time')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'hours_standard')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'max_evals')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'max_folllow_up')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'type')->textInput(['maxlength' => true])->hint('Like Spl. or child.') ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
