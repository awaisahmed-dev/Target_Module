<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\MultipleScheduleTrait;
use backend\modules\timetrack\models\Provider;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\ServiceFeedback;
use backend\modules\timetrack\models\search\ServiceFeedbackSearch;
use backend\models\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use webvimark\components\AdminDefaultController;

/**
 * ServiceFeedbackController implements the CRUD actions for ServiceFeedback model.
 */
class ServiceFeedbackController extends AdminDefaultController
{
    use MultipleScheduleTrait;
    public $thisSchedules;
    // public $freeAccessActions = ['create-multiple', 'report', 'grid-page-size'];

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
     * Lists all ServiceFeedback models.
     * @return mixed
     */
    public function actionIndex($approval = NULL)
    {
        $searchModel = new ServiceFeedbackSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if(Yii::$app->request->get('ServiceFeedbackSearch')['provider_id'] != null){
            $provider = Provider::findOne(Yii::$app->request->get('ServiceFeedbackSearch')['provider_id']);
            
        }
        if(Yii::$app->request->get('ServiceFeedbackSearch')['location_id'] != null){
            $client = Location::findOne(Yii::$app->request->get('ServiceFeedbackSearch')['location_id']);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'provider' => $provider,
            'client' => $client
        ]);
    }
    

    /**
     * Displays a single ServiceFeedback model.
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
     * Creates a new ServiceFeedback model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new ServiceFeedback();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->orderBy(['title' => SORT_ASC])->all(),
            'locations' => Location::find()->where(['status' => Provider::STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    public function actionCreateMultiple()
    {
        $model = new ServiceFeedback();

        if ($model->load(Yii::$app->request->post())) {
            $modelsFeedcacks = Model::createMultiple(ServiceFeedback::classname());
            Model::loadMultiple($modelsFeedcacks, Yii::$app->request->post());

            // Validate all models
            $valid = Model::validateMultiple($modelsFeedcacks);
            
            if ($valid) { 
                $transaction = \Yii::$app->db->beginTransaction();
                try {
                    $successCount = 0;
                    foreach ($modelsFeedcacks as $key => $thisModel) {
                        if ($thisModel->scheduled_patients > 0 or $thisModel->new_patients > 0 ) { // removed && $thisModel->follow_up > 0 as requested by business
                            $successCount++;
                            if (!($flag = $thisModel->save(false))) {
                                $transaction->rollBack();
                                break;
                            }
                        }
                    }

                    if ($flag) {
                        $transaction->commit();   
                        Yii::$app->session->setFlash('success', $successCount.' Feedback(s) created successfully.');

                        $addToTimelineCommand = new \common\commands\AddToTimelineCommand([
                            'category' => 'service-feedback',
                            'parent_id' => Yii::$app->user->organization->id,
                            'event' => 'created-multiple-feedback',
                            'data' => [
                                'id' => $this->owner->id,
                                'content' => $successCount.' Service Feedback created successfully for provider:'.$modelsFeedcacks[0]->provider->title,
                                'url' => "/time-track/service-feedback/"
                            ]
                        ]);
                        Yii::$app->commandBus->handle($addToTimelineCommand);

                        // return $this->redirect(['create-multiple']);
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('warning', 'There are some errors in your form. Please correct them and try again.');
                }
            } 
        }

        $this->loadMultipleSchedules(Yii::$app->request->get('schedule_month'), Yii::$app->request->get('schedule_year'), existingSchedules: 'ServiceFeedback');
        if( is_array($this->thisSchedules) ) { 
            usort($this->thisSchedules, function($a, $b) {
             return strtotime($a['start']) - strtotime($b['start']);
            }); // Added to sort the array with start
        }
        return $this->render('create-multiple', [
            'model' => $model,
            'contracts' => Contract::find()->getContractsList()->active()->orderBy(['title' => SORT_ASC])->all(),
            'providers' => Provider::find()->active()->orderBy(['title' => SORT_ASC])->all(),
            'schedules' => $this->thisSchedules,
            'modelsFeedcacks' => (empty($modelsFeedcacks)) ? [new ServiceFeedback, new ServiceFeedback, new ServiceFeedback] : $modelsFeedcacks
        ]);
    }

    /**
     * Updates an existing ServiceFeedback model.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('update', [
            'model' => $model,
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->orderBy(['title' => SORT_ASC])->all(),
            'locations' => Location::find()->where(['status' => Provider::STATUS_ACTIVE])->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    /**
     * Deletes an existing ServiceFeedback model.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Finds the ServiceFeedback model based on its primary key value.
     * @param integer $id
     * @return ServiceFeedback the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ServiceFeedback::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}