<?php
namespace backend\modules\timetrack\models;

use Yii;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\TimeOff;
use \DateTime;
use \DateInterval;

trait MultipleScheduleTrait{

    public $thisSchedules;
    public function loadMultipleSchedules($month = null, $year = null, $start_date=null, $end_date=null, $existingSchedules='TimeEntry') {
            
        $startDay = date('Y-m-01');
        $endDay = date('Y-m-t');

        if($start_date && $end_date){
            $startDay = $start_date;
            $endDay = $end_date;
        }
        if($month && $year){
            $startDay = $year.'-'.$month.'-01';
            $endDay = $year.'-'.$month.'-'.cal_days_in_month(CAL_GREGORIAN,$month,$year);
        }
        
        if(strtotime($startDay) > time() or (time()-strtotime($startDay))/ (60 * 60 * 24) >= 46) return []; // to restrict future & past time entries
        $thisSchedules = [];
        
        $this->loadRecurringEvents(  $startDay, $endDay, $existingSchedules); 
        // $this->loadHolidays($startDay);
        //for loop through startdate and enddate to get all the days in between
        for($start = new \DateTime($startDay); $start <= new \DateTime($endDay); $start->modify('+1 day')){ //reverted
           
              if(strtotime($start->format('Y-m-d')) > time() or strtotime($start->format('Y-m-d')) > $endDay) return [];// to limit the recorder to not load future time entries
              $this->loadTodayEvents( $start->format('Y-m-d'), $endDay, $existingSchedules); 
              
            
        }
    }

