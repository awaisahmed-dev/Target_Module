<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Credentials $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="credentials-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php //echo $form->field($model, 'organization_id')->textInput() ?>
                <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $providers,                'id',                'title'            ), ['prompt' => 'Select Provider']) ?>

<?php echo $form->field($model, 'state')->dropDownList(
            $model->getStates(), 
            [
                'prompt' => 'Select State', 
                'id' => 'state-dropdown'
            ]
        ); ?>
                <?php echo $form->field($model, 'medical_license')->textInput(['maxlength' => true]) ?>
                <div class="row" >
                    <div class="col-md-6">
                <?php echo $form->field($model, 'medical_license_expiration_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                    </div>
                    <div class="col-md-6">
                <?php echo $form->field($model, 'medical_license_issuance_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                <?php echo $form->field($model, 'dea_number')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                <?php echo $form->field($model, 'dea_expiration_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                <?php echo $form->field($model, 'malpractice_insurance')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                <?php echo $form->field($model, 'malpractice_expiration_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                    </div>
                </div>
                
                <div class="row" >
                    <div class="col-md-6">
                <?php echo $form->field($model, 'pave_username')->textInput(['maxlength' => true])->label('Medicaid Username') ?>
                    </div>
                    <div class="col-md-6">
                <?php echo $form->field($model, 'pave_password')->textInput(['maxlength' => true])->label('Medicaid Password') ?>
                    </div>
                </div>
                <div class="row" >
                    <div class="col-md-6">
                    <?php echo $form->field($model, 'credentialing')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                    <?php echo $form->field($model, 'status')->textInput()->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                    </div>
                </div>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
