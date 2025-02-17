<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Credentials;
use backend\modules\timetrack\models\search\CredentialsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\State;
use yii\helpers\Html;

/**
 * CredentialsController implements the CRUD actions for Credentials model.
 */
class CredentialsController extends Controller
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
     * Lists all Credentials models.
     * @return mixed
     */
    public function actionIndex()
{
    $searchModel = new CredentialsSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

    
    

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}


    /**
     * Displays a single Credentials model.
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
     * Creates a new Credentials model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Credentials();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        if(Yii::$app->request->get('provider_id')) {
            $model->provider_id = Yii::$app->request->get('provider_id');
        }
        return $this->render('create', [
            'model' => $model,
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
        ]);
    }

    /**
     * Updates an existing Credentials model.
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
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
        ]);
    }

    /**
     * Deletes an existing Credentials model.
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
     * Finds the Credentials model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Credentials the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Credentials::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    
}
