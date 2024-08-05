<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\search\ScheduleSearch;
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
        
        $view = ($calendar == 1 )? 'calendar' : 'index';
        if($calendar == 1 && $events == 1){
            // return $this->asJson($array);
            Yii::$app->response->format = Response::FORMAT_JSON;
            $eventsData = $this->formatEvents($dataProvider);
            return $eventsData;

        }
        return $this->render($view, [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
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
            $model->title = "For: ".$contract->client->title;
            $model->client_id = $contract->client_id ;
            $model->provider_id = $contract->provider_id ;

            
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            'contracts' => Contract::find()->where(['status' => Contract::STATUS_ACTIVE])->all(),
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
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            'contracts' => Contract::find()->where(['status' => Contract::STATUS_ACTIVE])->all(),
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

    public function formatEvents($dataProvider){

        $events = [];
        foreach ($dataProvider->models as $key=> $model) {
            $events[$key]['title'] = $model->title. " - ".$model->client->title;
            $events[$key]['start'] = date('Y-m-d', strtotime("this ". Schedule::WEEKDAYS[$model->day_of_week])). "T". $model->start_time;//strtotime("this ". $model->day_of_week);//. $model->start_time;
            $events[$key]['end'] = date('Y-m-d', strtotime("this ". Schedule::WEEKDAYS[$model->day_of_week])). "T". $model->end_time;//strtotime("this ". $model->day_of_week);//. $model->start_time;
            $events[$key]['id'] = $model->id;
            $events[$key]['url'] = "/time-track/time-entry/create?schedule_id=".$model->id;
            
        }
        return $events;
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
