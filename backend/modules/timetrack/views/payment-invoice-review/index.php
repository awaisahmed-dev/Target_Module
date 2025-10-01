<?php

use backend\modules\timetrack\models\DuePayments;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\helpers\Html;


$this->title = 'Provider Payment-review for '. date('F Y', strtotime('-1 month')) ;
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="payment-invoice-review-index">
    <div class="card">
        <div class="card-header">
            
            <div class="ml-2 mr-2 float-right">
                <?php echo Html::a('Process Payments', ['index?process=1'], ['class' => 'btn btn-success float-right']) ?>
            </div>
        </div>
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
           
       'template' => '{view-entries}&nbsp;&nbsp;{view-payment-receipt} ', 
       'visibleButtons' => [ 'view-payment-receipt'=> function ($model, $key, $index) {
                return DuePayments::find()->where(['provider_id'=>$model->id])->exists();
            }
        ],
       'buttons'=>[                
           'view-entries' => function ($a, $data)  {
                   $priorMonth = date('m', strtotime('-1 month')); 
                   $url = Url::to(['/time-track/time-entry/index?_month='.$priorMonth.'&_year=2025&TimeEntrySearch[provider_id]='.$data->id]);
                   
               return Html::a('<span class="fas fa-list"></span> Time Entries', $url, [
                         'target'=>'_blank',  'title' => Yii::t('app', 'List Time Entries') , 'class'=>'btn btn-success btn-xs  text-white', 'data-pjax' => 0
               ]);
           },
           'view-payment-receipt' => function ($a, $data)  {
                $priorMonth = date('m', strtotime('-1 month'));
                   $url = Url::to(['/time-track/due-payments/index?_month='.$priorMonth.'&_year=2025&DuePaymentsSearch[provider_id]='.$data->id]);
                   
               return Html::a('<span class="fas fa-dollar-sign"></span> Payment Receipt', $url, [
                         'target'=>'_blank',  'title' => Yii::t('app', 'Payment Receipt') , 'class'=>'btn btn-success btn-xs  text-white', 'data-pjax' => 0
               ]);
           },
        ],
        ]
    ],
]);
?>

    </div>
</div>