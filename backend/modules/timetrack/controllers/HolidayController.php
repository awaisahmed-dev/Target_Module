<?php

namespace backend\modules\timetrack\controllers;

use Yii;
use backend\modules\timetrack\models\Holiday;
use backend\modules\timetrack\models\HolidayException;
use backend\modules\timetrack\models\search\HolidaySearch;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use app\models\State;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class HolidayController extends Controller
{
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

    public function actionIndex()
    {
        $searchModel = new HolidaySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $exceptions = HolidayException::find()
            ->where(['holiday_id' => $id])
            ->with(['client', 'location', 'provider', 'state'])
            ->all();

        return $this->render('view', [
            'model' => $model,
            'exceptions' => $exceptions,
        ]);
    }

    public function actionCreate()
    {
        $model = new Holiday();
        $organizationId = Yii::$app->user->identity->organization_id ?? null;
        
        if (!$organizationId) {
            Yii::$app->session->setFlash('error', 'Organization not found for current user.');
            return $this->redirect(['index']);
        }

        $clients = Client::find()
            ->where(['organization_id' => $organizationId])
            ->with('locations')
            ->all();

        $providers = Provider::find()
            ->where(['organization_id' => $organizationId])
            ->all();

        $states = State::find()->where(['status' => 1])->all();

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    // Process exceptions
                    $this->processExceptions($model->id, Yii::$app->request->post());
                    
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Holiday and exceptions created successfully!');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                    $errors = [];
                    foreach ($model->errors as $attribute => $attributeErrors) {
                        foreach ($attributeErrors as $error) {
                            $errors[] = $model->getAttributeLabel($attribute) . ': ' . $error;
                        }
                    }
                    Yii::$app->session->setFlash('error', 'Failed to save holiday: ' . implode(', ', $errors));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Error creating holiday: ' . $e->getMessage());
            }
        }

        return $this->render('create', [
            'model' => $model,
            'clients' => $clients,
            'providers' => $providers,
            'states' => $states,
        ]);
    }

    private function processExceptions($holidayId, $postData)
    {
        $organizationId = Yii::$app->user->identity->organization_id ?? null;
        
        if (!$organizationId) {
            throw new \Exception('Organization not found for current user.');
        }
        
        // Process state exceptions
        if (isset($postData['state_exceptions'])) {
            foreach ($postData['state_exceptions'] as $stateId) {
                $exception = new HolidayException();
                $exception->holiday_id = $holidayId;
                $exception->entity_type = HolidayException::ENTITY_STATE;
                $exception->state_id = $stateId;
                $exception->organization_id = $organizationId;
                if (!$exception->save()) {
                    throw new \Exception('Failed to save state exception: ' . implode(', ', $exception->getFirstErrors()));
                }
            }
        }

        // Process client exceptions
        if (isset($postData['client_exceptions'])) {
            foreach ($postData['client_exceptions'] as $clientId) {
                $exception = new HolidayException();
                $exception->holiday_id = $holidayId;
                $exception->entity_type = HolidayException::ENTITY_CLIENT;
                $exception->client_id = $clientId;
                $exception->organization_id = $organizationId;
                if (!$exception->save()) {
                    throw new \Exception('Failed to save client exception: ' . implode(', ', $exception->getFirstErrors()));
                }
            }
        }

        // Process location exceptions
        if (isset($postData['location_exceptions'])) {
            foreach ($postData['location_exceptions'] as $locationId) {
                $exception = new HolidayException();
                $exception->holiday_id = $holidayId;
                $exception->entity_type = HolidayException::ENTITY_LOCATION;
                $exception->location_id = $locationId;
                $exception->organization_id = $organizationId;
                if (!$exception->save()) {
                    throw new \Exception('Failed to save location exception: ' . implode(', ', $exception->getFirstErrors()));
                }
            }
        }

        // Process provider exceptions
        if (isset($postData['provider_exceptions'])) {
            foreach ($postData['provider_exceptions'] as $providerId) {
                $exception = new HolidayException();
                $exception->holiday_id = $holidayId;
                $exception->entity_type = HolidayException::ENTITY_PROVIDER;
                $exception->provider_id = $providerId;
                $exception->organization_id = $organizationId;
                if (!$exception->save()) {
                    throw new \Exception('Failed to save provider exception: ' . implode(', ', $exception->getFirstErrors()));
                }
            }
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $organizationId = Yii::$app->user->identity->organization_id ?? null;
        
        if (!$organizationId) {
            Yii::$app->session->setFlash('error', 'Organization not found for current user.');
            return $this->redirect(['index']);
        }

        $clients = Client::find()
            ->where(['organization_id' => $organizationId])
            ->with('locations')
            ->all();

        $providers = Provider::find()
            ->where(['organization_id' => $organizationId])
            ->all();

        $states = State::find()->where(['status' => 1])->all();

        // Get existing exceptions
        $existingExceptions = [];
        $exceptions = HolidayException::find()
            ->where(['holiday_id' => $id])
            ->all();

        foreach ($exceptions as $exception) {
            $key = $exception->entity_type . '_' . $exception->entity_id;
            $existingExceptions[$key] = $exception;
        }

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->save()) {
                    // Delete existing exceptions and create new ones
                    HolidayException::deleteAll(['holiday_id' => $id]);
                    $this->processExceptions($model->id, Yii::$app->request->post());
                    
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Holiday and exceptions updated successfully!');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                    $errors = [];
                    foreach ($model->errors as $attribute => $attributeErrors) {
                        foreach ($attributeErrors as $error) {
                            $errors[] = $model->getAttributeLabel($attribute) . ': ' . $error;
                        }
                    }
                    Yii::$app->session->setFlash('error', 'Failed to update holiday: ' . implode(', ', $errors));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Error updating holiday: ' . $e->getMessage());
            }
        }

        return $this->render('update', [
            'model' => $model,
            'clients' => $clients,
            'providers' => $providers,
            'states' => $states,
            'existingExceptions' => $existingExceptions,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        HolidayException::deleteAll(['holiday_id' => $id]);
        
        $model->delete();
        
        Yii::$app->session->setFlash('success', 'Holiday deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Holiday::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}