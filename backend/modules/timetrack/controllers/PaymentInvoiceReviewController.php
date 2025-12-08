<?php

namespace backend\modules\timetrack\controllers;
use Yii;
use yii\data\ActiveDataProvider;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\search\ProviderSearch;
use backend\modules\timetrack\models\search\ClientSearch;
use backend\modules\timetrack\models\PaymentCalculation;

class PaymentInvoiceReviewController extends \yii\web\Controller
{
    use PaymentCalculation;
    // public $freeAccess = true;
    public function actionIndex($process = NULL)
    {
        $searchModel = new ProviderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // set dataprovide length to 100
        $dataProvider->pagination->pageSize = 100;
        $dataProvider->query->andWhere(['status' => 1]);

        if($process and $process== 1){ 
            Yii::$app->session->setFlash('success', 'Provider Payments Processed successfully.');

            $this->process();

        }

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
        $dataProvider->query->andWhere(['status' => 1]);

        return $this->render('invoice-review', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

}   
