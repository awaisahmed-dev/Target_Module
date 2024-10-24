<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeOff $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="time-off-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php //echo $form->field($model, 'organization_id')->textInput() ?>
                <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $providers,                'id',                'title'            ), ['prompt' => 'Select Provider']) ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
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
               
                
                <?php if(Yii::$app->user->role != "provide"): ?>
                    
                    <?php echo $form->field($model, 'isApproved')->checkbox()->label("Approved") ?>
                <?php endif;?>    
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
