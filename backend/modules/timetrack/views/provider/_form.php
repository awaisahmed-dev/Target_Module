<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use yii\widgets\Pjax;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="provider-form">
    <?php $form = ActiveForm::begin(); ?>
    <div class="card">
        <di class="card-body">
            <?php echo $form->errorSummary($model); ?>
            <?php echo $form->field($profileModel, 'firstname')->textInput() ?>
            <?php echo $form->field($profileModel, 'lastname')->textInput() ?>
            <?php echo $form->field($profileModel, 'surname')->textInput()->label('Title') ?>
            <?php if (!$model->isNewRecord)
                echo $form->field($model, 'title')->textInput() ?>
            <?php if ($model->isNewRecord): ?>
                <?php echo $form->field($userModel, 'username')->textInput()->label('Username/Login') ?>
                <?php echo $form->field($userModel, 'email')->textInput() ?>
            <?php endif; ?>
            <?php echo $form->field($profileModel, 'cell_number')->textInput() ?>
            <?php echo $form->field($profileModel, 'address')->textarea(['rows' => 3]) ?>


            <?php echo $form->field($model, 'state_id')->dropDownList(
                $model->getStates(),
                [
                    'prompt' => 'Select State',
                    'id' => 'state-dropdown'
                ]
            ); ?>



            <?php //echo $form->field($model, 'organization_id')->textInput() ?>
            

            <?php echo $form->field($model, 'user_id')->hiddenInput()->label(false); //for update display title to update ?>
            <?php //if(!$model->isNewRecord)  echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
            <?php echo $form->field($model, 'supervisor_id')->dropDownList(
                \yii\helpers\ArrayHelper::map($providers, 'id', 'title'),
                [
                    'prompt' => 'Supervised By',
                    'id' => 'provider-dropdown'
                ]
            ); ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bars"></i>
                        <strong>Provider Fee</strong>
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'per_hour_fee')->textInput() ?>
                        </div>
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'per_occurence_initial_fee')->textInput() ?>
                        </div>
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'per_occurence_follow_up_fee')->textInput() ?>
                        </div>
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'per_day_fee')->textInput() ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'in_person')->textInput() ?>
                        </div>
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'np_supervision_fee')->textInput() ?>
                        </div>
                        <div class="col-md-3">
                            <?php echo $form->field($model, 'student_supervision_wk')->textInput() ?>
                        </div>

                    </div>
                </div>
            </div>
            <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>


            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>