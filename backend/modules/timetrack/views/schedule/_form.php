<?php

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Schedule $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="schedule-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php //echo $form->field($model, 'organization_id')->textInput() ?>
<!-- Button to show contract -->
                <a class="btn btn-primary float-right mb-2 d-none" data-toggle="collapse" href="#collapseContract" role="button" aria-expanded="false" aria-controls="collapseContract">Contract Details</a>
                <div class="collapse" id="collapseContract">
                    <?php echo $form->field($model, 'service_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $services,                'id',                'name'            ), ['prompt' => 'Select Service']) ?>

                    <?php echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $clients,                'id',                'title'            ), ['prompt' => 'Select Clinic Group/Client']) ?>
                    
                    <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $providers,                'id',                'title'            ), ['prompt' => 'Select Provider']) ?>
                    <?php echo $form->field($model, 'contract_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $contracts,                'id',                'title'            ), ['prompt' => 'Select Contract']) ?>

                    <?php echo $form->field($model, 'title')->textInput(['maxlength' => true])?>
                </div>
                <p><strong>Service:</strong> <?= $model->service? $model->service->name : 'N/A' ?></p>
                <p><strong>Clinic Group/Clients:</strong> <?= $model->client? $model->client->title : 'N/A' ?></p>
                <p><strong>Provider:</strong> <?= $model->provider? $model->provider->title : 'N/A' ?></p>
                <p><strong>Contract:</strong> <?= $model->contract? $model->contract->title : 'N/A' ?></p>
                <p><strong>Title:</strong> <?= $model->title ?></p>
                
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo GhostHtml::a('Add New Location', '/general-options/location/create', ['target' => '_blank', 'class'=>'float-right']); ?>
                <?php echo $form->field($model, 'location_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $locations,                'id',                'name'            ), ['prompt' => 'Select Location']) ?>

                  
                     
                     <a class="btn btn-primary float-right mb-2" data-toggle="collapse" href="#collapseRepeate" role="button" aria-expanded="false" aria-controls="collapseRepeate">    Or Set Custom Schedule/Recurrence  </a> 
                     <div class="<?php if($model->date):?>collapsed collapse show<?php else:?>collapsed collapse<?php endif;?>" id="collapseRepeate">
                        <div class="card card-body">
                            <?php echo $form->field($model, 'date')->widget(
                                DateTimePicker::class,
                                [
                                    // 'type' => DateTimePicker::TYPE_INLINE,
                                    'pluginOptions' => [
                                        'format' => 'yyyy-mm-dd',
                                        // 'showMeridian' => true,
                                        'autoclose' => true,
                                        'minView'=> 2,
                                        'startDate'=> $model->contract->start_date,
                                        'endDate'=> $model->contract->end_date,

                                        'todayBtn' => true,
                                    ]
                                ]
                            )->hint(" Set for one time or non repeating schedule") ?>

                            <!-- Custom Recurrence dropdowns -->
                            <?php $repeat = \backend\modules\timetrack\models\Schedule::getRepeat();?>
                            <?php $interval = range(1, 12); // 1 to 12 array?>
                            <div class="card card-body">
                                <div class="row">
                                <div class="col-md-6">
                            <?php echo $form->field($model, 'recurrence_interval')->inline()->dropDownList($interval, ['prompt' => 'Select Interval', 'id' => 'interval'])->hint(" Set for custom repeating  schedule") ?> 
                                </div>
                                <div class="col-md-6">
                            <?php echo $form->field($model, 'schedule_type')->inline()->dropDownList($repeat, ['prompt' => 'Select Type', 'id' => 'repeat'])->hint(" Set for custom repeating schedule") ?> 
                                </div>
                                <div class="custom-control custom-checkbox repeat-string m-3">
                                    <?php if( $model->instructions):?><input id ="schdeule-instructions" type="checkbox" name="Schedule[instructions]" class="custom-control-input" value ="<?php echo $model->instructions?>"  checked/> <label class="custom-control-label" for="schdeule-instructions">Repeat every month  <?php echo $model->instructions?></label><?php endif;?>
                                </div>
                            </div>
                            </div>
                        <!-- Custom Recurrence dropdowns End-->
                    </div>
                 </div>
                 <div class="weekdays_selection">
                 <?php if($model->isNewRecord):
                        echo $form->field($model, 'day_of_week')->inline()->checkBoxList($weekdays, ['prompt' => 'Select Date']) ; // Display checkbox for multiple days selection
                     else: 
                        echo $form->field($model, 'day_of_week')->inline()->dropDownList($weekdays, ['prompt' => 'Select Date']); // Display dropdown for single week day
                endif ?> 
                 </div>
                <?php echo $form->field($model, 'start_time')->textInput()->hint("Enter Time in 24 hours like 12:12 or 18:00") ?>
                <?php echo $form->field($model, 'end_time')->textInput()->hint("Enter Time in 24 hours like 12:12 or 18:00") ?>
                <div class="row">
                    <div class="col-md-6">        
                <?php echo $form->field($model, 'follow_contract_dates')->checkbox()->hint("Set this to follow contract dates instead of setting schedule start/end dates") ?>
                    </div>
                    <div class="col-md-6">
                <a class="btn btn-primary float-right mb-2" data-toggle="collapse" href="#collapseStartEnd" role="button" aria-expanded="false" aria-controls="collapseStartEnd">    Or Set Schedule Start/End Dates  </a> 
                     </div>
                     </div>
                     <div class="<?php if($model->follow_contract_dates ==1) echo "collapse"?>" id="collapseStartEnd">
                        <div class="card card-body">
                        <?php echo $form->field($model, 'start_date')->widget(
                            DateTimePicker::class,
                            [
                                // 'type' => DateTimePicker::TYPE_INLINE,
                                'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd',
                                    // 'showMeridian' => true,
                                    'autoclose' => true,
                                    'minView'=> 2,
                                    'startDate'=> $model->contract->start_date,
                                    'endDate'=> $model->contract->end_date,

                                    'todayBtn' => true,
                                ]
                            ]
                        )->hint(" Leave blank if followed contract dates") ?>

                        <?php echo $form->field($model, 'end_date')->widget(
                            DateTimePicker::class,
                            [
                                // 'type' => DateTimePicker::TYPE_INLINE,
                                'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd',
                                    // 'showMeridian' => true,
                                    'autoclose' => true,
                                    'minView'=> 2,
                                    'startDate'=> $model->contract->start_date,
                                    'endDate'=> $model->contract->end_date,


                                    'todayBtn' => true,
                                ]
                            ]
                        )->hint(" Leave blank if followed contract dates") ?>
                        </div>
                     </div>    
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
