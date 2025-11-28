<?php

namespace backend\modules\issuetracker\controllers;

use Yii;
use backend\modules\issuetracker\models\IssueTracker;
use backend\modules\issuetracker\models\TimelineEvent;  // Add this line to import the TimelineEvent model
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

        $queryParams = array_merge(array(),Yii::$app->request->getQueryParams());
        
        if(!isset($queryParams["IssueTrackerSearch"]["created_by"]) and Yii::$app->user->role != 'trackAdmin')
        $queryParams["IssueTrackerSearch"]["created_by"] = 
                 !Yii::$app->user->isSuperadmin ? Yii::$app->user->id:'';

        $dataProvider = $searchModel->search($queryParams);
        
        $Status = Yii::$app->request->get('status');
        if ($Status) {
            $statusArray = array_map('trim', explode(',', $Status));
            $dataProvider->query->andFilterWhere(['in', 'status', $statusArray]);
        }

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
  

    /**
     * Creates a new IssueTracker model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */


     public function actionView($id)
{
    $model = IssueTracker::findOne($id);
    if (!$model) {
        throw new NotFoundHttpException('The requested issue does not exist.');
    }

    $timelineEvents = $model->getTimelineEvents(); // Fetch related timeline events

    return $this->render('view', [
        'model' => $model,
        'timelineEvents' => $timelineEvents,
    ]);
}   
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

    /**
     * Creates a new TimelineEvent for a specific IssueTracker.
     * @param integer $issueId
     * @return mixed
     */
    // Assuming you are in the IssueTrackerController

    /*
public function actionCreateTimelineEvent($issueId)
{
    $model = new TimelineEvent();
    $model->issue_id = $issueId;  // Link the event to the specific issue
    $model->details = 'This is a new timeline event';  // Example event details
    $model->created_at = time();  // Set the event creation time

    if ($model->save()) {
        Yii::$app->session->setFlash('success', 'Timeline event created successfully.');
    } else {
        Yii::$app->session->setFlash('error', 'Failed to create timeline event.');
    }

    // Redirect to the issue detail page after saving the event
    return $this->redirect(['view', 'id' => $issueId]);
}
*/
protected function addTimelineEvent($issueId, $event, $details)
{
    $timelineEvent = new TimelineEvent();
    $timelineEvent->issue_id = $issueId;
    $timelineEvent->event = $event;
    $event->ticket_id = $ticketId;
    
    $timelineEvent->details = $details;
    $timelineEvent->category = 'issue';
    $timelineEvent->application = 'backend';
    $timelineEvent->created_by = Yii::$app->user->id;
    return $timelineEvent->save();
}

}
