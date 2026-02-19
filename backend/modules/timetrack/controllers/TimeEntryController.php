<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\MultipleScheduleTrait;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\PaymentCalculation;    
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\search\TimeEntrySearch;
use backend\models\Model;
use phpDocumentor\Reflection\Types\Null_;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use webvimark\components\AdminDefaultController;
/**
 * TimeEntryController implements the CRUD actions for TimeEntry model.
 */
class TimeEntryController extends AdminDefaultController
{
    use MultipleScheduleTrait; use PaymentCalculation;
    // public $freeAccessActions = ['create-multiple', 'report', 'grid-page-size'];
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
    public function actionIndex($approval = NULL)
    {
        $searchModel = new TimeEntrySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if(Yii::$app->request->get('TimeEntrySearch')['provider_id'] != null){
            $provider = Provider::findOne(Yii::$app->request->get('TimeEntrySearch')['provider_id']);
            if($approval and $approval= 1){ 
                Yii::$app->session->setFlash('success', 'Provider Approval Processed successfully.');
    
                $this->approveTimeEntries($provider->id);
    
            }
        }
        if(Yii::$app->request->get('TimeEntrySearch')['client_id'] != null){
            $client = Client::findOne(Yii::$app->request->get('TimeEntrySearch')['client_id']);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'provider' => $provider,
            'client' => $client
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
        // load contract from selected contract in non scheduled time entries
        if( $model->load(Yii::$app->request->post()) and $model->contract_id){  $thisContract = Contract::findOne($model->contract_id);}

        if($schedule_id){ $thisSchedule = Schedule::findOne($schedule_id);
            $thisContract =  $thisSchedule->contract;   
        }
        
            if( $schedule_id or $thisContract instanceof Contract){

                $model->title = "At: ".$thisContract->client->title; 
                
                $model->contract_id =  $thisContract->id;
                $model->provider_id = $thisContract->provider_id; // == Yii::$app->user->provider->id ;
                $model->provider_fee = $thisContract->providerRateCard ? $thisContract->providerRateCard->amount :$thisContract->provider_fee ;
                $model->client_id = $thisContract->client_id ;
                $model->client_charge = $thisContract->clientRateCard ? $thisContract->clientRateCard->amount :$thisContract->client_charges ;//die;

                if($schedule_id){ 
                    // $model->start_time = date('Y-m-d', strtotime("this ". Schedule::WEEKDAYS[$thisSchedule->day_of_week])). "T". $thisSchedule->start_time; 
                    // $model->end_time = date('Y-m-d', strtotime("this ". Schedule::WEEKDAYS[$thisSchedule->day_of_week])). "T". $thisSchedule->end_time; 
                    $model->start_time = $schedule_start; 
                    $model->end_time = $schedule_end; 
                    $model->duration = $model->getDifferenceHours($schedule_start, $schedule_end)[0];
                    $model->schedule_id = $schedule_id;
                    $model->location_id = $thisSchedule->location_id;
                    // Add here differerence in minutes to load in form $model->getDifferenceHours($schedule_start, $schedule_end)[1];
                }
            }
            if(!$schedule_id){$model->scenario = TimeEntry::SCENARIO_NON_SCHEDULED;}// This validates contract and location selectio for non scheduled time entries
        
        if ( Yii::$app->request->post() && $model->save()) { //$model->load(Yii::$app->request->post()) &&
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
            'contracts' => Yii::$app->user->role == 'provider'?  Contract::find()->getProviderContracts()->orderBy(['title' => SORT_ASC])->all(): Contract::find()->active()->orderBy(['title' => SORT_ASC])->all(),
            'locations' => Yii::$app->user->role == 'provider'?  Location::find()->getProviderContractsLocations()->orderBy(['name' => SORT_ASC])->all(): Location::find()->orderBy(['name' => SORT_ASC])->active()->all(),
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
                try { $successCount = 0;
//                    if ($flag = $model->save(false)) {
                        foreach ($modelsEntries as $key => $thisModel) {
                            // $thisModel->provider_id = Yii::$app->user->id;
                            $isExist = TimeEntry::findOne(["start_time"=>$thisModel->start_time, "contract_id"=>$thisModel->contract_id]);
                            if(!$isExist and ((($thisModel->contract->type == 0 or $thisModel->contract->type == 2) and $thisModel->details != 'removed' and (int) $thisModel->duration >= 0) or $thisModel->count > 0)){ 
                                
                                $successCount++;
                                if (! ($flag = $thisModel->save(false))) {
                                    $transaction->rollBack();
                                    break;
                                }
                            }
                        }
//                    }
                    if ($flag) {
                        $transaction->commit();   
                        // Set flash message
                        Yii::$app->session->setFlash('success', $successCount.' Time Entries created successfully.');
                        $addToTimelineCommand = new \common\commands\AddToTimelineCommand([
                            'category' => 'time-entry',
                            'parent_id' => Yii::$app->user->organization->id,
                            'event' => 'processed-scheduled-time-entry',
                            'data' => [
                                'id' => $this->owner->id,
                                'content' => $successCount.' Time Entries created successfully for provider:'.$modelsEntries[0]->provider->title,
                                'url' => "/time-track/time-entry/"
                            ]
                        ]);
                        Yii::$app->commandBus->handle($addToTimelineCommand);
                        // return $this->redirect(['create-multiple']);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                }
            } 
           
            
        }
        $this->loadMultipleSchedules(Yii::$app->request->get('schedule_month'), Yii::$app->request->get('schedule_year')); // This will load schedules in thisSchedules
        if( is_array($this->thisSchedules) ) { 
            usort($this->thisSchedules, function($a, $b) {
             return strtotime($a['start']) - strtotime($b['start']);
            }); // Added to sort the array with start
        }

        // print_r($this->thisSchedules); die;
        return $this->render('create-multiple', [
            'model' => $model,
            'contracts' => Contract::find()->getContractsList()->active()->orderBy(['title' => SORT_ASC])->all(),
            'providers' => Provider::find()->active()->orderBy(['title' => SORT_ASC])->all(),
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
            'contracts' => Contract::find()->getContractsList()->active()->orderBy(['title' => SORT_ASC])->all()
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

        
}
