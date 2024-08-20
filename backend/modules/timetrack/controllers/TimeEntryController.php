<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\search\TimeEntrySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TimeEntryController implements the CRUD actions for TimeEntry model.
 */
class TimeEntryController extends Controller
{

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
}
