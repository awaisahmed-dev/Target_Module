<?php

use yii\helpers\Html;
use yii\grid\GridView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\ScheduleSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Schedules Calendar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="schedule-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Schedule', ['contract/index?selectcontract=1'], ['class' => 'btn btn-success']) ?>
            <?php echo Html::a('Search', '#scheduleSearch', ['class' => 'btn btn-primary float-right', 'data-toggle'=>"collapse", 'role'=>"button"]) ?>
        </div>

        <div class="card-body p-0 ">

        
            <?php  echo $this->render('_search', ['model' => $searchModel, 'clients' => $clients, 'providers' => $providers, 'weekdays'=>$weekdays]); ?>
<!-- Legend  -->
<div class="legend">
                <h5>Schedule Legend</h5>
                <ul class="list-group list-group-horizontal-sm">
                    <li class="list-group-item d-flex align-items-center">
                        <span class="legend-color" style="background-color: grey;"></span> Time off
                    </li>
                    <li class="list-group-item d-flex align-items-center">
                        <span class="legend-color" style="background-color: lightyellow;"></span> Past Not Submitted
                    </li>
                    <li class="list-group-item d-flex align-items-center">
                        <span class="legend-color" style="background-color: green;"></span> Submitted
                    </li>
                    <li class="list-group-item d-flex align-items-center">
                        <span class="legend-color" style="background-color: pink;"></span> Inactive
                    </li>
                    <li class="list-group-item d-flex align-items-center">
                        <span class="legend-color" style="background-color: blue;"></span> Today
                    </li>
                    <li class="list-group-item d-flex align-items-center">
                        <span class="legend-color" style="background-color: #6a9fb5;"></span> Future
                    </li>
                </ul>
            </div>
            <div id='calendar'></div>
    
            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'dataProvider' => $dataProvider,
                // 'filterModel' => $searchModel,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'id',
                    ['attribute' => 'client_id', 'value' => function($model) { return $model->client->title; }, 'visible'=> Yii::$app->user->role != "client"],
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }, 'visible'=> Yii::$app->user->role != "provider"],
                    ['attribute' => 'contract_id', 'value' => function($model) { return $model->contract->title; }],
                    // 'contract_id',
                    'title',
                    // 'details:ntext',
                    'day_of_week:weekdaylabel',
                    'start_time',
                    'end_time',
                    'status:statuslabel',
                    'created_by:userlabel',
                    // 'updated_by',
                    'created_at:date',
                    // 'updated_at',
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
<style>

.legend-color {
    display: inline-block;
    width: 20px;
    height: 20px;
    margin-right: 10px;
}
.legend {
    text-align: center; 
    margin-left:125px;
    align
}
</style>
<script> 

document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'timeGridWeek',
    initialDate: '<?php echo date('Y-m-d')?>',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,listWeek,timeGridDay'
    },
    allDaySlot: false,
    businessHours: {
      // days of week. an array of zero-based day of week integers (0=Sunday)
      // daysOfWeek: [ 1, 2, 3, 4 ], // Monday - Thursday

      startTime: '09:00', // a start time (10am in this example)
      endTime: '22:00', // an end time (6pm in this example)
    },
    events: '<?php echo  yii\helpers\Url::current(["calendar"=>1, "events"=>1])?>', // This will pass query string & calendar parameters
    // events: [
    //   {
    //     title: 'All Day Event',
    //     start: '2024-08-01'
    //   },
    //   {
    //     title: 'Long Event',
    //     start: '2024-08-07',
    //     end: '2024-08-10'
    //   },
    //   {
    //     groupId: '999',
    //     title: 'Repeating Event',
    //     start: '2024-08-09T16:00:00'
    //   },
    //   {
    //     groupId: '999',
    //     title: 'Repeating Event',
    //     start: '2024-08-16T16:00:00'
    //   },
    //   {
    //     title: 'Conference',
    //     start: '2024-08-11',
    //     end: '2024-08-13'
    //   },
    //   {
    //     title: 'Meeting',
    //     start: '2024-08-12T10:30:00',
    //     end: '2024-08-12T12:30:00'
    //   },
    //   {
    //     title: 'Lunch',
    //     start: '2024-08-12T12:00:00'
    //   },
    //   {
    //     title: 'Meeting',
    //     start: '2024-08-12T14:30:00'
    //   },
    //   {
    //     title: 'Birthday Party',
    //     start: '2024-08-13T07:00:00'
    //   },
    //   {
    //     title: 'Click for Google',
    //     url: 'https://google.com/',
    //     start: '2024-08-28'
    //   }
    // ]
  });

  calendar.render();
});


</script>