<?php

namespace backend\modules\timetrack\controllers;

use Yii;

use backend\modules\timetrack\models\MultipleScheduleTrait;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\TimeEntry;
use backend\modules\timetrack\models\ServiceFeedback;
use backend\modules\timetrack\models\search\ServiceFeedbackSearch;
use backend\models\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;


/**
 * ServiceFeedbackController implements the CRUD actions for ServiceFeedback model.
 */
class ServiceFeedbackController extends Controller
{
    use MultipleScheduleTrait;
    public $thisSchedules;
    public $freeAccessActions = ['create-multiple', 'report'];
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
    public function actionIndex()
    {
        $searchModel = new ServiceFeedbackSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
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
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
        ]);
    }

    public function actionCreateMultiple()
    {
        $model = new ServiceFeedback();

        if ($model->load(Yii::$app->request->post()) ) {
           
            $modelsFeedcacks = Model::createMultiple(ServiceFeedback::classname());
        
            Model::loadMultiple($modelsFeedcacks, Yii::$app->request->post());

            // validate all models
            $valid = Model::validateMultiple($modelsFeedcacks);
            
            if ($valid) { 
                $transaction = \Yii::$app->db->beginTransaction();
                try { $successCount = 0;
//                    if ($flag = $model->save(false)) {
                        foreach ($modelsFeedcacks as $key => $thisModel) {
                            // $thisModel->provider_id = Yii::$app->user->id;
                            if($thisModel->scheduled_patients > 0 and $thisModel->follow_up > 0){
                                $successCount++;
                                if (! ($flag = $thisModel->save(false))) {
                                        
                                        $transaction->rollBack();
                                        break;
                                    }
                            }
                        }
//                    }
                    if ($flag) {
                        $transaction->commit();   
                        // Set flash message
                        Yii::$app->session->setFlash('success', $successCount.' Feedback(s) created successfully.');
                        return $this->redirect(['create-multiple']);
                    }
                } catch (Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('warning', 'There are some errors in your form. Please correct them and try again.');
                }
            } 
           
            
        }
        $this->loadMultipleSchedules(Yii::$app->request->get('schedule_month'), Yii::$app->request->get('schedule_year')); // This will load schedules in thisSchedules
        return $this->render('create-multiple', [
            'model' => $model,
            'contracts' => Contract::find()->getContractsList()->all(),
            'providers' => Provider::find()->active()->all(),
            'schedules' => $this->thisSchedules,
            'modelsFeedcacks' => (empty($modelsFeedcacks)) ? [new ServiceFeedback, new ServiceFeedback, new ServiceFeedback] : $modelsFeedcacks
        ]);
    }

    /**
     * Updates an existing ServiceFeedback model.
     * If update is successful, the browser will be redirected to the 'view' page.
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
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
        ]);
    }

    /**
     * Deletes an existing ServiceFeedback model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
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
     * If the model is not found, a 404 HTTP exception will be thrown.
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
