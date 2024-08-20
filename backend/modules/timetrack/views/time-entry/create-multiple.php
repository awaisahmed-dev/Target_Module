<?php

use kartik\datetime\DateTimePicker;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 * @var yii\bootstrap4\ActiveForm $form
 */

$this->title = 'Create Multiple Time Entries';
$this->params['breadcrumbs'][] = ['label' => 'Time Entries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="time-entries-form">

	
    <?php if(count($schedules) > 0): ?>
    <?php $form = ActiveForm::begin(); ?>
    <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>
                <?php //print_r($schedules)?>
                <?php foreach($schedules as $key=> $moduleSchedule): ?>
                     <?php 
                        $modelsEntries[$key] = new backend\modules\timetrack\models\TimeEntry();
                        
						$modelsEntries[$key]->contract_id = $moduleSchedule['contract_id'];
						$modelsEntries[$key]->start_time = $moduleSchedule['start'];
						$modelsEntries[$key]->duration = 10;
                        $modelsEntries[$key]->status = 1;
                        
                     ?>
                        <?php echo $form->field($modelsEntries[$key], "[{$key}]provider_id")->hiddenInput()->label(false)?>
                    
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]client_id")->hiddenInput()->label(false)?>
                        
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]provider_fee")->hiddenInput()->label(false)?>
                    
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]client_charge")->hiddenInput()->label(false)?>
    
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]status")->hiddenInput()->label(false)?>   
                    
                     Clinic/Client : <?php echo $contracts[0]->client->title?>, Provider Fee : $<?php echo $moduleSchedule['schedule']->contract->provider_fee;?>USD  
                <div class="row">
                    <div class="col-md-4">
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]contract_id")
                    ->dropDownList(\yii\helpers\ArrayHelper::map(
                        $contracts , 'id',  'title'  ),
                        ['prompt' => 'Select Contract']) ?>
                    
                    </div> 
                     <div class="col-md-4">      

             
                        
                <?php echo $form->field($modelsEntries[$key], "[{$key}]start_time")->widget(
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
                        </div>
                        <div class="col-md-4">
                        <?php echo $form->field($modelsEntries[$key], 'duration')->textInput(['maxlength' => true]) ?>                                
                        </div>
                </div>
               
            <?php endforeach;?>    
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Submit' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
	<?php else: ?>
	<div class = "alert alert-info">There are no schedules in this contract.</div>
    <?php endif;?>
	
</div>
