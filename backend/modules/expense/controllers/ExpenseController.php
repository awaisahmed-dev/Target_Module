<?php

namespace backend\modules\expense\controllers;

use Yii;
use backend\modules\expense\models\Expense;
use backend\modules\expense\models\search\ExpenseSearch;
use backend\modules\timetrack\models\Client;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\modules\timetrack\models\Contract;

/**
 * ExpenseController implements the CRUD actions for expense model.
 */
class ExpenseController extends Controller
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
     * Lists all expense models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single expense model.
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
     * Creates a new expense model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Expense();

        if ($model->load(Yii::$app->request->post())) {
            $this->mapContractToClient($model);
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'contracts' => $this->getActiveContracts(),
        ]);
    }

    /**
     * Updates an existing expense model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $this->mapContractToClient($model);
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'contracts' => $this->getActiveContracts(),
        ]);
    }

    /**
     * Deletes an existing expense model.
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
     * Finds the expense model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return expense the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Expense::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

    
    protected function mapContractToClient($model)
    {
        $contractId = Yii::$app->request->post('contract_id');
        if ($contractId && $contract = Contract::findOne($contractId)) {
            $model->client_id = $contract->client_id;
        } elseif (!$model->client_id) {
            $model->client_id = 1;
        }
    }
    protected function getActiveContracts()
    {
        return Contract::find()->active()->getContractsList()->orderBy(['title' => SORT_ASC])->all();
    }
}
