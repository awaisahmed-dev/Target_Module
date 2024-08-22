<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\search\TimeEntrySearch;
use backend\models\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TimeEntryController implements the CRUD actions for TimeEntry model.
 */
class TimeEntryController extends Controller
{
    public $freeAccessActions = ['create-multiple', 'report'];
    public $thisSchedules;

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
     * Lists all TimeEntry models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TimeEntrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TimeEntry model.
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
     * Creates a new TimeEntry model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($schedule_id = null, $schedule_start = null, $schedule_end = null)
    {
        $model = new TimeEntry();
        
        $contracts = Contract::find()->getProviderContracts()->all();
        if(count($contracts) ==1){ $thisContract = $contracts[0];}

        if($schedule_id){ $thisSchedule = Schedule::findOne($schedule_id);
            $thisContract =  $thisSchedule->contract;   
        }
        
            if(count($contracts) ==1 or $schedule_id){

                $model->title = "At: ".$thisContract->client->title; 
                
                $model->contract_id =  $thisContract->id;
                $model->provider_id = $thisContract->provider_id; // == Yii::$app->user->provider->id ;
                $model->provider_fee = $thisContract->provider_fee ;
                $model->client_id = $thisContract->client_id ;
                $model->client_charge = $thisContract->client_charges ;

                if($schedule_id){ 
                    // $model->start_time = date('Y-m-d', strtotime("this ". Schedule::WEEKDAYS[$thisSchedule->day_of_week])). "T". $thisSchedule->start_time; 
                    // $model->end_time = date('Y-m-d', strtotime("this ". Schedule::WEEKDAYS[$thisSchedule->day_of_week])). "T". $thisSchedule->end_time; 
                    $model->start_time = $schedule_start; 
                    $model->end_time = $schedule_end; 
                    $model->duration = $model->getDifferenceHours($schedule_start, $schedule_end)[0];
                    // Add here differerence in minutes to load in form $model->getDifferenceHours($schedule_start, $schedule_end)[1];
                }
            }
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
            'contracts' => Yii::$app->user->role == 'provider'?  Contract::find()->getProviderContracts()->all(): Contract::find()->active()->all(),
        ]);
    }

    /**
     * Creates a new TimeEntry model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreateMultiple()
    {
        $model = new TimeEntry();

        if ($model->load(Yii::$app->request->post()) ) {
            //  $this->createMultipleRelations();
            $modelsEntries = Model::createMultiple(TimeEntry::classname());
        
            Model::loadMultiple($modelsEntries, Yii::$app->request->post());

            // validate all models
            $valid = Model::validateMultiple($modelsEntries);
            
            if ($valid) { 
                $transaction = \Yii::$app->db->beginTransaction();
                try { 
//                    if ($flag = $model->save(false)) {
                        foreach ($modelsEntries as $key => $thisModel) {
                            // $thisModel->provider_id = Yii::$app->user->id;
                           if (! ($flag = $thisModel->save(false))) {
                                
                                $transaction->rollBack();
                                break;
                            }
                        }
//                    }
                    if ($flag) {
                        $transaction->commit();   
                        // Set flash message
                        Yii::$app->session->setFlash('success', count($modelsEntries).' Time Entries created successfully.');
                        return $this->redirect(['create-multiple']);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            } 
           
            
        }
        $this->loadMultipleSchedules(); // This will load schedules in thisSchedules
        return $this->render('create-multiple', [
            'model' => $model,
            'contracts' => Contract::find()->getContractsList()->all(),
            'providers' => Provider::find()->active()->all(),
            'schedules' => $this->thisSchedules,
            'modelsEntries' => (empty($modelsEntries)) ? [new TimeEntry, new TimeEntry, new TimeEntry] : $modelsEntries
        ]);
    }

    /**
     * Updates an existing TimeEntry model.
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
            'contracts' => Contract::find()->getProviderContracts()->all()
        ]);
    }

    /**
     * Deletes an existing TimeEntry model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TimeEntry model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return TimeEntry the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TimeEntry::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function createMultipleRelations() {
        
        $models = Model::createMultiple(TimeEntry::classname());
        
            Model::loadMultiple($models, Yii::$app->request->post());
            // print count(Yii::$app->request->post('TimeEntry'));
			// var_dump(Yii::$app->request->post('TimeEntry')[0]); //die;
			// var_dump($models[0]); //die;
            // ajax validation
//            if (Yii::$app->request->isAjax) {
//                Yii::$app->response->format = Response::FORMAT_JSON;
//                return ArrayHelper::merge(
//                    ActiveForm::validateMultiple($models),
//                    ActiveForm::validate($model)
//                );
//            }
            // validate all models
            $valid = Model::validateMultiple($models);
            // print "Going to valid ";
            if ($valid) {  print "I am valid ";
                $transaction = \Yii::$app->db->beginTransaction();
                try { 
//                    if ($flag = $model->save(false)) {
                        foreach ($models as $thisModel) {
                            // $thisModel->provider_id = Yii::$app->user->id;
                           if (! ($flag = $thisModel->save(false))) {
                                
                                $transaction->rollBack();
                                break;
                            }
                            print_r($thisModel->getErrors());
                        }
//                    }
                    if ($flag) {
                        $transaction->commit();   
                        return true;
//                        return $this->redirect(['view', 'id' => $model->application_id, 'print' => '-now']);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            } 
            return $models;
        }

        public function loadMultipleSchedules(){ 

            
            $startDay = date('Y-m-01');
            $endDay = date('Y-m-31');
            $thisSchedules = [];
            //for loop through startdate and enddate to get all the days in between
            for($start = new \DateTime($startDay); $start < new \DateTime($endDay); $start->modify('+1 day')){
               
                  $this->loadTodayEvents( $start->format('Y-m-d')); 
                 
                
            }
        }
    
        function loadTodayEvents( $eventsDate){
           $dayOfWeek = date('w', strtotime($eventsDate)); 
           
           $event = [];
            $schedules = Schedule::find()->where(['status' => Schedule::STATUS_ACTIVE])
            ->andFilterWhere(['contract_id' => Yii::$app->request->get('schedule_contract')])
            ->all();
            foreach ($schedules as $key=> $model) { 
                if($model->day_of_week == $dayOfWeek){ 
                    $event['title'] = $this->generateTitle($model);
                    $event['id'] = $model->id;
                    $event['schedule'] = $model;
                    
                    $event['start'] = date('Y-m-d', strtotime( $eventsDate)). "T". $model->start_time;
                    $event['end'] = date('Y-m-d', strtotime( $eventsDate)). "T". $model->end_time;
                    $event['contract_id'] = $model->contract->id;
                    // $event['contract'] = $model->contract;
                    if( TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                                ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                                ->andWhere( [ 'provider_id' => $model->provider_id ] )
                                ->exists() ){
                        $timeEntry = TimeEntry::find()->where( [ '>=', 'start_time', $event['start'] ] )
                                ->andWhere( [ '<=', 'start_time', $event['end'] ] )
                                ->andWhere( [ 'provider_id' => $model->provider_id ] )->one();
                        $event['color'] = "SeaGreen";
                        $event['borderColor'] = "LimeGreen";
                        $event['url'] = "/time-track/time-entry/update?id=".$timeEntry->id;
                        // $event['timeEntry'] = $timeEntry;
                       
                    }
    
                    $this->thisSchedules[] = $event;
                }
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
}
