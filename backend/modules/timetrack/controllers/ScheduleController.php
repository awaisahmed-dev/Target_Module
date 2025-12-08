<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\general_options\models\Service;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\TimeOff;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Holiday;
use backend\modules\timetrack\models\search\ScheduleSearch;
use \DateTime;
use \DateInterval;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;

/**
 * ScheduleController implements the CRUD actions for Schedule model.
 */
class ScheduleController extends Controller
{   
    public $events = [];

    /** @inheritdoc */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Schedule models.
     * @return mixed
     */
    public function actionIndex($calendar=null, $events=null)
    {
        $searchModel = new ScheduleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->getSchedulesList();
        $dataProvider->setSort([
            'defaultOrder' => ['id' => SORT_DESC],
        ]);
        
        $view = ($calendar == 1 )? 'calendar' : 'index';
        if($calendar == 1 && $events == 1){ 
            $dataProvider->query->getSchedulesList(Yii::$app->request->get('start'), Yii::$app->request->get('end'));
            // return $this->asJson($array);
            Yii::$app->response->format = Response::FORMAT_JSON;
            $eventsData = $this->formatEvents($dataProvider); //custom function to format schedules for calendar
            if( is_array($eventsData) ) { 
                usort($eventsData, function($a, $b) {
                    return strtotime($a['start']) - strtotime($b['start']);
                }); // Added to sort the array with start
            }
            return $eventsData;

        }
        return $this->render($view, [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->orderBy(['title' => SORT_ASC])->all(),
            'locations' => Yii::$app->user->role == 'provider'? Yii::$app->user->provider->locations:Location::find()->where(['status' => Location::STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->orderBy(['title' => SORT_ASC])->all(),
            'contracts' => Contract::find()->where(['status' => Contract::STATUS_ACTIVE])->all(),
            'weekdays' => Schedule::WEEKDAYS, 
        ]);
    }

    /**
     * Displays a single Schedule model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
            
        ]);
    }

    /**
     * Creates a new Schedule model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Schedule();

        if( Yii::$app->request->get('contract_id')){
            $contract = Contract::findOne(Yii::$app->request->get('contract_id'));
            $model->contract_id =  Yii::$app->request->get('contract_id');
            $model->title = "For: ".$contract->title;
            $model->service_id = $contract->service_id ;
            $model->client_id = $contract->client_id ;
            $model->provider_id = $contract->provider_id ;
            if($contract->client->locations) $model->location_id = $contract->client->locations[0]->id; ;
            $model->follow_contract_dates = 1;
            
        }
        $redir = 0;

        // if ($model->load(Yii::$app->request->post()) && $model->save()) {
        if ($model->load(Yii::$app->request->post()) ) {
            $model->title .= "-". $model->location->name;

            foreach($model->day_of_week as $day){
                $schedule = new Schedule();
                $schedule->attributes = $model->attributes;
                $schedule->day_of_week = $day;
                if($schedule->validate()) {$schedule->save(); $redir = 1;}
            }
            if($model->date){ //for one time entry
                $model->save(); $redir = 1;
            }
            
            if($redir == 1)
                return $this->redirect(['index', 'calendar' => 1, 'ScheduleSearch[provider_id]' => $schedule->provider_id]);
        }
        return $this->render('create', [
            'model' => $schedule? $schedule : $model,
            'services' => Service::find()->where(['status' => Service::STATUS_ACTIVE])->all(),
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            'contracts' => Contract::find()->where(['status' => Contract::STATUS_ACTIVE])->all(),
            'locations' => Location::find()->where(['status' => Location::STATUS_ACTIVE])
            ->andWhere(['client_id' => $model->client_id])->all(),
            'weekdays' => Schedule::WEEKDAYS, 
        ]);
    }

    /**
     * Updates an existing Schedule model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
            'services' => Service::find()->where(['status' => Service::STATUS_ACTIVE])->all(),
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            'contracts' => Contract::find()->where(['status' => Contract::STATUS_ACTIVE])->all(),
            'locations' => Location::find()->where(['status' => Location::STATUS_ACTIVE])
            ->andWhere(['client_id' => $model->client_id])->all(),
            'weekdays' => Schedule::WEEKDAYS, 
        ]);
    }

    /**
     * Deletes an existing Schedule model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    public function formatEvents($dataProvider){ // Schedules dataProvider for calendar

        $events = [];
        $startDay = Yii::$app->request->get('start');
        $endDay = Yii::$app->request->get('end');

        //for loop through startdate and enddate to get all the days in between
        for($start = new \DateTime($startDay); $start < new \DateTime($endDay); $start->modify('+1 day')){
           
           $this->loadTodayEvents($dataProvider, $start->format('Y-m-d')); 
           
        } //die;
        
        $this->loadRecentTimeOffs( $startDay);
        $this->loadRecurringEvents( $startDay);
        $this->loadHolidays( $startDay);
        return $this->events;
    }

    function loadTodayEvents($dataProvider, $eventsDate){

        $dayOfWeek = date('w', strtotime($eventsDate)); 
       $evenstKey = count($this->events);
       $evenstKey++;
       $event = [];

      
        foreach ($dataProvider->models as $key=> $model) {  $event['is_time_off'] = 0;
            if($model->recurrence_interval !=null ) continue; // skip recurrence events as processed separately

            $stDate = new \DateTime(date('Y-m-d', strtotime($eventsDate.'+ 1 week'))); $stMOnth = $stDate->format('m') ;$stDay = $stDate->format('d') ;
            if(Holiday::find()->where(['status' => 1])->andWhere(['Month(date)' => $stMOnth, 'Day(date)' => $stDay])->exists() ) continue; // skip scheduls on holidays
            if( TimeOff::find()->where(['provider_id' => Yii::$app->request->get('ScheduleSearch')['provider_id'] ])
                     ->andWhere( [ '<=', 'start_time', $eventsDate." ". $model->start_time ] )
                     ->andWhere( [ '>=', 'end_time', $eventsDate." ". $model->end_time ] )
                     ->andWhere(['status' => 1])->andWhere('approved_at is not null')
                ->exists() 
                )  $event['is_time_off'] = 1;

            if($model->day_of_week == $dayOfWeek 
                and (
                    ($eventsDate >= $model->start_date && $eventsDate <= $model->end_date) 
                or
                    ($eventsDate >= $model->contract->start_date && $eventsDate <= $model->contract->end_date) 
                )
            ){
                
            
                $event['title'] = $this->generateTitle($model);
                $event['id'] = $model->id;
                
                $event['start'] = date('Y-m-d', strtotime( $eventsDate)). "T". $model->start_time;
                $event['end'] = date('Y-m-d', strtotime( $eventsDate)). "T". $model->end_time;
                if(date('Y-m-d', strtotime( $eventsDate)) <= date('Y-m-d') && $model->status != 0 && $event['is_time_off']!=1 ){
                    $event['url'] = "/time-track/time-entry/create?schedule_id=".$model->id."&schedule_start=".$event['start']."&schedule_end=".$event['end'];
                }
                // Set event background color in full calendar if $venetsDate is greater than today
                if(date('Y-m-d', strtotime( $eventsDate)) < date('Y-m-d')){
                    $event['color'] = "orange";
                }
                if(date('Y-m-d', strtotime( $eventsDate)) > date('Y-m-d')){
                    $event['color'] = "SteelBlue";
                }
                if(date('Y-m-d', strtotime( $eventsDate)) == date('Y-m-d')){
                    $event['color'] = "DodgerBlue";
                }
                if($model->status == 0){
                    $event['color'] = "lightpink";
                }
               
                if($event['is_time_off'] == 1 ){
                    $event['color'] = "gray";
                }
                
                if( TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                            ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                            ->andWhere( [ 'provider_id' => $model->provider_id ] )
                            ->exists() ){
                    $timeEntry = TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                            ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                            ->andWhere( [ 'provider_id' => $model->provider_id ] )->one();
                    $event['color'] = "SeaGreen";
                    $event['borderColor'] = "LimeGreen";
                    if($model->status != 0){$event['url'] = "/time-track/time-entry/update?id=".$timeEntry->id;}
                }

                $this->events[] = $event;
            }
        }

        

    }

    public function generateTitle($model){

        if(Yii::$app->user->role == 'provider'){
            return " At ".$model->location->name.', '.$model->client->title;
        }
        else if(Yii::$app->user->role == 'client'){
            return "By ".$model->provider->title;
        }else{
            // if($model->title =="")
                return $model->title. " - ".$model->provider->title. " at ".$model->client->title;
            // else
            // return $model->title;

        }
    }

    public function loadRecentTimeOffs($startDay, $endDay = null){

        if(Yii::$app->user->role == 'provider') $providerId =  Yii::$app->user->provider->id;
        if(Yii::$app->request->get('ScheduleSearch')['provider_id']) $providerId = Yii::$app->request->get('ScheduleSearch')['provider_id'];
        $timeOffData = TimeOff::find()->andFilterwhere(['provider_id' => $providerId ])->andWhere(['status' => 1])->andWhere('approved_at is not null')->andWhere( [ '>=', 'start_time', $startDay ] )
        ->limit(100)->all();
        foreach($timeOffData as $timeOff){
                $this->events[] = ['title' =>"Time Off from: ".$timeOff->provider->title, 'color' => 'grey', 'start'=>substr($timeOff->start_time,0,10), 'end'=>($timeOff->end_time), 'url' => "/time-track/time-off/update?id=".$timeOff->id]; 
        }
        
    }
    public function loadHolidays($startDay, $endDay = null){

        if(Yii::$app->user->role == 'provider') $providerId =  Yii::$app->user->provider->id;
        if(Yii::$app->request->get('ScheduleSearch')['provider_id']) $providerId = Yii::$app->request->get('ScheduleSearch')['provider_id'];
        $stDate = new \DateTime(date('Y-m-d', strtotime($startDay.'+ 1 week'))); $stMOnth = $stDate->format('m') ;$stDay = $stDate->format('d') ;
        $holidayData = Holiday::find()->Where(['status' => 1])        ->andWhere( [  'Month(date)'=> $stMOnth])
        ->limit(100)->all();
        foreach($holidayData as $holiday){//, 'url' => "/time-track/holiday/update?id=".$holiday->id
                $this->events[] = ['title' =>"Holiday: ".$holiday->name, 'color' => 'grey', 'start'=>substr($holiday->date,0,10), 'end'=>($holiday->date)]; 
        }
        
    }
    public function loadRecurringEvents($startDay, $endDay = null){

        if(Yii::$app->user->role == 'provider') $providerId =  Yii::$app->user->provider->id;
        if(Yii::$app->request->get('ScheduleSearch')['provider_id']) $providerId = Yii::$app->request->get('ScheduleSearch')['provider_id'];
        $recurringData = Schedule::find()->andFilterwhere(['provider_id' => $providerId ])->andWhere(['status' => 1])->andWhere( 'date is not null and schedule_type is not null and recurrence_interval is not null' )
        ->limit(6)->orderBy(['date' => SORT_DESC])->all();
        // print Schedule::find()->andFilterwhere(['provider_id' => $providerId ])->andWhere(['status' => 1])->andWhere( 'date is not null' )
        // ->createCommand()->getRawSql();
        foreach($recurringData as $rschedule){

            $date = new DateTime($rschedule->date); $stDate= new DateTime($startDay);
            $until = $rschedule->follow_contract_dates = 1 ? new DateTime($rschedule->contract->end_date) : new DateTime($rschedule->expiry_date);
            $interval = new DateInterval('P'.($rschedule->recurrence_interval+1).'W'); // new DateInterval('P' . $row->interval . 'W');
            // print "<br />foreach:";print $until->format('Y-m-d H:i:s');
            
            if($rschedule->instructions != null){   $interval = $stDate->diff(new DateTime($endDay))->format('%d');
                $rschedule->instructions = str_replace('1st', 'first', $rschedule->instructions);$rschedule->instructions = str_replace('2nd', 'second', $rschedule->instructions);$rschedule->instructions = str_replace('3rd', 'third', $rschedule->instructions);$rschedule->instructions = str_replace('4th', 'fourth', $rschedule->instructions); $rschedule->instructions = str_replace('5th', 'fifth', $rschedule->instructions);
               if($interval >= 5) { $dt = $rschedule->instructions." of ".date('F Y', strtotime($startDay ." 1 month") ) ; } else $dt = $rschedule->instructions." of ".date('F', strtotime($startDay) ) ; 
                try{$date = new DateTime($dt);
                // if ($date >= $stDate ) {
                   $this->events[] = ['title' =>"Recurring Event: ".$rschedule->title, 'id'=>$rschedule->id, 'color' => 'purple', 
                   'start'=>$date->format('Y-m-d').'T'.($rschedule->start_time), 'end'=>$date->format('Y-m-d').'T'.($rschedule->end_time), 'url' => "/time-track/schedule/update?id=".$rschedule->id]; 
                // }
            }catch(\Exception $e){;}
                // continue;
            }
            // else if($rschedule->instructions == null){
            //     while ($date <= $until && $date <= new DateTime(Yii::$app->request->get('end'))) {//print "\n am in while ".$rschedule->id.">>".$date->format('Y-m-d H:i:s')." < ".Yii::$app->request->get('end');
            //         if ($date >= new DateTime($startDay) ) {
            //         $this->events[] = ['title' =>"Recurring Event: ".$rschedule->title, 'id'=>$rschedule->id, 'color' => 'purple', 
            //         'start'=>$date->format('Y-m-d').'T'.($rschedule->start_time), 'end'=>$date->format('Y-m-d').'T'.($rschedule->end_time), 'url' => "/time-track/schedule/update?id=".$rschedule->id]; 
            //         }
            //         $date->add($interval); //print $date->format('Y-m-d H:i:s');
            //     }
            // }
                
        }
        
    }

    /**
     * Finds the Schedule model based eventss primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Schedule the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Schedule::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
