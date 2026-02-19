<?php

namespace backend\modules\general_options\controllers;

use api\modules\v1\resources\Client;
use api\modules\v1\resources\Provider;
use Yii;
use backend\modules\general_options\models\RateCard;
use backend\modules\general_options\models\search\RateCardSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RateCardController implements the CRUD actions for RateCard model.
 */
class RateCardController extends Controller
{
public $freeAccess=true;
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
     * Lists all RateCard models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RateCardSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single RateCard model.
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
     * Creates a new RateCard model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new RateCard();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if(Yii::$app->request->get('object_type') == 'client') $object = Client::find()->where(['id' => Yii::$app->request->get('objectid')])->one(); 
        if(Yii::$app->request->get('object_type') == 'provider')  $object = Provider::find()->where(['id' => Yii::$app->request->get('objectid')])->one(); 
        return $this->render('create', [
            'model' => $model,
             'object' => $object,
            'services' => \backend\modules\general_options\models\Service::find()->all(),
            'clients' => \backend\modules\timetrack\models\Client::find()->all(),
            'providers' => \backend\modules\timetrack\models\Provider::find()->all(),
        ]);
    }

    /**
     * Updates an existing RateCard model.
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
            'services' => \backend\modules\general_options\models\Service::find()->all(),
            'clients' => \backend\modules\timetrack\models\Client::find()->all(),
            'providers' => \backend\modules\timetrack\models\Provider::find()->all(),
        ]);
    }

    /**
     * Deletes an existing RateCard model.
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
     * Finds the RateCard model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return RateCard the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = RateCard::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
