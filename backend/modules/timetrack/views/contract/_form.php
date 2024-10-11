<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Contract $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="contract-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'service_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $services,                'id',                'name'            ), ['prompt' => 'Select Service']) ?>

                <?php echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $clients,                'id',                'title'            ), ['prompt' => 'Select Clinic Group', 'id' => 'client-dropdown']) ?>
                
                <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $providers,                'id',                'title'            ), ['prompt' => 'Select Provider','id' => 'provider-dropdown']) ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true,'id' => 'title-input']) ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'type')->inline(true)->radioList($types) ?>
                <?php echo $form->field($model, 'provider_fee')->textInput() ?>

                <?php echo $form->field($model, 'per_occurence_initial_fee')->textInput() ?>
                
                <div class="row">
                    <div class="col-md-6">
                <?php echo $form->field($model, 'additional_fee_label')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                <?php echo $form->field($model, 'additional_fee')->textInput() ?>
                    </div>
                </div>
                <?php echo $form->field($model, 'client_charges')->textInput() ?>
                <?php echo $form->field($model, 'currency')->inline(true)->radioList($currencies) ?>
                <?php echo $form->field($model, 'start_date')->widget(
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
                <?php echo $form->field($model, 'end_date')->widget(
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

                <?php echo $form->field($model, 'threshold')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
<?php
$script = <<< JS
function updateTitle() {
    var clientSelect = document.getElementById('client-dropdown');
    var providerSelect = document.getElementById('provider-dropdown');
    var titleInput = document.getElementById('title-input');

    if (clientSelect.selectedIndex > 0 && providerSelect.selectedIndex > 0) {
        var clientName = clientSelect.options[clientSelect.selectedIndex].text;
        var providerName = providerSelect.options[providerSelect.selectedIndex].text;
        
        // Extract abbreviated client name (assuming it's the first word)
        var abbreviatedClientName = clientName.split(' ').map(word => word.charAt(0).toUpperCase()).join('');
        
        titleInput.value = "For " + providerName + " with " + abbreviatedClientName;
    }
}

document.getElementById('client-dropdown').addEventListener('change', updateTitle);
document.getElementById('provider-dropdown').addEventListener('change', updateTitle);

// Add a help text below the title input
var titleHelpText = document.createElement('small');
titleHelpText.className = 'form-text text-muted';
titleHelpText.textContent = 'For Provider Full Name, Provider Title - With Abbreviated Clinic/Client Name';
document.getElementById('title-input').parentNode.appendChild(titleHelpText);
JS;

$this->registerJs($script);
?>