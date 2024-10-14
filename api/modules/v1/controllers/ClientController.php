<?php

namespace api\modules\v1\controllers;

use api\modules\v1\resources\Client;
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;
use yii\rest\IndexAction;
use yii\rest\ViewAction;
use yii\web\HttpException;

class ClientController extends ActiveController
{
    public $modelClass = 'api\modules\v1\resources\Client';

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
            'query' => Client::find()
        ]);
    }

    public function findModel($id)
    {
        $model = Client::findOne($id);
        if (!$model) {
            throw new HttpException(404, 'Client not found.');
        }
        return $model;
    }
}
