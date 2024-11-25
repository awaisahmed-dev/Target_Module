<?php

namespace backend\modules\UserManagement\controllers;
// use backend\modules\UserManagement\models\search\UserProfileSearch;

use webvimark\components\AdminDefaultController;
use Yii;
//use webvimark\modules\UserManagement\models\User;
use backend\modules\UserManagement\models\iUser as User;
use backend\modules\UserManagement\models\UserProfile ;
//use backend\modules\UserManagement\models\search\UserSearch;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * UserProfileController implements the CRUD actions for UserProfile model.
 */
class UserProfileController extends AdminDefaultController
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all UserProfile models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->role =='Parent' or Yii::$app->user->role =='Instructor') {
            $user = User::findOne(Yii::$app->user->id);
//            print_r($user->profile);            die();
            return $this->redirect(['view', 'id' => $user->profile->id]);
            
        }
        else print Yii::$app->user->role;
        $searchModel = new UserProfileSearch();
        $queryParams = array_merge(array(),Yii::$app->request->getQueryParams());
//        $queryParams["StudentSearch"]["school_id"] = 
//                 !Yii::$app->user->isSuperadmin ? Yii::$app->user->school->id
//                 : $queryParams["StudentSearch"]["school_id"] ;
        $dataProvider = $searchModel->search($queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single UserProfile model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($user_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($user_id),
        ]);
    }
    /**
     * Displays a single UserProfile model.
     * @param integer $id
     * @return mixed
     */
    public function actionLoad($userid =NULL)
    {
        if ( Yii::$app->user->isSuperadmin and !isset($userid))
            $this->redirect(['index']);
        if(!isset($userid))
            $userid = Yii::$app->user->id;
        $userProfile = UserProfile::findOne(['user_id'=>$userid] );
        if($userProfile){
//            $id = $userProfile->id;
            return $this->render('view', [
                'model' => UserProfile::findOne(['user_id'=>$userid] ),
            ]);
        
        }else $this->redirect(['create', 'id' => $userid]);
    }

    /**
     * Creates a new UserProfile model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id=Null)
    {
        $user = User::findOne($id);
       
        $model = new UserProfile();
        if($user instanceof User)
            $model->user_id = $user->id;
//        if((Yii::$app->user->role == 'Parent' or Yii::$app->user->role == 'Manager') and !is_null($id)){
//            $model->user_id = Yii::$app->user->id;}
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('create', [
                'model' => $model, 'user'=> $user
            ]);
        }
    }

    /**
     * Updates an existing UserProfile model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($user_id)
    {
        $model = $this->findModel($user_id);
        $user = $model->user;
//        if( !Yii::$app->user->isSuperadmin)
//        if(($id != Yii::$app->user->profile->id && Yii::$app->user->role != 'Manager' )or Yii::$app->user->role == 'Instructor')
//            throw new NotFoundHttpException('User not found');
        
//        print $model->full_name; die;   


        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $provider = \backend\modules\timetrack\models\Provider::findOne(['user_id' => $user_id]);
            if ($provider) {
                $provider->title = ucfirst($model->firstname) . ' ' . ucfirst($model->lastname) . ' ' . ucfirst($model->surname);
                $provider->save(false); 
            }
            return $this->redirect(['view', 'user_id' => $model->user_id]);
        } else {
            return $this->render('update', [
                'model' => $model,  'user'=> $user
            ]);
        }
    }

    /**
     * Deletes an existing UserProfile model.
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
     * Finds the UserProfile model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UserProfile the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UserProfile::findOne(['user_id' => $id])) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
