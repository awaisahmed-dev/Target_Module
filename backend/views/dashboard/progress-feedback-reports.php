<?php
/**
 * @author Jawwad Ahmed <jawwad.software@gmail.com>
 * @var yii\web\View $this
 */

use rmrevin\yii\fontawesome\FAS;

use yii\data\ActiveDataProvider;

use yii\grid\GridView;
use yii\bootstrap4\Html;
use yii\helpers\ArrayHelper;
use yii\data\ArrayDataProvider;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
use backend\modules\general_options\models\Location;

use yii\bootstrap4\ActiveForm;


if(!$this->title) Yii::t('backend', 'Service Feedback Reports');
$this->params['breadcrumbs'][] = ['label' => 'Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$icons = [
    'user' => FAS::icon('user', ['bg-blue'])
];

$formatter = Yii::$app->formatter;
// $reportBy = Yii::$app->request->get('reportBy');

$dataProvider = new ArrayDataProvider([
            'key'=>'id',
            'allModels' => ($monthlyReport),
            'sort' => [
                'attributes' => [$reportBy, 'hours', 'scheduled', 'new', 'follow_up', 'no_show_new', 'no_show', 'canceled', 'selected_month'],
                'defaultOrder' => [
                    'hours' => SORT_DESC    ,
                ],
            ],
            'pagination' => [
                'pageSize' => 50,
            ],
    ]);