    function loadTodayEvents( $eventsDate, $endDate, $existingSchedules='TimeEntry'){
       $dayOfWeek = date('w', strtotime($eventsDate)); 
       $start = $eventsDate; $end = $endDate;
       $event = [];
       if(Yii::$app->request->get('schedule_contract') <= 0  && Yii::$app->user->role != 'provider') return;
        $schedules = Schedule::find()
        ->joinWith('contract')
        ->where(["<=", 'schedule.start_date', $start])
        ->andWhere("schedule.schedule_type is null")
        ->andWhere(["<=", 'schedule.start_date', $end])
        ->andWhere([">=", 'schedule.end_date',  $start])
        
        ->orWhere(['and',
            ['follow_contract_dates'=> 1],
            ['<', 'contract.start_date', $start],
            ['>', 'contract.end_date', $end],
             
        ])
        ->orWhere(['and',
            ['follow_contract_dates'=> 1],
            ['<', 'contract.start_date', $start],
            [ 'contract.end_date'=>null],
             
        ])
        ->andWhere(['schedule.status' => Schedule::STATUS_ACTIVE])
        ->andFilterWhere(['contract_id' => Yii::$app->request->get('schedule_contract')])
        ->andFilterWhere(['schedule.provider_id' => Yii::$app->user->provider->id])
        ->all();

        if(Yii::$app->user->provider->id or Yii::$app->request->get('schedule_contract')){

            if(Yii::$app->request->get('schedule_contract'))
            $contract = Contract::findOne(Yii::$app->request->get('schedule_contract'));
        
            
        } 
        foreach ($schedules as $key=> $model) { $serviceFeedback = null; $timeEntry = null; $event = [];
             if($model->schedule_type > 0 ) continue; // skip recurrence events as processed separately

             if( TimeOff::find()->where(['provider_id' => $contract? $contract->provider_id: Yii::$app->user->provider->id])
                     ->andWhere( [ '<=', 'start_time', $eventsDate." ". $model->start_time ] )
                     ->andWhere( [ '>=', 'end_time', $eventsDate." ". $model->end_time ] )
                     ->andWhere(['status' => 1])->andWhere( 'approved_at is not null' )
                ->exists() 
                )  $event['is_time_off'] = 1;
            
                 $stDate = new \DateTime(date('Y-m-d', strtotime($eventsDate))); $stMOnth = $stDate->format('m') ;$stDay = $stDate->format('d') ;
                if(Holiday::find()->where(['status' => 1])->andWhere(['Month(date)' => $stMOnth, 'Day(date)' => $stDay])->exists() ){ 
                    $holiday = Holiday::find()->where(['status' => 1])->andWhere(['Month(date)' => $stMOnth, 'Day(date)' => $stDay])->one();
                    
                    if( !HolidayException::find()->where(['holiday_id' => $holiday->id])
                    ->andWhere(['or', ['provider_id' => $model->provider_id],['client_id' => $model->client_id] ,['location_id' => $model->location_id] ] ) ->exists() )
                    $event['is_time_off'] = 1; // skip scheduls on holidays
                
                }
            if($model->day_of_week == $dayOfWeek){ 

                
                $event['title'] = $this->generateTitle($model);
                $event['id'] = $model->id;
                $event['schedule'] = $model;
                
                $event['start'] = date('Y-m-d', strtotime( $eventsDate)). "T". $model->start_time;
                $event['end'] = date('Y-m-d', strtotime( $eventsDate)). "T". $model->end_time;
                $event['contract_id'] = $model->contract->id;
                $event['location_id'] = $model->location_id;
                $event['is_exists'] = 0; //print($event['start'].">>".$event['is_time_off']."------");
                // $event['contract'] = $model->contract;
                // if( TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                //             ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                //             ->andWhere( [ 'provider_id' => $model->provider_id ] )
                //             ->exists() ){
                if($existingSchedules == 'TimeEntry' && TimeEntry::find()->where(["start_time"=>($eventsDate." " .$model->start_time), "contract_id"=>$model->contract_id])
                            ->exists() ){
                    $timeEntry = TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                            ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                            ->andWhere( [ 'provider_id' => $model->provider_id ] )->one();
                    $event['color'] = ($timeEntry->status == 0 or $timeEntry->duration == 0)? "grey" : "SeaGreen";
                    $event['is_exists'] = 1;
                    $event['count'] = $timeEntry->count;
                    $event['initial_count'] = $timeEntry->initial_count;
                    $event['in_person'] = $timeEntry->in_person;
                    $event['duration'] = $timeEntry->duration; $event['reason_for_change'] = $timeEntry->reason_for_change;
                    $event['borderColor'] = "LimeGreen";
                    $event['url'] = "/time-track/time-entry/update?id=".$timeEntry->id;
                    // $event['timeEntry'] = $timeEntry;
                   
                }

                // print TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                //             ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                //             ->andWhere( [ 'provider_id' => $model->provider_id ] )->createCommand()->getRawSql();
                        $timeEntry = TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                            ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                            ->andWhere( [ '>', 'status', 0 ] )
                            ->andWhere( [ 'provider_id' => $model->provider_id,  ] )->one();
                        if($timeEntry){
                            $event['is_timeentry_exists'] = 1;
                            $event['te_duration'] = $timeEntry->duration; 
                             $event['reason_for_change'] = $timeEntry->reason_for_change;
                             $event['reason_for_change_label'] = $timeEntry->reasons[$timeEntry->reason_for_change];
                            
                        }

                $event['start_date'] = date('Y-m-d', strtotime( $eventsDate));
                if($existingSchedules == 'ServiceFeedback' && ServiceFeedback::find()->where(['Date(time_entry_date)'=> $event['start_date']])
                            ->exists() ){
                    // $serviceFeedbackQ = ServiceFeedback::find()->where( [ 'Date(time_entry_date)'=> ($eventsDate." " .$model->start_time)] )
                    //         ->andWhere( [ 'location_id' => $model->location_id ] )
                    //         ->andWhere( [ 'provider_id' => $model->provider_id ] );
                    //         echo $serviceFeedbackQ->createCommand()->getRawSql();
                    $serviceFeedback = ServiceFeedback::find()->where( [ '(time_entry_date)'=> ($eventsDate." " .$model->start_time.":00") ] )
                            // ->andWhere( [ 'location_id' => $model->location_id ] )
                            ->andWhere( [ 'provider_id' => $model->provider_id ] )->one();
                    if($serviceFeedback) {
                        $event['color'] =($timeEntry->status == 0 or $timeEntry->duration == 0) ? "grey" : "SeaGreen";
                        $event['is_exists'] = 1; $event['is_feedback_exists'] = 1;
                        $event['duration'] = $serviceFeedback->duration;
                        $event['scheduled_patients'] = $serviceFeedback->scheduled_patients;
                        $event['new_patients'] = $serviceFeedback->new_patients;
                        $event['canceled_patients'] = $serviceFeedback->canceled_patients;
                        $event['unutilized_time'] = $serviceFeedback->unutilized_time;
                        $event['follow_up'] = $serviceFeedback->follow_up; $event['no_show_new'] = $serviceFeedback->no_show_new; $event['no_show'] = $serviceFeedback->no_show;
                        $event['borderColor'] = "LimeGreen";
                        $event['url'] = "/time-track/service-feedback/update?id=".$serviceFeedback->id;
                        
                    }
                    
                    // $event['timeEntry'] = $timeEntry;
                   
                } 

                $this->thisSchedules[] = $event;
            }
        }

    }

