<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\UserManagement\models\iUser as User;
use backend\modules\UserManagement\models\UserProfile;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\search\ProviderSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ProviderController implements the CRUD actions for Provider model.
 */
class ProviderController extends Controller
{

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
     * Lists all Provider models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProviderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->orderBy(['title' => SORT_ASC])->all(),
        ]);
    }

    /**
     * Displays a single Provider model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $contracts = $model->contracts;
    $schedules = $model->schedules;
    $timeEntries = $model->timeEntries;
    $newTimeEntries = $model->getNewTimeEntries(0)->all();
    $duePayments = $model->duePayments;
        
        return $this->render('view', [
            'model' => $this->findModel($id),
            'contracts' => $contracts,
        'schedules' => $schedules,
        'timeEntries' => $timeEntries,
        'newTimeEntries' => $newTimeEntries,
        'duePayments' => $duePayments,
        ]);
    }

    /**
     * Creates a new Provider model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Provider();
        $userModel = new User();
        $profileModel = new UserProfile();
        $profileModel->scenario = 'create_provider';

        if ($model->load(Yii::$app->request->post()) and $userModel->load(Yii::$app->request->post())) {
            $userModel->load(Yii::$app->request->post()); 
            $userModel->password = $userModel->username;
            
            $profileModel->load(Yii::$app->request->post());
            if($userModel->save()) {
                $userModel->assignRole($userModel->id, 'provider');
                $profileModel->user_id = $userModel->id; $model->user_id = $userModel->id;} //set prfile and provider user id
                $profileModel->state_id = $model->state_id; 
              if($profileModel->save()){
                $model->title =ucfirst($profileModel->firstname). " ". ucfirst($profileModel->lastname). " ". ucfirst($profileModel->surname);// Set default provider label to firstname and lastname
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            }
            
        }
        
    
    
        return $this->render('create', [
            'model' => $model, 'userModel' => $userModel, 'profileModel' => $profileModel,
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
        ]);
    }

    /**
     * Updates an existing Provider model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $profileModel = new UserProfile();
        $profileModel = $model->user->profile;
       
        if ($model->load(Yii::$app->request->post()) ) {
            $profileModel->load(Yii::$app->request->post());
           
              if($profileModel->save()){
                //$model->title = $profileModel->firstname. " ". $profileModel->lastname;
                $model->title =ucfirst($profileModel->firstname). " ". ucfirst($profileModel->lastname). " ". ucfirst($profileModel->surname);
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        
        return $this->render('update', [
            'model' => $model, 'profileModel' => $profileModel,
            'providers' => Provider::find()->where(['status' => Provider::STATUS_ACTIVE])->all(),
            
        ]);
    }

    /**
     * Deletes an existing Provider model.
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
     * Finds the Provider model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Provider the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Provider::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
