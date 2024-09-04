<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Service $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="service-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php //echo $form->field($model, 'organization_id')->textInput() ?>
                <?php echo $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'category_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $categories,                'id',                'name'            ), ['prompt' => 'Select Category']) ?>
                <?php echo $form->field($model, 'type_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $serviceTypes,                'id',                'name'            ), ['prompt' => 'Select Service Type']) ?>
                
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php //echo $form->field($model, 'basic_fee')->textInput() ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