    public function loadRecurringEvents($startDay, $endDay = null, $existingSchedules='TimeEntry'){

        if(Yii::$app->user->role == 'provider') $providerId =  Yii::$app->user->provider->id;
        if(Yii::$app->request->get('ScheduleSearch')['provider_id']) $providerId = Yii::$app->request->get('ScheduleSearch')['provider_id'];

        if(Yii::$app->request->get('schedule_contract'))
            $contract = Contract::findOne(Yii::$app->request->get('schedule_contract'));
        
        $recurringData = Schedule::find()->andFilterwhere(['provider_id' => $contract? $contract->provider_id: Yii::$app->user->provider->id ])->andWhere(['status' => 1])
        ->andFilterwhere(['contract_id' => $contract->id])->andWhere( 'date is not null and schedule_type is not null and recurrence_interval is not null' )
        ->limit(100)->orderBy(['date' => SORT_DESC])->all();
        // print Schedule::find()->andFilterwhere(['provider_id' => $providerId ])->andWhere(['status' => 1])->andWhere( 'date is not null' )
        // ->createCommand()->getRawSql();
        foreach($recurringData as $rschedule){

            $date = new DateTime($rschedule->date);
            $until = $rschedule->follow_contract_dates = 1 ? new DateTime($rschedule->contract->end_date) : new DateTime($rschedule->expiry_date);
            $interval = new DateInterval('P'.($rschedule->recurrence_interval+1).'W'); // new DateInterval('P' . $row->interval . 'W');
            //print "<br />foreach:";print $until->format('Y-m-d H:i:s');
            
            if($rschedule->instructions != null){ // 
                $rschedule->instructions = str_replace('1st', 'first', $rschedule->instructions);$rschedule->instructions = str_replace('2nd', 'second', $rschedule->instructions);$rschedule->instructions = str_replace('3rd', 'third', $rschedule->instructions);$rschedule->instructions = str_replace('4th', 'fourth', $rschedule->instructions); $rschedule->instructions = str_replace('5th', 'fifth', $rschedule->instructions);
                $dt = $rschedule->instructions." of ".date('F', strtotime($startDay) ) ; 
                try{$date = new DateTime($dt); 
                if ($date >= new DateTime($startDay) && $date->format('Y-m-d') <= date('Y-m-d') && $date->format('Y-m-d') <= $endDay ){

                    if( TimeOff::find()->where(['provider_id' => $contract? $contract->provider_id: Yii::$app->user->provider->id])
                     ->andWhere( [ '<=', 'start_time', $date->format('Y-m-d')." ". $rschedule->start_time ] )
                     ->andWhere( [ '>=', 'end_time', $date->format('Y-m-d')." ". $rschedule->end_time ] )
                     ->andWhere(['status' => 1])->andWhere( 'approved_at is not null' )
                ->exists() 
                ) $is_time_off = 1;

                if( $existingSchedules == 'TimeEntry' && TimeEntry::find()->where(["start_time"=>($date->format('Y-m-d')." ". $rschedule->start_time), "contract_id"=>$contract->id])
                            ->exists() ){ $is_exists = 1;
                        $timeEntry = TimeEntry::find()->where(["start_time"=>($date->format('Y-m-d')." ". $rschedule->start_time), "contract_id"=>$contract->id])->one();
                        $url ="/time-track/time-entry/update?id=".$timeEntry->id;  $te_duration = $timeEntry->duration;
                 }
                if( $existingSchedules == 'ServiceFeedback' && ServiceFeedback::find()->where(['(time_entry_date)'=> ($date->format('Y-m-d')." ". $rschedule->start_time)  , "provider_id"=>$contract->provider->id])
                            ->exists() ){ $is_feedback_exists = 1;
                
                        $serviceFeedback = ServiceFeedback::find()->where(['(time_entry_date)'=> ($date->format('Y-m-d')." ". $rschedule->start_time) , "provider_id"=>$contract->provider->id])->one();
                        $url ="/time-track/service-feedback/update?id=".$serviceFeedback->id; $feedback_duration = $timeEntry->duration; 
                 }


                   $this->thisSchedules[] = ['is_exists'=>$is_exists, 'is_feedback_exists'=>$is_feedback_exists, 'is_time_off'=>$is_time_off, 'title' =>"Recurring Event: ".$rschedule->title, 'id'=>$rschedule->id, 'color' => 'purple', 'schedule'=> $rschedule, 'serviceFeedback'=>$serviceFeedback,
                   'start'=>$date->format('Y-m-d').'T'.($rschedule->start_time), 'end'=>$date->format('Y-m-d').'T'.($rschedule->end_time), 'url' => $url, 'te_duration'=>$te_duration, 'feedback_duration'=>$feedback_duration]; 
                }}catch(\Exception $e){;}
                // continue;
            }else if($rschedule->instructions == null){ // monthly recurring
                while ($date <= $until && $date <= new DateTime(Yii::$app->request->get('end'))) {//print "\n am in while ".$rschedule->id.">>".$date->format('Y-m-d H:i:s')." < ".Yii::$app->request->get('end');
                    if ($date >= new DateTime($startDay) && $date->format('Y-m-d') <= date('Y-m-d') && $date->format('Y-m-d') <= $endDay ){
                         if( TimeOff::find()->where(['provider_id' => $rschedule->provider_id])
                     ->andWhere( [ '<=', 'start_time', $date->format('Y-m-d')." ". $rschedule->start_time ] )
                     ->andWhere( [ '>=', 'end_time', $date->format('Y-m-d')." ". $rschedule->end_time ] )
                     ->andWhere(['status' => 1])->andWhere( 'approved_at is not null' )
                ->exists() 
                )  $is_time_off = 1;
                    $this->thisSchedules[] = ['is_time_off'=>$is_time_off, 'title' =>"Recurring Event: ".$rschedule->title, 'id'=>$rschedule->id, 'color' => 'purple', 'schedule'=> $rschedule,
                    'start'=>$date->format('Y-m-d').'T'.($rschedule->start_time), 'end'=>$date->format('Y-m-d').'T'.($rschedule->end_time), 'url' => "/time-track/schedule/update?id=".$rschedule->id]; 
                    }
                    $date->add($interval); //print $date->format('Y-m-d H:i:s');
                }
            }
                
        }
        
    }
    public function loadHolidays($startDay, $endDay = null){

        if(Yii::$app->user->role == 'provider') $providerId =  Yii::$app->user->provider->id;
        if(Yii::$app->request->get('ScheduleSearch')['provider_id']) $providerId = Yii::$app->request->get('ScheduleSearch')['provider_id'];
        $stDate = new \DateTime(date('Y-m-d', strtotime($startDay.'+ 1 week'))); $stMOnth = $stDate->format('m') ;$stDay = $stDate->format('d') ;
        $holidayData = Holiday::find()->Where(['status' => 1])      ->andWhere(['Month(date)' => $stMOnth, 'Day(date)' => $stDay])
        ->limit(100)->all();
        foreach($holidayData as $holiday){//, 'url' => "/time-track/holiday/update?id=".$holiday->id
                $this->thisSchedules[] = ['title' =>"Holiday: ".$holiday->name, 'color' => 'grey', 'start'=>substr($holiday->date,0,10), 'end'=>($holiday->date)]; 
        }
        
    }

    public function generateTitle($model){

        if(Yii::$app->user->role == 'provider'){
            return $model->title. " at ".$model->client->title;
        }
        else if(Yii::$app->user->role == 'client'){
            return $model->title. " by ".$model->provider->title;
        }else{
            // if($model->title =="")
                return $model->title. " - ".$model->provider->title. " at ".$model->client->title;
            // else
            // return $model->title;

        }
    }

    public function getYears(){
        
        return $yearOptions = Yii::$app->params['_years'];

    }
}
?>