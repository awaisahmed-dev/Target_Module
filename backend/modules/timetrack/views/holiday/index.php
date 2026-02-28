<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use backend\modules\timetrack\models\Holiday;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\HolidaySearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Holidays';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="holiday-index">
    <div class="card">
        <div class="card-header">
            <?= Html::a('Create Holiday', ['create'], ['class' => 'btn btn-success']) ?>
        </div>

        <div class="card-body p-0">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => 'grid-view table-responsive',
                ],
                'tableOptions' => [
                    'class' => 'table table-striped table-bordered mb-0',
                ],
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'name',
                        'format' => 'text',
                        'label' => 'Holiday Name',
                    ],
                    [
                        'attribute' => 'date',
                        'format' => 'date',
                        'label' => 'Date',
                        'filter' => \kartik\date\DatePicker::widget([
                            'model' => $searchModel,
                            'attribute' => 'date',
                            'pluginOptions' => [
                                'format' => 'yyyy-mm-dd',
                                'autoclose' => true,
                            ],
                            'options' => ['class' => 'form-control'],
                        ]),
                    ],
                    [
                        'attribute' => 'repeat_yearly',
                        'format' => 'boolean',
                        'label' => 'Repeat Yearly',
                        'filter' => [1 => 'Yes', 0 => 'No'],
                    ],
                    [
                        'attribute' => 'status',
                        'value' => function($model) {
                            return $model->getStatusText();
                        },
                        'filter' => Holiday::getStatusOptions(),
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => 'datetime',
                        'label' => 'Created',
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'visible' => Yii::$app->user->role != 'provider',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model, $key) {
                                return Html::a(
                                    '<i class="fa fa-eye"></i>',
                                    ['view', 'id' => $model->id],
                                    [
                                        'title' => 'View',
                                        'class' => 'btn btn-sm btn-primary',
                                        'data-pjax' => '0'
                                    ]
                                );
                            },
                            'update' => function ($url, $model, $key) {
                                return Html::a(
                                    '<i class="fa fa-edit"></i>',
                                    ['update', 'id' => $model->id],
                                    [
                                        'title' => 'Update',
                                        'class' => 'btn btn-sm btn-warning',
                                        'data-pjax' => '0'
                                    ]
                                );
                            },
                            // 'delete' => function ($url, $model, $key) {
                            //     return Html::a(
                            //         '<i class="fa fa-trash"></i>',
                            //         ['delete', 'id' => $model->id],
                            //         [
                            //             'title' => 'Delete',
                            //             'class' => 'btn btn-sm btn-danger',
                            //             'data' => [
                            //                 'confirm' => 'Are you sure you want to delete this holiday?',
                            //                 'method' => 'post',
                            //                 'pjax' => '0'
                            //             ],
                            //         ]
                            //     );
                            // },
                        ],
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>