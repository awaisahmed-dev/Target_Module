<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\Provider;
use yii\helpers\ArrayHelper;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\CredentialsSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = Yii::t('backend', 'Credentials');
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="credentials-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Credentials',
]), ['create'], ['class' => 'btn btn-success']) ?>
        </div>

        <div class="card-body p-0">
            <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    
            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'dataProvider' => $dataProvider,
                
                'filterModel' => $searchModel,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'id',
                    // 'organization_id',
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"
                    ,'filter' => ArrayHelper::map(Provider::find()->all(), 'id', 'title'),],
                    'state',
                    
                    [
                        'attribute' => 'state',
                        'value' => function($model) {
                            return $model->state ? $model->state->state_name : '(Not Set)';
                        },
                        'filter' => ArrayHelper::map(\app\models\State::find()->all(), 'id', 'state_name'),
                    ],
                    
                    
                    
                    
                    'medical_license',
                    'medical_license_expiration_date:date',
                    // 'medical_license_issuance_date',
                    // 'dea_number',
                    'dea_expiration_date:date',
                    // 'malpractice_insurance',
                    'malpractice_expiration_date:date',
                    // 'credentialing',
                    // 'pave_username',
                    // 'pave_password',
                    [
                        'attribute' => 'status',
                        
                        'filter' => [
                            1 => 'Active',
                            0 => 'Inactive'
                        ],
                        'format' => 'statuslabel', 
                    ],
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
