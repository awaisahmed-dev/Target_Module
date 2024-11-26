<?php

namespace api\modules\v1\controllers;

use api\modules\v1\resources\Client; // Ensure this points to your Client resource
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;
use yii\rest\IndexAction;
use yii\rest\ViewAction;
use yii\rest\OptionsAction;
use yii\web\HttpException;

use common\models\User;
use frontend\modules\api\v1\resources\User as UserResource;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

/**
 * ClientController handles the CRUD operations for Client resources.
 */
class ClientController extends ActiveController
{
    /**
     * @var string
     */
    public $modelClass = 'api\modules\v1\resources\Client';
    public function behaviors()
    {  return \yii\helpers\ArrayHelper::merge(parent::behaviors(), [
        'authenticator' => [
            'class' => CompositeAuth::className(),
            'authMethods' => [
                // [
                //     'class' => HttpBasicAuth::className(),
                // ],
                // [
                //     'class' => QueryParamAuth::className(),
                    
                // ],
                [
                    'class' => HttpBearerAuth::className(),
                ]
            ]
        ],
       
                    // HttpBearerAuth::className(),
                
            'corsFilter' => [
                'class' => \yii\filters\Cors::className(),
            ],
        ]);
    }

    /**
     * Define actions for the controller.
     *
     * @return array
     */
    public function actions()
    {
        return [
            'index' => [
                'class' => IndexAction::class,
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => [$this, 'prepareDataProvider'],
            ],
            'view' => [
                'class' => ViewAction::class,
                'modelClass' => $this->modelClass,
                'findModel' => [$this, 'findModel'],
            ],
            'options' => [
                'class' => OptionsAction::class,
            ],
        ];
    }

    /**
     * Prepare data provider for index action.
     *
     * @return ActiveDataProvider
     */
    public function prepareDataProvider()
    {
        return new ActiveDataProvider([
            'query' => Client::find(), 
            'pagination' => false,
        ]);
    }

    /**
     * Find a model by its ID.
     *
     * @param int $id
     * @return Client|null
     * @throws HttpException 
     */
    public function findModel($id)
    {
        $model = Client::findOne($id);
        if ($model === null) {
            throw new HttpException(404, 'The requested client does not exist.');
        }
        return $model;
    }

    /**
     * Handle CORS and other pre-processing before actions.
     *
     * @param \yii\base\Action $action
     * @return bool
     */
    public function beforeAction($action)

{
    $allowedOrigins = [
        'http://backend_timetrack.local','http://backend.time-tracking-app.local',
        'https://apitt.pmpimed.com','https://timetrack.pmpimed.com'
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