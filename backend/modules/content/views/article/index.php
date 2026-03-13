<?php

use backend\modules\timetrack\models\Organization;
use common\grid\EnumColumn;
use common\models\Article;
use common\models\ArticleCategory;
use kartik\date\DatePicker;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use webvimark\modules\UserManagement\components\GhostHtml;
use rmrevin\yii\fontawesome\FAS;

/**
 * @var yii\web\View $this
 * @var backend\modules\content\models\search\ArticleSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = Yii::t('backend', 'Articles');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card">
    <div class="card-header">
    <?php if (!empty(Yii::$app->user->role) && Yii::$app->user->role != "provider" && Yii::$app->user->role != "finance-manager" && Yii::$app->user->role != "client"): ?>
        <?php echo GhostHtml::a(FAS::icon('user-plus').' '.Yii::t('backend', 'Add New {modelClass}', [
            'modelClass' => 'Article',
        ]), ['create'], ['class' => 'btn btn-success']) ?>
           <?php endif; ?>
    </div>

    <div class="card-body p-0">
        <?php echo GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'layout' => "{items}\n{pager}",
            'options' => [
                'class' => ['gridview', 'table-responsive'],
            ],
            'tableOptions' => [
                'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0', 'table-sm'],
            ],
            'columns' => [
                [
                    'attribute' => 'id',
                    'options' => ['style' => 'width: 5%'],
                ],
//                [
//                    'attribute' => 'slug',
//                    'options' => ['style' => 'width: 15%'],
//                ],
                [
                    'attribute' => 'title',
                    'value' => function ($model) {
                        if((Yii::$app->user->role == "trackAdmin" and Yii::$app->user->identity->organization_id == 15) or (!in_array(Yii::$app->user->role, ["provider", "medical-assistant","office-admin-scheduler", "executive-manager"])  and Yii::$app->user->identity->organization_id == \common\models\User::findOne($model->created_by)->organization_id))
                            return Html::a(Html::encode($model->title), ['update', 'id' => $model->id]);
                        else
                        return Html::a(Html::encode($model->title), ['view', 'id' => $model->id]);
                        // return Html::a(Html::encode($model->title), ['update', 'id' => $model->id]);
                    },
                    'format' => 'raw',
                ],
                [
                    'attribute' => 'category_id',
                    'options' => ['style' => 'width: 10%'],
                    'value' => function ($model) {
                        return $model->category ? $model->category->title : null;
                    },
                    'filter' => ArrayHelper::map(ArticleCategory::find()->all(), 'id', 'title'),
                ],
                [
                    'attribute' => 'created_by',
                    'options' => ['style' => 'width: 10%'],
                    'value' => function ($model) {
                        return $model->author->username;
                    },
                ],
                [
                        'attribute' => 'status',
                        
                        'filter' =>  Article::statuses(),
                        'value' => function ($model) { return Article::statuses()[$model->status]; }, //Article::statuses()[$model->status], 
                        'contentOptions' => ['class' => 'non-print'],  'headerOptions' => ['class' => 'non-print'] ,  'footerOptions' => ['class' => 'non-print'],
                    ],
                // [
                //     'class' => EnumColumn::class,
                //     'attribute' => 'status',
                //     'options' => ['style' => 'width: 10%'],
                //     'enum' => Article::statuses(),
                //     // 'filter' => Article::statuses(),
                //     'filter' => [
                //             1 => 'Submitted',
                //             // 5 => 'Approved',
                //             0 => 'Inactive'
                //         ],
                // ],
//                [
//                    'attribute' => 'published_at',
//                    'options' => ['style' => 'width: 10%'],
//                    'format' => 'datetime',
//                    'filter' => DatePicker::widget([
//                        'model' => $searchModel,
//                        'attribute' => 'published_at',
//                        'type' => DatePicker::TYPE_COMPONENT_APPEND,
//                        'pluginOptions' => [
//                            'format' => 'dd-mm-yyyy',
//                            'showMeridian' => true,
//                            'todayBtn' => true,
//                            'endDate' => '0d',
//                        ]
//                    ]),
//                ],
                [
                    'attribute' => 'created_at',
                    'options' => ['style' => 'width: 10%'],
                    'format' => 'datetime',
                    'filter' => DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'created_at',
                        'type' => DatePicker::TYPE_COMPONENT_APPEND,
                        'pluginOptions' => [
                            'format' => 'dd-mm-yyyy',
                            'showMeridian' => true,
                            'todayBtn' => true,
                            'endDate' => '0d',
                        ]
                    ]),
                ],
                [
    'class' => \common\widgets\ActionColumn::class,
    'options' => ['style' => 'width: 5%'],
    'visibleButtons' => [
                            'update' => function ($model) {
                                return (Yii::$app->user->role == "trackAdmin" and Yii::$app->user->identity->organization_id == 15) or (Yii::$app->user->role != "provider" and Yii::$app->user->identity->organization_id == common\models\User::findOne($model->created_by)->organization_id); 
                            },
                            'delete' => function ($model) {
                                return in_array(Yii::$app->user->role, ['trackAdmin']);
                            },
                        ],
    // 'template' => in_array(Yii::$app->user->role, ["provider", "finance-manager","client"]) ? '{delete}' : '{update} {delete}',

    'template' => in_array(Yii::$app->user->role, [
        "medical-assistant",          
        "office-admin",
        "health-care-coordinator",
        "scheduler",
        "provider",
        "finance-manager",
        "client",    
        "executive-manager"
    ]) ? '{view}' : '{view} {update} {delete}',

],
            ],
        ]); ?>
    </div>

    <div class="card-footer">
        <?php echo getDataProviderSummary($dataProvider) ?>
    </div>
</div>


