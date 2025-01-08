<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\widgets\DateRangePicker;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\search\CategorySearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Categories';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Category', ['create'], ['class' => 'btn btn-success']) ?>
        </div>

        <div class="card-body p-0">
            <?php //echo $this->render('_search', ['model' => $searchModel]); ?>
    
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
                    [
                        'attribute' => 'details',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return '<span title="' . htmlspecialchars($model->details, ENT_QUOTES) . '">' .
                                \yii\helpers\StringHelper::truncate($model->details, 40, '...') .
                                '</span>';
                        },
                        // 'contentOptions' => ['style' => 'white-space: normal; word-break: break-word;'],
                    ],
                    
                    [
                        'attribute' => 'status',
                        'value' => function ($model) {
                            return Yii::$app->formatter->asStatuslabel($model->status);
                        },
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
