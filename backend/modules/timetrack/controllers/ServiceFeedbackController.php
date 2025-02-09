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
    $searchModel = new ServiceFeedbackSearch();  // Initialize the search model
    $query = ServiceFeedback::find();
    $month = Yii::$app->request->get('_month');
    $year = Yii::$app->request->get('_year');
    
    if (!empty($month) && !empty($year)) {
        $startDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
        $endDate = date('Y-m-t', strtotime($startDate));
        $query->andWhere(['between', 'time_entry_date', $startDate, $endDate]);
    } elseif (!empty($month)) {
      
        $query->andWhere(['MONTH(time_entry_date)' => $month]);
    } elseif (!empty($year)) {
      
        $query->andWhere(['YEAR(time_entry_date)' => $year]);
    }
    // Log the generated SQL query
    Yii::info($query->createCommand()->getRawSql(), 'application');

    // Now assign the search model to the data provider
    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => 10, // Adjust as needed
        ],
    ]);
    
    // Render the index view with both the search model and data provider
    return $this->render('index', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel,  // Pass the search model to the view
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
                        if ($thisModel->scheduled_patients > 0 && $thisModel->follow_up > 0) {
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
                        return $this->redirect(['create-multiple']);
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('warning', 'There are some errors in your form. Please correct them and try again.');
                }
            } 
        }

        $this->loadMultipleSchedules(Yii::$app->request->get('schedule_month'), Yii::$app->request->get('schedule_year'));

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