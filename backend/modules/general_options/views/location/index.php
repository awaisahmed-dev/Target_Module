<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\modules\timetrack\models\Client;

use yii\helpers\ArrayHelper;
/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\search\LocationSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Sites/Locations';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Site/Location', ['create'], ['class' => 'btn btn-success']) ?>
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
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client",
                    'filter' => ArrayHelper::map(Client::find()->active()->all(), 'id', 'title'),
                    ],
                    
                    // 'organization_id',
                    'name',
                    'phone',
                    'fax',
                    'city',
                    'postal_code',
                    'county',
                    [
                        'attribute' => 'status',
                        
                        'filter' => [
                            1 => 'Active',
                            0 => 'Inactive'
                        ],
                        'format' => 'statuslabel', 
                    ],
                    [
                        'attribute' => 'updated_by',
                        
                        'label' => 'Updated By',
                        'format'=>'userlabel',
                        'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'updated_by', $searchModel->getUserList(), [
                            'prompt' => 'Select User',
                            'class' => 'form-control',
                        ]),
                    ],
                    [
                        'attribute' => 'created_by',
                        
                        'label' => 'Created By',
                        'format'=>'userlabel',
                        'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'created_by', $searchModel->getUserList(), [
                            'prompt' => 'Select User',
                            'class' => 'form-control',
                        ]),
                    ],
                    //'updated_by:userlabel',
                    [
                        'attribute' => 'updated_at',
                        
                        'format' => 'datetime',
                        'filter' => \common\widgets\DateRangePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'updated_at',
                        ]),
                    ],
                    [
                        'attribute' => 'created_at',
                        
                        'format' => 'datetime',
                        'filter' => \common\widgets\DateRangePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'created_at',
                        ]),
                    ],
                    // 'details:ntext',
                    // 'per_hour_charge',
                    // 'monthly_charge',
                    // 'fix_charge',
                    // 'per_pt',
                    
                    // 'website',
                    // 'address:ntext',
                    //'state',
                    // 'county',
                    // 'type',
                    // 'dmh_level',
                    // 'clinic_license',
                    // 'dea_status',
                    // 'schedule_II_IV',
                    // 'emr',
                    // 'emr_staff_id',
                    // 'camera_ext',
                    // 'polycom_ip_address',
                    // 'ma_user_id',
                    // 'client_user_id',
                   // 'updated_by',
                   // 'updated_at',
                    // 'user_id',
                    
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
