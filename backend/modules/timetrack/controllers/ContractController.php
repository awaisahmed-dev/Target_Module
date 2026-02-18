<?php

namespace backend\modules\timetrack\controllers;

use backend\modules\general_options\models\RateCard;
use Yii;
use backend\modules\general_options\models\Service;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\PaymentCalculation;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\search\ContractSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ContractController implements the CRUD actions for Contract model.
 */
class ContractController extends Controller
{
    use PaymentCalculation;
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
     * Lists all Contract models.
     * @return mixed
     */
    public function actionIndex($process=Null)
    {
        $searchModel = new ContractSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // $dataProvider->query->where(['provider_id' => Yii::$app->user->provider->id]);
        $dataProvider->query->getContractsList();

        if($process and $process= 1){ 
            Yii::$app->session->setFlash('success', 'Contracts Payments Processed successfully.');

            $this->processContracts();

        }
        //Set Flash message 
        if(Yii::$app->request->get('selectcontract')) {Yii::$app->session->setFlash('info', 'Please navigate to any contract, Add schedule.');}

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Contract model.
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
     * Creates a new Contract model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Contract();
        if ($model->load(Yii::$app->request->post())) {
            // Fetch the selected client after loading form data
            $client = Client::findOne($model->client_id);
            $provider = Provider::findOne($model->provider_id);
            
            // Check if the client exists and assign client charges based on type
            if ($client !== null and $model->client_charges == null) {
                if ($model->type_client_contract == 0) {
                    $model->client_charges = $client->per_hour_charge;
                } elseif ($model->type_client_contract == 1) {
                    $model->client_charges = $client->per_pt;
                } elseif ($model->type_client_contract == 2) {
                    $model->client_charges = $client->fix_charge;
                } elseif ($model->type_client_contract == 4) {
                    $model->client_charges = $client->monthly_charge;
                }
            }

            if ($provider !== null) {
                if ($model->type == 0) {
                    $model->provider_fee = $provider->per_hour_fee;
                } elseif ($model->type == 1) {
                    $model->provider_fee = $provider->per_occurence_follow_up_fee;
                }
               
            }
    
           
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
    
        return $this->render('create', [
            'model' => $model,
            'services' => Service::find()->where(['status' => Service::STATUS_ACTIVE])->all(),
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            'rateCards' => RateCard::find()->where(['status' => RateCard::STATUS_ACTIVE])->all(),
            'types' => Contract::TYPES,
            'currencies' => Contract::CURRENCIES,
        ]);
    }

    /**
     * Updates an existing Contract model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // Fetch the client based on the selected client_id
            $client = Client::findOne($model->client_id);
            $provider = Provider::findOne($model->provider_id);
    
            // Check if the client exists and set the client charges based on type
            if ($client !== null and $model->client_charges == null) {
                if ($model->type == 0) {
                    $model->client_charges = $client->per_hour_charge;
                } elseif ($model->type == 1) {
                    $model->client_charges = $client->per_pt;
                } elseif ($model->type == 2) {
                    $model->client_charges = $client->fix_charge;
                }
                elseif ($model->type == 4) {
                    $model->client_charges = $client->monthly_charge;
                }
            }
            if ($provider !== null and $model->provider_fee == null) {
                if ($model->type == 0) {
                    $model->provider_fee = $provider->per_hour_fee;
                } elseif ($model->type == 1 ) {
                    $model->provider_fee = $provider->per_occurence_follow_up_fee;
                }
                elseif ($model->type == 2) {
                    $model->provider_fee = $provider->per_day_fee;
                }
               
            }
    
           
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('update', [
            'model' => $model,
            'services' => Service::find()->where(['status' => Service::STATUS_ACTIVE])->all(),
            'clients' => Client::find()->where(['status' => Client::STATUS_ACTIVE])->all(),
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            'rateCards' => RateCard::find()->where(['status' => RateCard::STATUS_ACTIVE])->all(),
            'types' => Contract::TYPES, 'currencies' => Contract::CURRENCIES
        ]);
    }

    /**
     * Deletes an existing Contract model.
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
     * Finds the Contract model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Contract the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Contract::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
