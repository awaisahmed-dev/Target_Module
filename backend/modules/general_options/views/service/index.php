<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use backend\modules\general_options\models\Category;
use backend\modules\general_options\models\ServiceType;
/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\search\ServiceSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Services';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Service', ['create'], ['class' => 'btn btn-success']) ?>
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
                    'name',
                    ['attribute' =>'category_id', 
                    'value'=>function($model){ return $model->category->name;},
                    'label' =>'Category', 
                    'filter' => ArrayHelper::map(Category::find()->where(['status' => Category::STATUS_ACTIVE])->all(), 'id', 'name'),
                    ] ,
                    ['attribute' =>'type_id', 
                    'value'=>function($model){ return $model->serviceType->name;},
                    'label' =>'Service Type', 
                    'filter' => ArrayHelper::map(ServiceType::find()->where(['status' => ServiceType::STATUS_ACTIVE])->all(), 'id', 'name'),
                    ] ,
                    // 'type_id',
                    // 'details:ntext',
                    // 'basic_fee:currency',
                    [
                        'attribute' => 'status',
                        'value' => function ($model) {
                        return Yii::$app->formatter->asStatuslabel($model->status);},
                        'label' => 'Status',
                        'filter' => [
                            1 => 'Active',
                            0 => 'Inactive'
                        ],
                        'format' => 'raw', 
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
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
