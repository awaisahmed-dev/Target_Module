<?php

namespace backend\modules\UserManagement\controllers;

use webvimark\components\AdminDefaultController;
use Yii;
//use webvimark\modules\UserManagement\models\User;
use backend\modules\UserManagement\models\iUser as User;
use backend\modules\UserManagement\models\UserProfile ;
use backend\modules\UserManagement\models\search\UserSearch;
use yii\web\NotFoundHttpException;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends AdminDefaultController
{
	public $user_role;
	/**
	 * @var User
	 */
	public $modelClass = 'backend\modules\UserManagement\models\iUser';

	/**
	 * @var UserSearch
	 */
	public $modelSearchClass = 'backend\modules\UserManagement\models\search\UserSearch';
        
        /**
	 * Lists all models.
	 * @return mixed
	 */
	public function actionIndex()
	{
		$searchModel  = $this->modelSearchClass ? new $this->modelSearchClass : null;

		if ( $searchModel )
		{
			$queryParams = array_merge(array(),Yii::$app->request->getQueryParams());
                !isset($queryParams["UserSearch"]["status"]) || ($queryParams["UserSearch"]["status"] == "")?
                $queryParams["UserSearch"]["status"] = 1: $queryParams["UserSearch"]["status"] ; 
                $queryParams["UserSearch"]["organization_id"] = 
                         !Yii::$app->user->isSuperadmin ? Yii::$app->user->organization->id
                         : ""; //$queryParams["UserSearch"]["company_id"] ;

                $dataProvider = $searchModel->search($queryParams);
		}
		else
		{
			$modelClass = $this->modelClass;
			$dataProvider = new ActiveDataProvider([
				'query' => $modelClass::find(),
			]);
		}

		return $this->renderIsAjax('index', compact('dataProvider', 'searchModel'));
	}

        
	/**
	 * @return mixed|string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new User(['scenario'=>'newUser']);
		$modelProfile = new UserProfile();

		//if ( $model->load(Yii::$app->request->post()) && $model->save() )
		if ( $model->load(Yii::$app->request->post()) && $model->save() )
		{
                    $model->assignRole($model->id, $_POST['user_role']);
                    try{              
                    // $userProfile = new UserProfile;
                    $modelProfile->load(Yii::$app->request->post());
					$modelProfile->user_id = $model->id;
                    // $userProfile->full_name = $model->username;
                    // $userProfile->save();
					( $modelProfile->load(Yii::$app->request->post()) AND $modelProfile->save());

                    } catch (PDOException $e) {
                        echo "DataBase Error: The user could not be added.<br>".$e->getMessage();
                    } catch (Exception $e) {
                      echo "General Error: The user could not be added.<br>".$e->getMessage();
                    }
                        return $this->redirect(['view',	'id' => $model->id]);
		}

		return $this->renderIsAjax('create', compact('model', 'modelProfile'));
	}

	public function actionUpdate($id)
	{
		$model = $this->findModel($id);

		$modelProfile = UserProfile::findOne($model->id);

		if ( $this->scenarioOnUpdate )
		{
			$model->scenario = $this->scenarioOnUpdate;
		}

		if ( $model->load(Yii::$app->request->post()) AND $model->save())
		{	$model->assignRole($model->id, $_POST['user_role']);
			( $modelProfile->load(Yii::$app->request->post()) AND $modelProfile->save());
			$redirect = $this->getRedirectPage('update', $model);

			return $redirect === false ? '' : $this->redirect($redirect);
		}

		return $this->renderIsAjax('update', compact('model', 'modelProfile'));
	}

	/**
	 * @param int $id User ID
	 *
	 * @throws \yii\web\NotFoundHttpException
	 * @return string
	 */
	public function actionChangePassword($id)
	{
		$model = User::findOne($id);

		if ( !$model )
		{
			throw new NotFoundHttpException('User not found');
		}

		$model->scenario = 'changePassword';

		if ( $model->load(Yii::$app->request->post()) && $model->save(false) )
		{
			return $this->redirect(['view',	'id' => $model->id]);
		}
		print_r($model->getErrors());
		return $this->renderIsAjax('changePassword', compact('model'));
	}

	public function actionChangeToUser($uuid=null)
	{
		$initialId = Yii::$app->user->getId(); //here is the current ID, so you can go back after that.
		if ($uuid == $initialId) {
			//Same user!
		} else {
			$user = User::findOne($uuid);
			$duration = 0; if(($user->roles == 'trackAdmin' and Yii::$app->user->role != 'trackAdmin') or ($user->superadmin)) return $this->redirect(['/']);
			if(Yii::$app->user->isSuperAdmin or Yii::$app->user->role == 'trackAdmin' or Yii::$app->user->can('change-2-user'))Yii::$app->session->set('user.idbeforeswitch',$initialId); //Save in the session the id of your admin user.
			Yii::$app->user->switchIdentity($user, $duration); //Change the current user.
			\webvimark\modules\UserManagement\components\AuthHelper::updatePermissions($user);
			// return $this->render('index'); //redirect to any page you like.
		}
		return $this->redirect(['/']);
	}
	public function actionBackToAdmin($originalId=null)
	{
		$originalId = Yii::$app->session->get('user.idbeforeswitch');
		if ($originalId) {
			$user = User::findOne($originalId);
			$duration = 0;
			Yii::$app->user->switchIdentity($user, $duration);
			\webvimark\modules\UserManagement\components\AuthHelper::updatePermissions($user);
			Yii::$app->session->remove('user.idbeforeswitch');
		}
		return $this->redirect(['/']);
	}

}
