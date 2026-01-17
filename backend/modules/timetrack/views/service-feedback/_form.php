<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;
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

                <?php 
                // Prepare the contract dropdown options with data attributes
                $providerOptions = [];
                foreach ($providers as $provider) { 
                    $plocations = $provider->getLocations(); // Assuming client has related locations
                     
                    $locationData = [];
                    foreach ($plocations as $location) {
                        $locationData[] = $location->id;
                    }
                    $providerOptions[$provider->id] = [
                        'value' => $provider->id,
                        'data-locations' => (json_encode($locationData)),
                    ];
                }
                // print_r($locationData); die;
                ?>                
                <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $providers,                'id',                'title'            ), ['options' => $providerOptions, 'prompt' => 'Select Provider']) ?>
                <?php echo $form->field($model, 'location_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $locations,                'id',                'name'            ), ['prompt' => 'Select Location']) ?>
                <?php //echo $form->field($model, 'time_entry_id')->textInput() ?>
                <?php echo $form->field($model, 'time_entry_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'dateFormat'=> 'dd/mm/yy',
                            'timeFormat'=> 'hh:mm:ss',
                            'showMeridian' => true,
                            'autoclose' => true,
                            'stepHour'=> 2,
                            'stepMinute'=> 10,

                            // 'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                <?php echo $form->field($model, 'duration')->textInput() ?>
                <?php echo $form->field($model, 'scheduled_patients')->textInput() ?>
                <?php echo $form->field($model, 'new_patients')->textInput() ?>
                <?php echo $form->field($model, 'follow_up')->textInput() ?>
                <?php echo $form->field($model, 'no_show_new')->textInput() ?>
                <?php echo $form->field($model, 'no_show')->textInput() ?>
                <?php echo $form->field($model, 'canceled_patients')->textInput() ?>
                <?php //echo $form->field($model, 'unutilized_time')->textInput() ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                
                <?php echo $form->field($model, 'is_private')->dropdownList(['1' => 'Yes', '0' => 'No']) ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
