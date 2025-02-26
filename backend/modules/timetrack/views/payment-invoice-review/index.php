<?php
use yii\grid\GridView;
?>
<h1>payment-invoice-review/index</h1>

<?php 
echo GridView::widget([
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
        // Simple columns defined by the data contained in $dataProvider.
        // Data from the model's column will be used.
        // 'id',
        'title',
        // More complex one.
        [
            'label'=>'Due Amount',
            'class' => 'yii\grid\DataColumn', // can be omitted, as it is the default
            'format'=>'currency',
            'value' => function ($data) {
                return $data->DuePaymentsAmount; // $data['name'] for array data, e.g. using SqlDataProvider.
            },
        ],
        [
            'label'=>'Active Hours',
            'class' => 'yii\grid\DataColumn', // can be omitted, as it is the default
            'format'=>'decimal',
            'value' => function ($data) {
                return $data->ActiveHours; // $data['name'] for array data, e.g. using SqlDataProvider.
            },
        ],
    ],
]);
?>