<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\RateCard $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Rate Cards'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rate-card-view">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php echo Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                    'method' => 'post',
                ],
            ]) ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'title',
                    'service.name',
                    [
                        'attribute' => 'contract_type',
                        'value' => function($model) {
                            return $model->Types[$model->contract_type];
                        },
                        'label' => 'Type',
                        'filter' => \backend\modules\timetrack\models\Contract::TYPES, 
                        
                    ],
                    // 'client.title',
                    //hide client if null
                    ['attribute' => 'client', 'visible' => $model->client_id != null, 'value' => function($model) {
                        return $model->client->title;
                    }],
                    // 'provider.title',
                    //hide provider if null
                    ['attribute' => 'provider', 'visible' => $model->provider_id != null, 'value' => function($model) {
                        return $model->provider->title; 
                    }],
                    'amount:currency',
                    // 'follow_up_rate:currency',
                    // hide follw up rate if type is not 1 (per pts)
                    ['attribute' => 'follow_up_rate', 'visible' => $model->contract_type == 1, 'format' => 'currency'],
                    'in_person_rate:currency',
                    'start_date:date',
                    'end_date:date',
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
