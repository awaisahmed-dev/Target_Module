<?php

namespace backend\controllers;

use backend\models\search\TimelineEventSearch;
use webvimark\components\AdminDefaultController;
use Yii;
use yii\web\Controller;

/**
 * Application timeline controller
 */
class TimelineEventController extends AdminDefaultController
{
    public $layout = 'common';

    /**
     * Lists all TimelineEvent models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->role == 'provider' and  !\webvimark\modules\UserManagement\models\UserVisitLog::find()->where(['user_id' => Yii::$app->user->id])->count() <= 1 and   !str_contains( Yii::$app->user->profile->information, 'Changed Password:') ) 
           {
            // Set Falsh messae and guide user to set new password
              Yii::$app->session->setFlash('alert', [
                'body' => \Yii::t('backend', 'Please set new password and keep it safe!'),
                'options' => ['class' => 'alert-info'],
            ]);
             return $this->redirect('/sign-in/account?force_password_change=1');
        }
        $user = Yii::$app->user->identity;
        $searchModel = new TimelineEventSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort = [
            'defaultOrder' => ['created_at' => SORT_DESC]
        ];

        return $this->render('index', [
           
            'auth_key' => $user ? $user->auth_key : null,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider, 
        ]);
    }
}
