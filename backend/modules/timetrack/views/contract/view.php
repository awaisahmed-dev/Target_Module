<?php

use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use yii\widgets\DetailView;
use backend\modules\timetrack\models\Contract;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Contract $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Contracts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contract-view">
    <div class="card">
        <div class="card-header">
        <?php if (Yii::$app->user->role != "office-admin-scheduler" && Yii::$app->user->role != "operation-assistant-data-entry"&& Yii::$app->user->role != "client"): ?>
            <?php echo GhostHtml::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([ 
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                     'service.name',
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client"],
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"],
                    'title',
                    'details:ntext',
                    ['attribute' =>  'type', 'value' => function($model) { return Contract::TYPES[$model->type]; }, 'visible'=> !$model->clientRateCard],
                    
                    ['attribute' => 'provider_rate_card_id', 'value' => function($model) { return $model->providerRateCard->title; },  'visible'=> $model->providerRateCard && Yii::$app->user->role != "client" && Yii::$app->user->can('viewDollarAmount')],
                    ['attribute' => 'client_rate_card_id', 'value' => function($model) { return $model->clientRateCard->title; }, 'visible'=> $model->providerRateCard &&Yii::$app->user->role != "provider" && Yii::$app->user->can('viewDollarAmount')],
                    ['attribute' => 'provider_fee', 'visible'=> !$model->providerRateCard && Yii::$app->user->role != "client" && Yii::$app->user->can('viewDollarAmount'), 'format'=>'currency'],
                    
                    // ['attribute' => 'per_occurence_initial_fee', 'visible'=> Yii::$app->user->role != "client", 'format'=>'currency'],
                    ['attribute' =>  'type_client_contract', 'value' => function($model) { return Contract::TYPES[$model->type_client_contract]; }, 'visible'=> !$model->clientRateCard],
                    [ 'attribute' =>'client_charges', 'visible'=> !$model->clientRateCard &&  Yii::$app->user->role != "provider" && Yii::$app->user->can('viewDollarAmount') , 'format'=>'currency'],
                    // 'additional_fee_label',
                    // 'additional_fee:currency',
                    
                    ['attribute' => 'in_person_charge_method', 'value' => function($model) { return Contract::BILLABLE[$model->in_person_charge_method]; }],
                    // 'currency',
                    'start_date:date',
                    'end_date:date',
                    // 'threshold',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:date',
                    'updated_at:date',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
