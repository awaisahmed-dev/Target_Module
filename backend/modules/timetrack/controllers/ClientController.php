<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\search\ClientSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ClientController implements the CRUD actions for Client model.
 */
class ClientController extends Controller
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
     * Lists all Client models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ClientSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Client model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $contracts = $model->contracts;
    $schedules = $model->getSchedules()->andWhere(['status' => 1])->all();
    $locations = $model->getLocations()->andWhere(['status' => 1])->all(); // Fetch related locations
    $invoices = $model->invoices; 

        return $this->render('view', [
            
            'model' => $this->findModel($id),
            'contracts' => $contracts,
        'schedules' => $schedules,
        'locations' => $locations,
        'invoices' => $invoices,
        ]);
    }

    /**
     * Creates a new Client model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Client();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Client model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if($model->load(Yii::$app->request->post()) && $model->status == 0 && ($model->getContracts()->andWhere(['status' => 1])->exists() || $model->getSchedules()->andWhere(['status' => 1])->exists())) $model->addError('status', 'Client with active contracts/schedules cannot be in activated. Please disable all active associated schedules and contracts before in active this client.');
        else if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * In Activate an existing Client Schedules.
     * If successful, the browser will be redirected to the 'view' page. /in-active-schedules?id=7
     * @param integer $id
     * @return mixed
     */
    public function actionInActiveSchedules($id)
    { 
        $this->findModel($id)->inActiveSchedules();

        return $this->redirect(['view', 'id' => $id]);
    }
    /**
     * In Activate an existing Client Schedules.
     * If successful, the browser will be redirected to the 'view' page. /in-active-schedules?id=7
     * @param integer $id
     * @return mixed
     */
    public function actionInActiveClientChilds($id, $child)
    { 
        if($child == 'contracts')   $this->findModel($id)->inActiveContracts();
        if($child == 'locations')   $this->findModel($id)->inActiveLocations();

        Yii::$app->session->setFlash('alert', [
                'body' => \Yii::t('backend', 'Client associated records have been successfully disabled'),
                'options' => ['class' => 'alert-success'],
            ]);

        return $this->redirect(['view', 'id' => $id]);
    }
    public function actionActivateClientChilds($id, $child)
    { 
        if($child == 'locations')   $this->findModel($id)->ActivateChilds();

        Yii::$app->session->setFlash('alert', [
                'body' => \Yii::t('backend', 'Client associated records have been successfully activated'),
                'options' => ['class' => 'alert-success'],
            ]);

        return $this->redirect(['view', 'id' => $id]);
    }

    /**
     * Deletes an existing Client model.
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
     * Finds the Client model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Client the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Client::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