?>
<div class="progress-feedback-reports-index">
    <div class="card">
        <?php if( Yii::$app->controller->action->id == 'progress-feedback-reports'): ?>
          <div class="card-header">
          
              <?php $form = ActiveForm::begin([ 
              'action' => ['/dashboard/progress-feedback-reports?reportBy='.$reportBy.'&selectedLocation='.$selectedLocation], 
              'method' => 'get',
              ]); ?>
                <?php //echo Html::a('Create Provider', ['create'], ['class' => 'btn btn-success']) ?>
                <div class="row">
                  
                  <div class="col-md-3">
                      
                      <div class="dropdown">
                        <a class="btn btn-success"  href="/dashboard/progress-feedback-reports"><i class="fas fa-home"></i></a>
                        <button class="btn btn-success dropdown-toggle" type="button" data-toggle="dropdown">Report By
                        <span class="caret"></span></button>
                        <ul class="dropdown-menu">
                          <li class="p-2  border-bottom"><a class="text-success"  href="/dashboard/progress-feedback-reports?reportBy=provider_id">Provider</a></li>
                          <li class="p-2  border-bottom"><a class="text-success" href="/dashboard/progress-feedback-reports?reportBy=location_id">Location</a></li>
                          <li class="p-2  border-bottom"><a class="text-success" href="/dashboard/progress-feedback-reports?reportBy=clinic_id">Clinic</a></li>
                          <!-- <li><a href="#">JavaScript</a></li> -->
                        </ul>
                    </div>
                      <!-- <a class="btn btn-success" href="/dashboard/progress-feedback-reports?reportBy=provider_id">Provider</a>
                      <a class="btn btn-success" href="/dashboard/progress-feedback-reports?reportBy=location_id">Location</a> -->
                  </div>
                  <div class="col-md-2">
                          <?php echo Html::dropDownList('selectedProvider',Yii::$app->request->get('selectedProvider'), ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->all(), 'id', 'title'),  [
                          'prompt' => 'Select Provider',
                          'class' => 'form-control',
                          'id' => 'selectedProvider'
                      ]); ?>
                  </div>
                  <div class="col-md-1">
                          <?php echo Html::dropDownList('selectedClient',Yii::$app->request->get('selectedClient'), ArrayHelper::map(Client::find()->orderBy(['title' => SORT_ASC])->all(), 'id', 'title'), [
                          'prompt' => 'Clinic',
                          'class' => 'form-control',
                          'id' => 'selectedClient'
                      ]); ?>
                  </div>
                  <div class="col-md-1">
                          <?php echo Html::dropDownList('selectedLocation',Yii::$app->request->get('selectedLocation'), ArrayHelper::map(Location::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name'), [
                          'prompt' => 'Location',
                          'class' => 'form-control',
                          'id' => 'selectedLocation'
                      ]); ?>
                  </div>
                  
                  <div class="col-md-2">

                  <?php $selectedMonth = Yii::$app->request->get('_month')? Yii::$app->request->get('_month') : '';?>
                  <?php echo Html::dropDownList('_month', $selectedMonth, Yii::$app->params['_months'], [
                      'prompt' => 'Month',  //'required' => true,
                      'class' => 'form-control',
                      'id' => 'month'
                  ]); ?>
                  </div>
                  <div class="col-md-1 ">
                
                  <?php 
                      $selectedQuarter = Yii::$app->request->get('_quarter')? Yii::$app->request->get('_quarter') :'';
                      $quarters = range(1, 4);
                  ?>
                  <?php echo Html::dropDownList('_quarter', $selectedQuarter ?: '', array_combine($quarters, $quarters), [
                      'prompt' => 'Quarter',  
                      'class' => 'form-control',
                      'id' => 'quarter'
                  ]); ?>
                  </div>
                  <div class="col-md-1 ">
                  <?php 
                      $selectedYear = Yii::$app->request->get('_year')? Yii::$app->request->get('_year') : date('Y');
                      $years = range(2022, 2025);
                  ?>
                  <?php echo Html::dropDownList('_year', $selectedYear ?: '', array_combine($years, $years), [
                      'prompt' => 'Year',  'required' => true,
                      'class' => 'form-control',
                      'id' => 'year'
                  ]); ?>
                  </div>
                  <div class="col-md-1 ">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
          
              <?php ActiveForm::end(); ?>
          </div>
        </div>
          <?php endif; ?>
        <div class="card-body p-0">
          <?php //if(!Yii::$app->request->get('selectedProvider') and !Yii::$app->request->get('selectedLocation')): ?>    
            <div class="row m-3">
              <?php if(
                        (!Yii::$app->request->get('selectedProvider') and Yii::$app->request->get('reportBy') == 'provider_id')
                        or
                        (!Yii::$app->request->get('selectedLocation') and Yii::$app->request->get('reportBy') == 'location_id')

                      ): ?> 
                <div class="col-lg-4 col-md-6 col-12">
                <!-- small box -->
                <div class="small-box bg-primary">
                  <div class="inner">
                    <h3><?php echo count($monthlyReport);?></h3>

                    <p>Active <?php echo $reportBy=='provider_id'?'Providers':'Locations'?> in <?php echo  Yii::$app->request->get('_month')? date('F Y', strtotime("01-".Yii::$app->request->get('_month')."-". Yii::$app->request->get('_year'))): (Yii::$app->request->get('_year')? Yii::$app->request->get('_year'):date('Y'));?></p>
                  </div>
                  <div class="icon">
                    <i class="ion ion-stats-bars"></i>
                  </div>
                  <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                </div>
              </div>
              <?php endif?>
                <div class="col-lg-4 col-md-6 col-12">
                <!-- small box -->
                <div class="small-box bg-success">
                  <div class="inner">
                    <h3><?php echo $lastMonthlReportSUM['hours'];?></h3>

                    <p>Hours in <?php  echo  Yii::$app->request->get('_month')? date('F Y', strtotime("01-".Yii::$app->request->get('_month')."-". Yii::$app->request->get('_year'))): (Yii::$app->request->get('_year')? Yii::$app->request->get('_year'):date('Y'));?></p>
                  </div>
                  <div class="icon">
                    <i class="ion ion-stats-bars"></i>
                  </div>
                  <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                </div>
              </div>
                <div class="col-lg-4 col-12">
                <!-- small box -->
                <div class="small-box bg-info">
                  <div class="inner">
                    <h3><?php echo $lastMonthlReportSUM['scheduled'];?></h3>

                    <p>Scheduled Patients in <?php echo  Yii::$app->request->get('_month')? date('F Y', strtotime("01-".Yii::$app->request->get('_month')."-". Yii::$app->request->get('_year'))): (Yii::$app->request->get('_year')? Yii::$app->request->get('_year'):date('Y'));?></p>
                  </div>
                  <div class="icon">
                    <i class="ion ion-stats-bars"></i>
                  </div>
                  <!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
                </div>
              </div>
            </div>
          <?php //endif;?>
          
          <input type="hidden" id="pastMonthsStats" value=<?php echo json_encode($pastMonthsStats);?>>
          <input type="hidden" id="pastMonthsProviderStats" value='<?php echo trim(json_encode($pastMonthsProviderStats));?>'>
          <input type="hidden" id="pastMonthsClinicStats" value='<?php echo trim(json_encode($pastMonthsClinicStats));?>'>
          <input type="hidden" id="pastMonthsLocationStats" value='<?php echo trim(json_encode($pastMonthsLocationStats));?>'>
          
          <div class="row">
            <div class="col-lg-6">
              <div class="card">
                    <div class="card-header border-0">
                      <div class="d-flex justify-content-between">
                        <h3 class="card-title">Hours and Scheduled Patients</h3>
                        <!-- <a href="javascript:void(0);">View Report</a> -->
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="d-flex">
                      <!--   <p class="d-flex flex-column">
                          <span class="text-bold text-lg">820</span>
                          <span>Visitors Over Time</span>
                        </p>
                        <p class="ml-auto d-flex flex-column text-right">
                          <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 12.5%
                          </span>
                          <span class="text-muted">Since last week</span>
                        </p> -->
                      </div>
                      <!-- /.d-flex -->

                      <div class="position-relative mb-4">
                        <canvas id="visitors-chart" height="200"></canvas>
                      </div>

                      <!-- <div class="d-flex flex-row justify-content-end">
                        <span class="mr-2">
                          <i class="fas fa-square text-primary"></i> This Week
                        </span>

                        <span>
                          <i class="fas fa-square text-gray"></i> Last Week
                        </span>
                      </div> -->
                    </div>
                  </div>
            </div>
            <div class="col-lg-6">
              <div class="card">
                    <div class="card-header border-0">
                      <div class="d-flex justify-content-between">
                        <h3 class="card-title">Active Providers & Locations</h3>
                        <!-- <a href="javascript:void(0);">View Report</a> -->
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="d-flex">
                      <!--   <p class="d-flex flex-column">
                          <span class="text-bold text-lg">820</span>
                          <span>Visitors Over Time</span>
                        </p>
                        <p class="ml-auto d-flex flex-column text-right">
                          <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 12.5%
                          </span>
                          <span class="text-muted">Since last week</span>
                        </p> -->
                      </div>
                      <!-- /.d-flex -->

                      <div class="position-relative mb-4">
                        <canvas id="provider-n-location-chart" height="200"></canvas>
                      </div>

                      <!-- <div class="d-flex flex-row justify-content-end">
                        <span class="mr-2">
                          <i class="fas fa-square text-primary"></i> This Week
                        </span>

                        <span>
                          <i class="fas fa-square text-gray"></i> Last Week
                        </span>
                      </div> -->
                    </div>
                  </div>
            </div>
          </div>  
          <!-- provider stats start here -->
          <?php if( $reportBy == null or $reportBy == 'provider_id'): ?>
          <div class="row">
            <div class="col-lg-12">
              <div class="card">
                    <div class="card-header border-0">
                      <div class="d-flex justify-content-between">
                        <h3 class="card-title">Patients By Provider</h3>
                        <!-- <a href="javascript:void(0);">View Report</a> -->
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="d-flex">
                      <!--   <p class="d-flex flex-column">
                          <span class="text-bold text-lg">820</span>
                          <span>Visitors Over Time</span>
                        </p>
                        <p class="ml-auto d-flex flex-column text-right">
                          <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 12.5%
                          </span>
                          <span class="text-muted">Since last week</span>
                        </p> -->
                      </div>
                      <!-- /.d-flex -->

                      <div class="position-relative mb-4">
                        <canvas id="patients-by-provider-chart" height="500"></canvas>
                      </div>

                      <!-- <div class="d-flex flex-row justify-content-end">
                        <span class="mr-2">
                          <i class="fas fa-square text-primary"></i> This Week
                        </span>

                        <span>
                          <i class="fas fa-square text-gray"></i> Last Week
                        </span>
                      </div> -->
                    </div>
                  </div>
            </div>
            </div>
            <?php endif;?>
          <!-- clinic stats start here -->
          <?php if( Yii::$app->request->get('reportBy') == null or $reportBy == '' or $reportBy == 'clinic_id'): ?>
            <div class="row">
            <div class="col-lg-12">
              <div class="card">
                    <div class="card-header border-0">
                      <div class="d-flex justify-content-between">
                        <h3 class="card-title">Patients & Hours By Clicnis</h3>
                        <!-- <a href="javascript:void(0);">View Report</a> -->
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="d-flex">
                      <!--   <p class="d-flex flex-column">
                          <span class="text-bold text-lg">820</span>
                          <span>Visitors Over Time</span>
                        </p>
                        <p class="ml-auto d-flex flex-column text-right">
                          <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 12.5%
                          </span>
                          <span class="text-muted">Since last week</span>
                        </p> -->
                      </div>
                      <!-- /.d-flex -->

                      <div class="position-relative mb-4">
                        <canvas id="patients-by-clinic-chart" height="500"></canvas>
                      </div>

                      <!-- <div class="d-flex flex-row justify-content-end">
                        <span class="mr-2">
                          <i class="fas fa-square text-primary"></i> This Week
                        </span>

                        <span>
                          <i class="fas fa-square text-gray"></i> Last Week
                        </span>
                      </div> -->
                    </div>
                  </div>
            </div>
            </div>
          <?php endif; ?>
          <!-- location stats start here -->
          <?php if( Yii::$app->request->get('reportBy') == null or $reportBy == '' or $reportBy == 'location_id'): ?>
            <div class="row">
            <div class="col-lg-12">
              <div class="card">
                    <div class="card-header border-0">
                      <div class="d-flex justify-content-between">
                        <h3 class="card-title">Patients By Location</h3>
                        <!-- <a href="javascript:void(0);">View Report</a> -->
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="d-flex">
                      <!--   <p class="d-flex flex-column">
                          <span class="text-bold text-lg">820</span>
                          <span>Visitors Over Time</span>
                        </p>
                        <p class="ml-auto d-flex flex-column text-right">
                          <span class="text-success">
                            <i class="fas fa-arrow-up"></i> 12.5%
                          </span>
                          <span class="text-muted">Since last week</span>
                        </p> -->
                      </div>
                      <!-- /.d-flex -->

                      <div class="position-relative mb-4">
                        <canvas id="patients-by-location-chart" height="500"></canvas>
                      </div>

                      <!-- <div class="d-flex flex-row justify-content-end">
                        <span class="mr-2">
                          <i class="fas fa-square text-primary"></i> This Week
                        </span>

                        <span>
                          <i class="fas fa-square text-gray"></i> Last Week
                        </span>
                      </div> -->
                    </div>
                  </div>
            </div>
            </div>
          <?php endif; ?>
          <?php if( Yii::$app->controller->action->id == 'progress-feedback-reports'): ?>
                <?php echo GridView::widget([
                    'layout' => "{items}\n{pager}",
                    'options' => [
                        'class' => ['gridview', 'table-responsive'],
                    ],
                    'tableOptions' => [
                        'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                    ],
                    'dataProvider' => $dataProvider,
            //                'filterModel' => $searchModel,
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                        ['attribute'=> $reportBy, 
                        // 'label'=> function($model)  use ($reportBy) {
                        //   if($reportBy == 'provider_id') return 'Provider';
                        //   if($reportBy == 'location_id') return 'Location'; 
                        //   if($reportBy == 'clinic_id') return 'Clinic'; 

                        // }, 
                        'value' => function($model) use ($reportBy) { 
                            if($reportBy == 'provider_id')
                            $title =  Html::a( Provider::findOne($model[$reportBy])->title, '?reportBy=provider_id&selectedLocation=&selectedProvider='.$model[$reportBy]);
                            else if($reportBy == 'location_id')
                            $title = (Location::findOne($model[$reportBy])->name."-".Location::findOne($model[$reportBy])->client->title); 
                            else if($reportBy == 'clinic_id')
                            $title = (Client::findOne($model['client_id'])->title);


                            return $title;
                            }, 
                        'filter' => ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->all(), 'id', 'title'), 
                        'format' => 'html'], 
                        ['attribute' =>  'selected_month', 'value' => function($model) { return Yii::$app->params['_months'][$model['selected_month']]. " " . $model['selected_year']; }, 
                        'visible'=> 
                        (Yii::$app->request->get('selectedProvider')!="" and $reportBy == 'provider_id')
                        or (Yii::$app->request->get('selectedClient')!="" and $reportBy == 'clinic_id')
                        ],
                        'hours:html',
                        ['attribute'=>'scheduled', 'format' => 'html', 'label' => 'Scheduled Pts', 'value' => function($model) { return $model['scheduled']; }, 'filter' => []],
                        ['attribute'=>'new', 'format' => 'html', 'label' => 'New Pts', 'value' => function($model) { return $model['new']; }, 'filter' => []],
                        ['attribute'=>'follow_up', 'format' => 'html', 'label' => 'F/U Pts', 'value' => function($model) { return $model['new']; }, 'filter' => []],
                        
                        'no_show_new',
                        'no_show',
                        ['attribute'=>'canceled', 'format' => 'html', 'label' => 'Canceled Pts', 'value' => function($model) { return $model['canceled']; }, 'filter' => []],
                        
                    ]
                ]);
            ?>
          

        
          <div class="card-footer">
              <?php echo getDataProviderSummary($dataProvider) ?>
          </div>
          <?php endif; ?>
       </div>
    </div>
</div>