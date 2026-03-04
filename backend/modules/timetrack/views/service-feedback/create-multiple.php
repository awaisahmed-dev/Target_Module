<?php

use kartik\datetime\DateTimePicker;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 * @var yii\bootstrap4\ActiveForm $form
 */

$this->title = 'Create Multiple Service Feedbacks';
$this->params['breadcrumbs'][] = ['label' => 'Service Feedback', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="card" >
    <div class="card-header">
        <h1 class="card-title"> Select Contract to create multiple Service Feedback  </h1>
    </div>
    <?php echo Html::beginForm('/time-track/service-feedback/create-multiple', 'GET'); ?>
    <div class="card-body">

            <?php if(Yii::$app->session->getFlash('success')):?>
                    <div class="alert alert-success">
                    <?php echo Yii::$app->session->getFlash('success');?>
                </div>
                <?php endif;?>
            <?php if(Yii::$app->session->getFlash('warning')):?>
                    <div class="alert alert-warning">
                    <?php echo Yii::$app->session->getFlash('warning');?>
                </div>
                <?php endif;?>
             
            <div class="row">
                <div class="col-md-12">
                <?php echo Html::label("Contract"); ?>
                <?php echo Html::dropDownList('schedule_contract',Yii::$app->request->get('schedule_contract'), \yii\helpers\ArrayHelper::map(
                                $contracts , 'id',  'title'  ),
                                ['prompt' => 'Select Contract', 'class' => 'form-control']) ?>
                </div>                
            </div>                
                <?php //echo Html::label("Provider"); ?>
                <?php //echo Html::dropDownList('schedule_provider', Yii::$app->request->get('schedule_provider'), \yii\helpers\ArrayHelper::map(
                        //        $providers , 'id',  'title'  ),
                        //        ['prompt' => 'Select Provider', 'class' => 'form-control']) ?>
            <div class="row">
                <div class="col-md-6">        
                <?php echo  Html::label("Month"); ?>
                <?php echo Html::dropDownList('schedule_month', Yii::$app->request->get('schedule_month')? Yii::$app->request->get('schedule_month'):date('m'), Yii::$app->params['_months'],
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

<div class="time-entries-form">

	
<?php if (Yii::$app->request->get('schedule_contract') !== null): ?>
    <?php if (!empty($schedules) && is_array($schedules) && count($schedules) > 0): ?>
    <?php $form = ActiveForm::begin(); ?>
    <div class="card">
        <div class="card-header">
               <div class="alert alert-primary float-right"> Provide Hours, scheduled Pts. or new Pts, to create Service Feedback. </div>
               <h5 class="mt-4"> <b>Clinic Group: </b> <?php echo $schedules[0]['schedule']->contract->client->title?>, <b>Provider: </b><?php echo $schedules[0]['schedule']->provider->title;?>
                <!-- <b>Provider Fee:</b> $<?php echo $schedules[0]['schedule']->contract->provider_fee?>USD -->
                </h5>
                
        </div>
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>
                
                <div class="row">
                    <div class="col-md-1">
                        <b>Site /Location</b>
                    </div>
                    
                    <div class="col-md-2">
                       <b> Date/Time </b>
                    </div>
                    <div class="col-md-1">
                       <b> Day </b>
                    </div>
            
            
                    <div class="col-md-1">
                        <b> Sub. Hours </b> 
                    </div>
                    <div class="col-md-1 ">
                        <b> Scheduled Pts. </b> 
                    </div>
                    <div class="col-md-1">
                        <b> New Pts. </b>
                    </div>
                    <div class="col-md-1">
                        <b> Follow Up </b>
                    </div>
                    <div class="col-md-1">
                        <b> New No Show Pts. </b>
                    </div>
                    <div class="col-md-1">
                        <b>F/U No Show Pts. </b>
                    </div>
                    <div class="col-md-1">
                        <b> Cancelled Pts. </b>
                    </div>
                    <!-- <div class="col-md-1">
                        <b> Un Utilized Units. </b>
                    </div> -->
                    
                </div>   
                <?php 
                $key = 0;
                foreach($schedules as $ikey=> $modelSchedule): ?>
                <?php if(date("m", strtotime($modelSchedule['start'])) !=  (Yii::$app->request->get('schedule_month')? Yii::$app->request->get('schedule_month'):date('m') )) break; // restrict to load only valid recrords as per selection. ?>     
                <?php if($modelSchedule["is_timeentry_exists"] == 1 and $modelSchedule["te_duration"] == 0): ?>  
                        <div class="row bg-gray">
                        <div class="col-md-1" style="font-size: 8px;">
                                <?php echo $key+1 .". "; echo $modelSchedule['schedule']->location->name;?>
                        
                        </div> 
                        
                        <div class="col-md-2">      
                            <?php echo date("m-d-Y, H:i", strtotime($modelSchedule['start'])) ?>
                        </div>
                        <div class="col-md-1">
                                <?php echo $modelSchedule['schedule']->weekday;?>
                        </div> 
                        <div class="col-md-1"> <?php echo $modelSchedule['feedback_duration']?>/<?php echo $modelSchedule['schedule']->hours?></div>
                        <div class="col-md-5"> <b> ---<?php echo $modelSchedule['reason_for_change_label']?>---</b></div>

                </div>    
                <?php continue; endif;?>

                <?php if($modelSchedule["is_feedback_exists"] == 1 or $modelSchedule["is_time_off"] == 1): ?>   
                    <div class="row <?php if($modelSchedule["is_exists"] == 1) echo "bg-light"; elseif($modelSchedule["is_time_off"] == 1) echo "bg-gray";      ?>">
                        <div class="col-md-1" style="font-size: 8px;">
                                <?php echo $key+1 .". "; echo $modelSchedule['schedule']->location->name;?>
                        
                        </div> 
                        
                        <div class="col-md-2">      
                            <?php echo date("m-d-Y, H:i", strtotime($modelSchedule['start'])) ?>
                            <?php if($modelSchedule["is_feedback_exists"] == 1):?> <i class="fa fa-check text-success"></i>
                                <?php echo Html::a('<i class="fa fa-edit"></i>Update',$modelSchedule['url'], ['target' => '_blank'])?>
                                <?php else:?><i class="fa fa-exclamation text-warning"></i>
                                <?php echo Html::a('<i class="fa fa-multiply"></i>',$modelSchedule['url'], ['target' => '_blank'])?>    
                                <?php endif; ?>
                            </div>
                            <div class="col-md-1">
                                <?php echo $modelSchedule['schedule']->weekday;?>
                            </div> 
                                 <?php $existigFeedback = $modelSchedule['serviceFeedback']? $modelSchedule['serviceFeedback']:$modelSchedule?>   
                                <div class="col-md-1"> <?php echo $existigFeedback['duration']?></div>
                                <div class="col-md-1"> <?php echo $existigFeedback['scheduled_patients']?></div>
                                <div class="col-md-1"> <?php echo $existigFeedback['new_patients']?></div>
                                <div class="col-md-1"> <?php echo $existigFeedback['follow_up']?></div>
                                <div class="col-md-1"> <?php echo $existigFeedback['no_show_new']?></div>
                                <div class="col-md-1"> <?php echo $existigFeedback['no_show']?></div>
                                <div class="col-md-1"> <?php echo $existigFeedback['canceled_patients']?></div>
                                <!-- <div class="col-md-1"> <?php echo $existigFeedback['unutilized_time']?></div> -->
                                
                            
                    </div>
                <?php else:?>   
                    <?php 
                        $modelsFeedcacks[$key] = new backend\modules\timetrack\models\ServiceFeedback();
                        
						$modelsFeedcacks[$key]->provider_id = $modelSchedule["schedule"]->provider_id;
						
						$modelsFeedcacks[$key]->status = 1;
						$modelsFeedcacks[$key]->time_entry_date = $modelSchedule['start'];
						$modelsFeedcacks[$key]->location_id = $modelSchedule['schedule']['location_id'];
                        
                        $modelsFeedcacks[$key]->status = 1;
                        
                        
                     ?> 

                    <?php echo $form->field($modelsFeedcacks[$key], "[{$key}]provider_id")->hiddenInput()->label(false)?>
                    
                    
    
                    <?php echo $form->field($modelsFeedcacks[$key], "[{$key}]status")->hiddenInput()->label(false)?>   
                    <?php echo $form->field($modelsFeedcacks[$key], "[{$key}]time_entry_date")->hiddenInput()->label(false)?>   
                    <?php echo $form->field($modelsFeedcacks[$key], "[{$key}]location_id")->hiddenInput()->label(false)?>   
                
                    <div class="row <?php if($modelSchedule["is_feedback_exists"] == 1) echo "bg-light";?>">
                        <div class="col-md-1" style="font-size: 12px;">
                                <?php echo $key+1 .". "; echo $modelSchedule['schedule']->location->name;?>
                        
                        </div> 
                        
                        <div class="col-md-2">      
                        <?php echo date("m-d-Y, H:i", strtotime($modelsFeedcacks[$key]->time_entry_date)) ?>
                        <?php if($modelSchedule["is_feedback_exists"] == 1):?> <i class="fa fa-check text-success"></i>
                            <?php else:?><i class="fa fa-exclamation text-warning"></i>
                                <?php echo Html::a('<i class="fa fa-times text-danger"></i>',null, ['title'=>'Remove', 'target' => '_blank', 'style'=>"cursor: pointer;", 'class' =>'remove-feedback-entry schedule_'.$modelSchedule['schedule']->id, 'data-id' => $modelSchedule['schedule']->id, 'data-date'=>$modelsFeedcacks[$key]->time_entry_date])?>    
                                <?php echo Html::a('<i class="fa fa-plus text-success"></i>',null, ['title'=>'Revert', 'target' => '_blank', 'style'=>"cursor: pointer;", 'class' =>'d-none revert-feedback-entry re-schedule_'.$modelSchedule['schedule']->id, 'data-id' => $modelSchedule['schedule']->id, 'data-date'=>$modelsFeedcacks[$key]->time_entry_date])?>    
                            <?php endif; ?>
                        </div>
                        <div class="col-md-1">
                            <?php echo $modelSchedule['schedule']->weekday;?>
                        </div> 
                              
                        <div class="col-md-1"> <?php $modelsFeedcacks[$key]->duration =  $modelSchedule['te_duration']?? $modelSchedule['schedule']->hours; echo  $form->field($modelsFeedcacks[$key], "[{$key}]duration")->textInput(['maxlength' => true, 'placeholder' => 'Hours'])->label(false)?>
                        <small class="form-text text-muted">Scheduled: <?php echo $modelSchedule['schedule']->hours;?> Hours</small></div>
                        <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]scheduled_patients")->textInput(['maxlength' => true, 'placeholder' => 'Sch: Pts.'])->label(false)?></div>
                        <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]new_patients")->textInput(['maxlength' => true, 'placeholder' => 'New Pts.'])->label(false)?></div>
                        <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]follow_up")->textInput(['maxlength' => true, 'placeholder' => 'Follow up'])->label(false)?></div>
                        <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]no_show_new")->textInput(['maxlength' => true, 'placeholder' => 'No Show New'])->label(false)?></div>
                        <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]no_show")->textInput(['maxlength' => true, 'placeholder' => 'No Show'])->label(false)?></div>
                        <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]canceled_patients")->textInput(['maxlength' => true, 'placeholder' => 'Canceled'])->label(false)?></div>
                        <!-- <div class="col-md-1"> <?php echo  $form->field($modelsFeedcacks[$key], "[{$key}]unutilized_time")->textInput(['maxlength' => true, 'placeholder' => 'Unutilized'])->label(false)?></div> -->
                         
                            
                    </div>
                <?php endif;?>  
                 
                 
               
             <?php  if($modelSchedule["is_feedback_exists"] != 1 and $modelSchedule["is_time_off"] != 1 ){  $key++;; } endforeach;?>     
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Submit' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
    
    
	<?php elseif(Yii::$app->request->get('schedule_contract')!== null): ?>
	<div class = "alert alert-info">Please select contract, either contract is not selected or there are no schedules in this contract (Future and past entries will not load).</div>
    <?php endif;?>
	
</div>
<?php endif; ?>
