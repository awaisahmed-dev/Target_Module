<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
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
        <?php if (Yii::$app->user->role != "provider" && Yii::$app->user->role != "client"): ?>
            <?php echo GhostHtml::a('Create Schedule', ['/time-track/contract/index', 'selectcontract' => 1], ['class' => 'btn btn-success']) ?>
            <?php endif; ?>
            <?php echo Html::a('Search', '#scheduleSearch', ['class' => 'btn btn-primary float-right', 'data-toggle'=>"collapse", 'role'=>"button"]) ?>
        </div>

        <div class="card-body p-0">
            <?php echo $this->render('_search', ['model' => $searchModel, 'clients' => $clients, 'locations' => $locations, 'providers' => $providers, 'weekdays' => $weekdays]); ?>
            
            <!-- Legend -->
            <div class="legend text-center">
                <h5>Schedule Legend</h5>
                <div class="row d-flex justify-content-center ml-1 mr-1">
                    <div class="col-md-2 bg-blue">Today</div>
                    <div class="col-md-2 bg-yellow">Past Not Submitted</div>
                    <div class="col-md-2 bg-green">Submitted</div>
                    <div class="col-md-2" style="background-color: SteelBlue">Future</div>
                    <div class="col-md-2" style="background-color: lightpink">Inactive</div>
                    <div class="col-md-2 bg-gray">Time off</div>
                </div>
            </div>

            <div id='calendar'></div>
            <div class=" row">
                <div class="col-md-12 mt-2 mb-2 mr-2">
                <div class="dropdown float-right ml-2 mr-3">
                    <a href="null"class="btn btn-primary grid-print" data= '<?php echo GuzzleHttp\json_encode(array('grid_name'=>'schedule-grid', 'hide_col' => '7',  
                        'sub_title'=>'Schedule List','logo_image' => Yii::$app->user->organization->id, 'main_title' => Yii::$app->user->organization->title)) ?>' ><i class="fa fa-print"></i> Print</a>
                </div>    
                </div>    
            </div>    

            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'id'=>'schedule-grid',
                'options' => ['class' => ['gridview', 'table-responsive']],
                'tableOptions' => ['class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0']],
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    // 'id',
                    // [
                    //     'attribute' => 'client_id',
                    //     'value' => function ($model) { return Html::encode($model->client->title); },
                    //     'visible' => Yii::$app->user->role != "client" && Yii::$app->user->role != "provider"

                    // ],
                    // [
                    //     'attribute' => 'provider_id',
                    //     'value' => function ($model) { return Html::encode($model->provider->title); },
                    //     'visible' => Yii::$app->user->role != "provider" && Yii::$app->user->role != "client"
                    // ],
                    // [
                    //     'attribute' => 'contract_id',
                    //     'value' => function ($model) { return Html::encode($model->contract->title); }
                    // ],
                    
                    'start_time',
                    'end_time',
                    'day_of_week:weekdaylabel',
                    'title',
                    
                    // 'status:statuslabel',
                    // [
                    //     'attribute' => 'created_by',
                        
                    //     'label' => 'Created By',
                    //     'format'=>'userlabel',
                    //     'filter' => \yii\helpers\Html::activeDropDownList($searchModel, 'created_by', $searchModel->getUserList(), [
                    //         'prompt' => 'Select User',
                    //         'class' => 'form-control',
                    //     ]),
                    //     'visible' => Yii::$app->user->role != 'provider' && !Yii::$app->user->role != 'client',
                    // ],
                    // //'updated_by:userlabel',
                    // [
                    //     'attribute' => 'created_at',
                        
                    //     'format' => 'datetime',
                    //     'filter' => \common\widgets\DateRangePicker::widget([
                    //         'model' => $searchModel,
                    //         'attribute' => 'created_at',
                    //     ]),
                    // ],
                    // [
                    //     'attribute' => 'updated_at',
                        
                    //     'format' => 'datetime',
                    //     'filter' => \common\widgets\DateRangePicker::widget([
                    //         'model' => $searchModel,
                    //         'attribute' => 'updated_at',
                    //     ]),
                    // ],
                    [
                        'class' => \common\widgets\ActionColumn::class,
                        'visibleButtons' => [
                            'update' => function ($model) {
                                return Yii::$app->user->role == "trackAdmin" or Yii::$app->user->role == "executive-manager"; 
                            },
                            'delete' => true, 
                            'view' => true,
                        ],
                    ],
                ],
            ]); ?>
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
<script>
    var pcalendar;
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

     pcalendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        initialDate: '<?php echo date('Y-m-d'); ?>',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        displayEventTime: false,
        allDaySlot: true,
        slotMinTime: "07:00:00",
        slotMaxTime: "20:00:00",
        height: 800,
        businessHours: {
            startTime: '08:00',
            endTime: '19:00',
        },
        //events: '<?php echo  yii\helpers\Url::current(["calendar"=>1, "events"=>1])?>', // This will pass query string & calendar parameters
        eventSources: [
        {
            url: '<?php echo  yii\helpers\Url::current(["calendar"=>1, "events"=>1])?>',
            type: 'GET',
            data: {},
            failure: function() {
                alert('Failed to load events');
            },
            success: function(events) {
                
                // events.forEach(ev => console.log(ev.title));
                const weekday = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
                var table = $('#schedule-grid table tbody');
                table.html('');
                var tblLength = table.find('tr').length
                events.forEach(function(ev, index, arr) {
                    console.log(ev.title)
                    //If it is odd then the next one should be even.. 

                    var number = ((table.find('tr').length)%2 === 0)?'odd':'even';
                    const d = new Date(ev.start);
                    let day = d.getDay(); day = weekday[d.getDay()];
                    var schTime = ev.start.split('T')[1]!= undefined? ev.start.split('T')[1] : '';
                    var schDate = ev.start.split('T')[0].split('-');
                    schDate = schDate[1] + '-' + schDate[2] + '-' + schDate[0];
                    var endTime = ev.end.split('T')[1]!= undefined? ev.end.split('T')[1] : '';
                    var endDate = ev.end.split('T')[0].split('-');
                    endDate = endDate[1] + '-' + endDate[2] + '-' + endDate[0];

                    var html = '<tr data-key="'+(ev.id!= undefined? ev.id : '')+'"><td>'+(tblLength+index+1)+'</td><td>'+schDate+', '+schTime+'</td><td>'+endDate+', '+endTime+'</td><td>'+day+'</td><td>'+ev.title+'</td><td><a class="btn btn-info btn-xs" href="/time-track/schedule/view?id='+ev.id+'" title="View" aria-label="View" data-pjax="0"><i class="fa-fw fas fa-eye" aria-hidden=""></i></a> <a class="btn btn-warning btn-xs" href="/time-track/schedule/update?id='+ev.id+'" title="Update" aria-label="Update" data-pjax="0"><i class="fa-fw fas fa-edit" aria-hidden=""></i></a> </td></tr>';
                    //<td>'+(ev.id!= undefined? ev.id : '')+'</td>
                    table.append(html);  
                })

            }
        }
    ],
        // loading: function(bool) {
        //     if (bool){
        //         alert('I am populating the calendar with events');
        //         // events = $(this).fullCalendar('clientEvents');
        //         // for(var i in events)
        //         // {
        //         //     console.log(events[i].title);
        //         // }
        //     }
        //     else{
        //         alert('W00t, I have finished!');
        //         alert(this.getEvents().length+" events found");
        //         // bind to all your events here
        //     }
        // },
    });

    pcalendar.render();
    // alert(pcalendar.getEvents().length+" events found");
    // calendar.next();
    
});
</script>
