<?php

use kartik\datetime\DateTimePicker;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 * @var yii\bootstrap4\ActiveForm $form
 */

if(!$this->title) {$this->title = 'Process Schedule Time Entries';
$this->params['breadcrumbs'][] = ['label' => 'Time Entries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
}
?>
<?php if(Yii::$app->controller->id == 'time-entry'):?>
<div class="card" >
    <div class="card-header">
        <h1 class="card-title"> Select Contract to create multiple time entries</h1>
    </div>
    <div class="card-body">

    <?php if(Yii::$app->session->getFlash('success')):?>
                    <div class="alert alert-success">
                    <?php echo Yii::$app->session->getFlash('success');?>
                </div>
                <?php endif;?>
        <?php echo Html::beginForm('/time-track/time-entry/create-multiple', 'GET'); ?>
            <div class="row">
                <div class="col-md-12">
                <?php echo Html::label("Contract"); ?>
                <?php echo Html::dropDownList('schedule_contract',Yii::$app->request->get('schedule_contract'), \yii\helpers\ArrayHelper::map(
                                $contracts , 'id',  'title'  ),
                                ['prompt' => 'Select Contract', 'class' => 'form-control']) ?>
                <?php //echo Html::label("Provider"); ?>
                <?php //echo Html::dropDownList('schedule_provider', Yii::$app->request->get('schedule_provider'), \yii\helpers\ArrayHelper::map(
                        //        $providers , 'id',  'title'  ),
                        //        ['prompt' => 'Select Provider', 'class' => 'form-control']) ?>
                
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">        
                <?php echo Html::label("Month"); ?>
                <?php echo Html::dropDownList('schedule_month', Yii::$app->request->get('schedule_month')? Yii::$app->request->get('schedule_month'):(int) date('m'), Yii::$app->params['_months'],
                                ['prompt' => 'Select Months', 'class' => 'form-control', 'id' => 'schedule_month']) ?>                
                </div>
                <div class="col-md-6">
                <?php echo Html::label("Year"); ?>
                <?php echo Html::dropDownList('schedule_year', Yii::$app->request->get('schedule_year')?Yii::$app->request->get('schedule_year'):date('Y') , Yii::$app->params['_years'],
                                ['prompt' => 'Select Year', 'class' => 'form-control']) ?>                
                </div>
            </div>
    </div>
    <div class="card-footer">
        <?php echo Html::submitButton( 'Filter', ['class' =>  'btn btn-primary']) ?>
        
    </div>
        <?php echo \yii\helpers\Html::endForm() ?>
    
</div>
<?php endif;?>
<div class="time-entries-form">

    <?php if((Yii::$app->request->get('schedule_contract') != null or Yii::$app->user->role=='provider')and $schedules and count($schedules) > 0): ?>
    <?php $form = ActiveForm::begin(); ?>
    <div class="card">
        <div class="card-header">
            <?php if(Yii::$app->controller->id == 'dashboard'):?>
            <div class="float-right">
                <?php echo Html::a('Process Schedule Time Entries', ['time-track/time-entry/create-multiple'], ['class' => 'btn btn-primary']) ?>
            </div>
            <?php endif;?>
            <?php if(Yii::$app->user->role=='provider'): ?>
                <h1 class="card-title"> Scheduled Time Entries for Provider <?php echo $schedules[0]['schedule']->provider->title;?> in <?php echo Yii::$app->request->get('schedule_month')? date('F Y' ,  strtotime('10-'.Yii::$app->request->get('schedule_month').'-'.(Yii::$app->request->get('schedule_year')))):date('F Y');?></h1>
            <?php else:?>    
                <b>Clinic Group: </b> <?php echo $schedules[0]['schedule']->contract->client->title?>, <b>Provider: </b><?php echo $schedules[0]['schedule']->provider->title;?>
                <!-- <b>Provider Fee:</b> $<?php echo $schedules[0]['schedule']->contract->provider_fee?>USD -->
            <?php endif; ?>
        </div>
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>
                
                <div class="row">
                    <div class="col-md-2">
                        <b>Site /Location</b>
                    </div>
                    
                    <div class="col-md-2">
                       <b> Date/Time </b>
                    </div>
                    <div class="col-md-1">
                       <b> Day </b>
                    </div>
                    <?php if($schedules[0]['schedule']->contract->type == 0 or $schedules[0]['schedule']->contract->providerRateCard->contract_type == 0):?> 
                            <div class="col-md-1"><b> Hours (Duration) (Billed/Scheduled)</b>  </div>
                    <?php endif;?>
                    <?php if($schedules[0]['schedule']->contract->type == 1 or $schedules[0]['schedule']->contract->providerRateCard->contract_type == 1): ?>
                            <div class="col-md-1">
                                <b> Initail Count </b> 
                            </div>
                            <div class="col-md-1">
                                <b> F/U Pts. Count </b>
                            </div>
                    <?php endif;?>
                    <div class="col-md-2">
                        <b> Reason for change </b>
                    </div>
                    <div class="col-md-2">
                        <b> In Person </b>
                    </div>
                </div>   
                <?php 
                $key = 0;
                foreach($schedules as $ikey=> $modelSchedule): ?>
                <?php if(date("m", strtotime($modelSchedule['start'])) !=  (Yii::$app->request->get('schedule_month')? Yii::$app->request->get('schedule_month'):date('m') )) break; // restrict to load only valid recrords as per selection. ?>     
                     <?php  $modelsEntries[$key] = new backend\modules\timetrack\models\TimeEntry();
                        
						$modelsEntries[$key]->schedule_id = $modelSchedule["schedule"]->id;
						$modelsEntries[$key]->provider_id = $modelSchedule["schedule"]->provider_id;
						$modelsEntries[$key]->client_id = $modelSchedule["schedule"]->client_id;
						$modelsEntries[$key]->contract_id = $modelSchedule["schedule"]->contract_id;
						$modelsEntries[$key]->location_id = $modelSchedule["schedule"]->location_id;
						$modelsEntries[$key]->provider_fee = $modelSchedule["schedule"]->contract->providerRateCard ? $modelSchedule["schedule"]->contract->providerRateCard->amount : $modelSchedule["schedule"]->contract ->provider_fee;
						$modelsEntries[$key]->per_hour_rate = $modelSchedule["schedule"]->contract->provider_fee;
						$modelsEntries[$key]->client_charge = $modelSchedule["schedule"]->contract->clientRateCard ? $modelSchedule["schedule"]->contract->clientRateCard->amount: $modelSchedule["schedule"]->contract->client_charges;
						$modelsEntries[$key]->status = 1;
						$modelsEntries[$key]->start_time = $modelSchedule['start'];
						$modelsEntries[$key]->end_time = $modelSchedule['end'];
                        $schedule_start = $modelSchedule['start']; 
                        $schedule_end = $modelSchedule['end'];
						$modelsEntries[$key]->duration = $modelsEntries[$key]->getDifferenceHours($schedule_start, $schedule_end)[0];
                        if($modelSchedule["is_exists"] == 1 and $modelSchedule["is_time_off"] != 1){
                            
                            $modelsEntries[$key]->duration = $modelSchedule['duration'];//$modelsEntries[$key]->getDifferenceHours($schedule_start, $schedule_end)[0];
                            $modelsEntries[$key]->reason_for_change = $modelSchedule['reason_for_change'];
                            $modelsEntries[$key]->in_person = $modelSchedule['in_person'];
                            $modelsEntries[$key]->initial_count = $modelSchedule['initial_count'];
                            $modelsEntries[$key]->count = $modelSchedule['count'];
                        }
                        $modelsEntries[$key]->status = 1;
                        
                        if($modelSchedule["is_exists"] != 1 and $modelSchedule["is_time_off"] != 1):
                            
                        
                     ?>
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]schedule_id")->hiddenInput()->label(false)?>
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]provider_id")->hiddenInput()->label(false)?>
                    
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]client_id")->hiddenInput()->label(false)?>

                    <?php echo $form->field($modelsEntries[$key], "[{$key}]contract_id")->hiddenInput()->label(false)?>
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]location_id")->hiddenInput()->label(false)?>
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]per_hour_rate")->hiddenInput()->label(false)?>
                        
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]provider_fee")->hiddenInput()->label(false)?>
                    
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]client_charge")->hiddenInput()->label(false)?>
    
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]status")->hiddenInput()->label(false)?>   
                    <?php echo $form->field($modelsEntries[$key], "[{$key}]start_time")->hiddenInput()->label(false)?>   
                    
                    <?php endif;?>
                    <?php if($modelSchedule['schedule']->contract->type == 2 or $modelSchedule['schedule']->contract->providerRateCard->contract_type == 2):  ?>
                                <?php echo $form->field($modelsEntries[$key], "[{$key}]duration")->hiddenInput()->label(false)?>
                            <?php endif?>
                    
                <?php if($modelSchedule["is_exists"] == 1 or $modelSchedule["is_time_off"] == 1 ):?>        
                    <div class="row <?php if($modelSchedule["is_exists"] == 1 and $modelSchedule["color"] != 'grey') :?> bg-success <?php elseif($modelSchedule["is_time_off"] == 1 or $modelSchedule["color"] == 'grey'): ?> bg-gray<?php endif;?>" >
                        <div class="col-md-2">
                                <?php  echo $modelSchedule["is_time_off"].$modelSchedule['schedule']->location->name;?>
                        
                        </div> 
                        
                        <div class="col-md-2">      
                            <?php echo date("m-d-Y, H:i", strtotime($modelsEntries[$key]->start_time));// ."-". date("m-d-Y, H:i", strtotime($modelsEntries[$key]->end_time)) ?>
                            <?php if($modelSchedule["is_exists"] == 1 ):?> <i class="fa fa-check text-success"></i>
                                <?php if($modelSchedule["is_locked"] == 0) echo Html::a('<i class="fa fa-edit text-white"></i>Update',$modelSchedule['url'], ['target' => '_blank', 'class' => 'text-white'])?>
                                <?php else: ?> <i class="fa fa-exclamation text-warning"></i>
                                <?php endif; ?>

                                

                            </div>
                            <div class="col-md-1">
                                <?php echo $modelSchedule['schedule']->weekday;?>
                            </div> 
                            <?php if($modelSchedule['schedule']->contract->type == 0 or $modelSchedule['schedule']->contract->providerRateCard->contract_type == 0): ?>
                                <div class="col-md-1">  <?php if($modelSchedule["is_time_off"] == 1) echo "Time Off / Holiday"; else {echo $modelSchedule['te_duration']?> / <?php echo $modelSchedule['schedule']->hours; ?> Hours <?php }?></div>
                            <?php endif;?>
                            <?php if($modelSchedule['schedule']->contract->type == 1 or $modelSchedule['schedule']->contract->providerRateCard->contract_type == 1):  ?>
                                <div class="col-md-1"> <?php echo $modelsEntries[$key]->initial_count;?> </div>
                                <div class="col-md-1"> <?php echo $modelsEntries[$key]->count;?> </div>
                            <?php endif;?>
                            <div class="col-md-2">
                            <?php echo $modelsEntries[$key]->reasons[$modelsEntries[$key]->reason_for_change]?>
                            </div>
                            <div class="col-md-2">
                            <?php if($modelSchedule["is_exists"] == 1): echo ($modelsEntries[$key]->in_person == 1)? "<i class='fa fa-check '></i>" : "<i class='fa fa-exclamation'></i>";
                                  elseif($modelSchedule["is_time_off"] != 1): echo $form->field($modelsEntries[$key], "[{$key}]in_person")->checkbox(); endif ?>
                            </div>
                    </div>
               <?php else: ?> 
                <div class="row <?php if($modelSchedule["is_exists"] == 1):?> bg-gray <?php endif;?>" >
                        <div class="col-md-2">
                                <?php echo $key+1 .". "; echo $modelSchedule['schedule']->location->name;?>
                        
                        </div> 
                        
                        <div class="col-md-2">      
                            <?php echo date("m-d-Y, H:i", strtotime($modelsEntries[$key]->start_time)) ?>
                            <?php if($modelSchedule["is_exists"] == 1):?> <i class="fa fa-check "></i>
                                <?php else: ?> <i class="fa fa-exclamation text-warning"></i>
                                    <?php if($modelSchedule["schedule"]->contract->type == 2 or $modelSchedule['schedule']->contract->providerRateCard->contract_type == 2): ?>
                                        <?php echo Html::a('<i class="fa fa-times text-danger"></i>',null, ['title'=>'Remove', 'target' => '_blank', 'style'=>"cursor: pointer;", 'class' =>'remove-feedback-entry schedule_'.$modelSchedule['schedule']->id, 'data-id' => $modelSchedule['schedule']->id, 'data-date'=>date("m-d-Y", strtotime($modelsEntries[$key]->start_time))])?>    
                                    <?php echo Html::a('<i class="fa fa-plus text-success"></i>',null, ['title'=>'Revert', 'target' => '_blank', 'style'=>"cursor: pointer;", 'class' =>'d-none revert-feedback-entry re-schedule_'.$modelSchedule['schedule']->id, 'data-id' => $modelSchedule['schedule']->id, 'data-date'=>date("m-d-Y", strtotime($modelsEntries[$key]->start_time))])?>    
                                <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-1">
                                <?php echo $modelSchedule['schedule']->weekday;?>
                            </div> 
                            <?php if($modelSchedule['schedule']->contract->type == 0 or $modelSchedule['schedule']->contract->providerRateCard->contract_type == 0): ?>
                                <div class="col-md-1">
                                <?php echo $form->field($modelsEntries[$key], "[{$key}]duration")->textInput(['maxlength' => true, 'class'=>'form-control is-valid durationclass'])->label(false)->hint('Scheduled: '.$modelsEntries[$key]->duration.' Hours') ?></div>
                            <?php endif;?>
                            
                            <?php if($modelSchedule['schedule']->contract->type == 1  or $modelSchedule['schedule']->contract->providerRateCard->contract_type == 1):  ?>
                                <?php echo $form->field($modelsEntries[$key], "[{$key}]duration")->hiddenInput()->label(false)?>
                                <div class="col-md-1"> <?php echo  $form->field($modelsEntries[$key], "[{$key}]initial_count")->textInput(['maxlength' => true])->label(false)?></div>
                                <div class="col-md-1"> <?php echo  $form->field($modelsEntries[$key], "[{$key}]count")->textInput(['maxlength' => true])->label(false)?></div>
                            <?php endif;?>
                            <div class="col-md-2">
                                <?php echo $form->field($modelsEntries[$key], "[{$key}]reason_for_change")->dropDownList($modelsEntries[$key]->reasons, ['prompt' => 'Select Reason', 'class'=>'reason-dd form-control'])->label(false) ?>
                                <div class="d-none details-box"><?php echo $form->field($modelsEntries[$key], "[{$key}]details")->textarea(['placeholder' => 'Provide Details', 'class'=>'form-control', 'maxlength' => true])->label(false) ?></div>
                            </div>
                            <div class="col-md-2">
                            <?php if($modelSchedule["is_exists"] == 1): echo ($modelsEntries[$key]->in_person == 1)? "<i class='fa fa-check text-success'></i>" : "<i class='fa fa-exclamation'></i>";
                                  else: echo $form->field($modelsEntries[$key], "[{$key}]in_person")->checkbox(); endif ?>
                            </div>
                            
                    </div>    
                <?php endif;?>
                <?php  if($modelSchedule["is_exists"] != 1 and $modelSchedule["is_time_off"] != 1 ){  $key++;; }
                endforeach;?>    
            </div>
            <?php if(Yii::$app->session->getFlash('success')):?>
           
            <?php endif;?>
             <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Submit Time Entries' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
	<?php elseif(Yii::$app->request->get('schedule_contract')!== null): ?>
	<div class = "alert alert-info">Please select contract, either contract is not selected or there are no schedules in this contract.</div>
    <?php endif;?>
	
</div>
