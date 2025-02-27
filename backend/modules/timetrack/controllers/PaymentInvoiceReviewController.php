<?php

namespace backend\modules\timetrack\controllers;
use Yii;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\search\ProviderSearch;
use backend\modules\timetrack\models\search\ClientSearch;

class PaymentInvoiceReviewController extends \yii\web\Controller
{
    public $freeAccess = true;
    public function actionIndex()
    {
        $searchModel = new ProviderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // set dataprovide length to 100
        $dataProvider->pagination->pageSize = 100;

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionInvoiceReview()
    {
        $searchModel = new ClientSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // set dataprovide length to 100
        $dataProvider->pagination->pageSize = 100;

        return $this->render('invoice-review', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

}   
