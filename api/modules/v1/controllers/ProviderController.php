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
            'query' => Provider::find(),
            'pagination' => false,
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
}
