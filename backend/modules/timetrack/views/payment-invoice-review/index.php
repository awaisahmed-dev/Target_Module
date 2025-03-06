<?php
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\Html;

?>
<h1>Provider Payment-review</h1>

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
            'label'=>'Hours',
            'class' => 'yii\grid\DataColumn', // can be omitted, as it is the default
            'format'=>'decimal',
            'value' => function ($data) {
                return $data->ActiveHours; // $data['name'] for array data, e.g. using SqlDataProvider.
            },
        ],
        [
            'label'=>'Initial',
            'class' => 'yii\grid\DataColumn', // can be omitted, as it is the default
            'format'=>'decimal',
            'value' => function ($data) {
                return $data->getNewTimeEntries()->sum('initial_count'); 
            },
        ],
        [
            'label'=>'Follow-up',
            'class' => 'yii\grid\DataColumn', // can be omitted, as it is the default
            'format'=>'decimal',
            'value' => function ($data) {
                return $data->getNewTimeEntries()->sum('count'); 
            },
        ],
        
        ['class' => \common\widgets\ActionColumn::class,
           
       'template' => '{view-entries}&nbsp;&nbsp; ',  
       'buttons'=>[                
           'view-entries' => function ($a, $data)  {
                   $url = Url::to(['/time-track/time-entry/index?_month=2&_year=2025&TimeEntrySearch[provider_id]='.$data->id]);
                   
               return Html::a('<span class="fas fa-list"></span> Time Entries', $url, [
                         'target'=>'_blank',  'title' => Yii::t('app', 'List Time Entries') , 'class'=>'btn btn-success btn-xs  text-white', 'data-pjax' => 0
               ]);
           },],
        ]
    ],
]);
?>