<?php

namespace backend\modules\issuetracker\controllers;

use Yii;
use backend\modules\issuetracker\models\IssueTracker;
use backend\modules\issuetracker\models\search\IssueTrackerSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IssueTrackerController implements the CRUD actions for IssueTracker model.
 */
class IssueTrackerController extends Controller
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
     * Lists all IssueTracker models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new IssueTrackerSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single IssueTracker model.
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
     * Creates a new IssueTracker model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new IssueTracker();
        $relatedTo = Yii::$app->request->get('related_to', '');
        $ref = explode("/", explode("?", Yii::$app->request->referrer)[0] );
        foreach($ref as $key => $value) {
           if($key > 2) $relatedTo .=$value. " ";
        } 
        $model->related_to = $relatedTo;
        $model->logged_by = Yii::$app->user->id;
        $model->testing_steps =  explode("?", Yii::$app->request->referrer)[1];
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $flashMessage ="Issue Tracker Ticket Updated, Subjet: ".$model->subject ." in priority ". $model->priority ."by".Yii::$app->user->username;
            $addToTimelineCommand = new \common\commands\AddToTimelineCommand([
                'category' => 'issuetracker', 
                'parent_id' => Yii::$app->user->organization->id, 
                'event' => 'student_admission', 
                'data' => ['id'=>$model->id, 'title'=>$model->subject, 'content' =>$flashMessage, 'url'=>"/issuetracker/issue-tracker/view?id=".$model->id]
            ]);
        Yii::$app->commandBus->handle($addToTimelineCommand);
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing IssueTracker model.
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
        ]);
    }

    /**
     * Deletes an existing IssueTracker model.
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
     * Finds the IssueTracker model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return IssueTracker the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = IssueTracker::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
