<?php

namespace backend\controllers;

use backend\modules\issuetracker\models\IssueTracker;
use common\commands\SendEmailCommand;
use yii\helpers\Url;
use Yii;

/**
 * Site controller
 */
class SiteController extends \yii\web\Controller
{
    public $freeAccess = true;
    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionTestEmail($target){
		if ($target == 786){
			print Yii::$app->params['robotEmail'];
			// Yii::$app->commandBus->handle(new SendEmailCommand([
			// 			'mailer' =>'mailer',
			// 			'subject' => Yii::t('frontend', 'PMPI Time Track Notification'),
			// 			'body' => 'This email will be sent to Jawwad Ahmed',
			// 			'to' => ['jawwad.software@gmail.com'=> 'Jawwad Ahmed'],
			// 			'from' => [Yii::$app->params['robotEmail'] => 'PMPI Time Track' ],
			// 			'params' => [
			// 				'url' => Url::to(['/studentms/application-detail/view/', 'id' => 'someid', 'ten'=>54], true),
			// 				//'model' => $model
			// 			]
			// 		]));

            return $this->render('ticket-created',['ticket' => IssueTracker::findOne(14)]);

            try{                  
            Yii::$app->commandBus->handle(new SendEmailCommand([
					//'mailer' =>'mailer_student_portal',
                    'subject' => Yii::t('frontend', 'PMPI Time Track Notification | NEW ticket created'),
                    'view' => 'ticket-created',
                    'to' => ['jawwad.software@gmail.com'=> 'Jawwad Ahmed'],
                    'from' => [Yii::$app->params['robotEmail'] => 'PMPI Time Track' ],
                    'params' => [ 'ticket' => IssueTracker::findOne(14),
                        'url' => Url::to(['/studentms/application-detail/view/', 'id' => base64_encode($model->application_id."---".$model->email), 'ten'=>54], true),
                        'model' => $model
                    ]
                ]));
           }catch(\Exception $e){;}
		}		
	}

    public function beforeAction($action)
    {
        $this->layout = Yii::$app->user->isGuest || !Yii::$app->user->can('loginToBackend') ? 'base' : 'common';

        return parent::beforeAction($action);
    }
}
