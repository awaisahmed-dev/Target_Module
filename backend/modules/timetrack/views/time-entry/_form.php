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
                <?php
                // Prepare the contract dropdown options with data attributes
                $contractOptions = [];
                foreach ($contracts as $contract) {
                    $locations = $contract->client->locations; // Assuming client has related locations
                    $locationData = [];
                    foreach ($locations as $location) {
                        $locationData[] = ['id' => $location->id, 'name' => $location->name];
                    }
                    $contractOptions[$contract->id] = [
                        'value' => $contract->id,
                        'data-locations' => htmlspecialchars(json_encode($locationData)),
                    ];
                }
                ?>

                <?php echo $form->field($model, 'contract_id')
                ->dropDownList(\yii\helpers\ArrayHelper::map(
                    $contracts , 'id',  'title'  ),['prompt' => 'Select Contract','id' => 'contract-id-dropdown',
                        'options' => $contractOptions]) ?>
                <?php if($model->scenario == 'non-scheduled')
                   echo $form->field($model, 'location_id')->dropDownList(
                    [],
                    [
                        'prompt' => 'Select Location',
                        'id' => 'location-id-dropdown',
                    ]
                ); ?>
                     <?php if($model->isNewRecord and $model->schedule_id): ?>
                        <b>Clinic Group: </b> <?php echo $model->schedule->client->title?>, <b>Site/Location: </b> <?php echo $model->schedule->location->name?>, <b>Provider: </b><?php echo $model->provider->title;?> 
                        <!-- ,<b>Provider Fee:</b> $<?php //echo $model->provider_fee;?>USD        -->
                    <?php else: ?>
                        <!-- <b>Clinic Group: </b> <?php echo $contracts[0]->client->title?>, <b>Site/Location: </b> <?php echo $model->location->name?>, <b>Provider: </b><?php echo $model->provider->title;?>  -->
                    <?php endif ?>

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
                <label>Hrs. Worked: </label>   <?php $entryDuration = explode('.', $model->duration);  ?>
                <div>
                    <button class="btn btn-primary btn-md decrease duration-calculator">-</button>
                    <input type="number" id="time-entry-hours" name="time-entry-hours" step="1" max="8" min="0" value="<?php echo $entryDuration[0] ? $entryDuration[0] : '0'?>">:
                    <input type="number" id="time-entry-minutes" name="time-entry-minutes" step="15" max="60" min="00" value="<?php echo $entryDuration[1] ? ($entryDuration[1]/10)*60 : '0';?>">
                    <button class="btn btn-primary btn-md increase duration-calculator">+</button>
                </div>    
                <?php echo $form->field($model, 'schedule_id')->hiddenInput(['maxlength' => true])->label(false);//->hint('Leave blank for non-scheduled/or you do not have a schedule') ?>
                <?php echo $form->field($model, 'duration')->hiddenInput(['maxlength' => true])->label(false) ?>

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
                  
                  <!-- document.getElementById("myminutes").stepUp(2); -->
                  <!-- document.getElementById("myminutes").stepDown(2); -->


                
                <?php echo $form->field($model, 'reason_for_change')->dropDownList($model->reasons, ['prompt' => 'Select Reason']) ?>
                
                <?php echo $form->field($model, 'provider_id')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'client_id')->hiddenInput()->label(false) ?>
                <?php if(Yii::$app->user->role != 'provider') echo $form->field($model, 'title')->textInput(['maxlength' => true])->hint('Leave blank to set this as contract title') ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'remarks')->textarea(['rows' => 3]) ?>
                <?php echo $form->field($model, 'feedback')->textarea(['rows' => 3]) ?>
                <?php echo $form->field($model, 'in_person')->checkbox() ?>
                <?php if(Yii::$app->user->role != 'provider')
                    echo $form->field($model, 'is_approved')->checkbox() ?>
                
                <?php echo $form->field($model, 'provider_fee')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'client_charge')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'count')->textInput() ?>
                <?php echo $form->field($model, 'initial_count')->textInput() ?>
                <?php //echo $form->field($model, 'is_locked')->textInput() ?>
                <?php asort(Yii::$app->params['time-entry-types']);echo $form->field($model, 'type')->dropdownList(Yii::$app->params['time-entry-types'],['prompt' => 'Select Type'])->hint('Leave blank for scheduled time entry') ?>
                <?php echo (Yii::$app->user->role == 'provider') ? 
                      $form->field($model, 'status')->dropdownList(['1' => 'Submitted'])
                     :  $form->field($model, 'status')->dropdownList(['1' => 'Submitted', '5' => 'Approved', '0' => 'Inactive']);
                     ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
