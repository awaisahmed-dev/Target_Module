<?php

namespace api\modules\v1\controllers;

use api\modules\v1\resources\Provider;
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;
use yii\rest\IndexAction;
use yii\rest\ViewAction;
use yii\web\HttpException;

class ProviderController extends ActiveController
{
    public $modelClass = 'api\modules\v1\resources\Provider';

    public function actions()
    {
        return [
            'index' => [
                'class' => IndexAction::class,
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => [$this, 'prepareDataProvider']
            ],
            'view' => [
                'class' => ViewAction::class,
                'modelClass' => $this->modelClass,
                'findModel' => [$this, 'findModel']
            ]
        ];
    }

    public function prepareDataProvider()
    {
        return new ActiveDataProvider([
            'query' => Provider::find()
        ]);
    }

    public function findModel($id)
    {
        $model = Provider::findOne($id);
        if (!$model) {
            throw new HttpException(404, 'Provider not found.');
        }
        return $model;
    }

    public function beforeAction($action)
{
    $allowedOrigins = [
        'http://backend_timetrack.local', 'http://backend.time-tracking-app.local',
        'https://apitt.pmpimed.com'
    ];

    $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

    if (in_array($origin, $allowedOrigins)) {
        header("Access-Control-Allow-Origin: $origin");
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
    }

    if (\Yii::$app->request->isOptions) {
        \Yii::$app->response->statusCode = 200;
        return false;
    }

    return parent::beforeAction($action);
}


}

