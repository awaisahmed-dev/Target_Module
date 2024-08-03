<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;



/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="time-entry-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'contract_id')
                ->dropDownList(\yii\helpers\ArrayHelper::map(
                    $contracts , 'id',  'title'  ),
                     ['prompt' => 'Select Contract']) ?>
                Clinic / Client : <?php echo $contracts[0]->client->title?>, Provider Fee : $<?php echo $model->provider_fee;?>USD          
                <?php echo $form->field($model, 'start_time')->widget(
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
                <?php echo $form->field($model, 'end_time')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'dateFormat'=> 'dd/mm/yy',
                            'timeFormat'=> 'hh:mm:ss',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            // 'minView'=> 2,
                            'stepMinute'=> 15,
                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                
                <?php echo $form->field($model, 'provider_id')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'client_id')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                
                <?php echo $form->field($model, 'provider_fee')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'client_charge')->hiddenInput()->label(false) ?>
                <?php //echo $form->field($model, 'count')->textInput() ?>
                <?php //echo $form->field($model, 'is_locked')->textInput() ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
