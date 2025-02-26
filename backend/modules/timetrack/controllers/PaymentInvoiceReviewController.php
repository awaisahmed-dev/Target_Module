<?php

namespace backend\modules\timetrack\controllers;
use Yii;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\search\ProviderSearch;

class PaymentInvoiceReviewController extends \yii\web\Controller
{
    public $freeAccess = true;
    public function actionIndex()
    {

        $query = Provider::find()->where(['status' => 1]);
        $searchModel = new ProviderSearch();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        

// returns an array of Provider objects
// $providers = $provider->getModels();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

}   
