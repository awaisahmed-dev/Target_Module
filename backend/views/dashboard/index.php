<?php
/**
 * @var yii\web\View $this
 */

use rmrevin\yii\fontawesome\FAS;
use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\bootstrap4\Html;
use yii\helpers\ArrayHelper;

$this->title = Yii::t('backend', 'Time Tracking Application Dashboard');
?>

<?php \yii\widgets\Pjax::begin() ?>

<!-- Stats Widgets Row -->
<div class="row mb-4">
    <!-- Active Providers -->
    <div class="col-lg-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $totalActiveProviders ?> / <?= $totalProviders ?></h3>
                <p>Active Providers</p>
            </div>
            <div class="icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <a href="/time-track/provider" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Active Clinic Groups -->
    <div class="col-lg-4">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $activeClinicGroupCount ?> / <?= $totalClients ?></h3>
                <p>Active Clinic Groups</p>
            </div>
            <div class="icon">
                <i class="fas fa-hospital"></i>
            </div>
            <a href="/time-track/client" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Active Locations -->
    <div class="col-lg-4">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3><?= $activeLocationCount ?> / <?= $totalLocations ?></h3>
                <p>Active Locations/Sites</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <a href="/general-options/location" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <!-- Bar Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title text-white">Providers by State</h3>
            </div>
            <div class="card-body">
                <canvas id="barChart"
                    style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Pie Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-danger">
                <h3 class="card-title text-white">Providers by Title</h3>
            </div>
            <div class="card-body">
                <canvas id="pieChart"
                    style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $totalSubmittedTimesheets ?></h3>
                <p>Total Submitted Time Enteries</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $totalActiveProvidersTimesheets ?></h3>
                <p>Total Active Providers' TimeEnteries</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-check"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $pendingTimesheetsCount ?></h3>
                <p>Pending Time Enteries (Last 30 Days)</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">Pending Providers' Time Enteries Data</h3>
    </div>
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $pendingTimesheets,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'provider_name',
                    'label' => 'Provider Name',
                    'format' => 'text',
                ],
               
                [
                    'attribute' => 'is_approved',
                    'label' => 'Approval Status',
                    'format' => 'raw',
                    'value' => function ($model) {
                                return Html::tag('span', 'Pending', ['class' => 'badge bg-warning']);
                            },
                ],
            ],
        ]); ?>
    </div>

</div>
<!-- Widgets Row -->
<!-- Widgets & Charts Row -->
<!-- Widgets Row (Numbers) -->
<div class="row">
    <!-- Timesheet Total Amount Submitted -->
    <div class="col-lg-6 col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>$<?= number_format($totalAmountSubmitted, 2) ?></h3>
                <p>Total Amount Submitted/Invoiced to Client</p>
            </div>
            <div class="icon">
                <i class="fa fa-dollar"></i>
            </div>
        </div>
    </div>

    <!-- Hours Invoiced to Clinic/Client Prior Month -->
    <div class="col-lg-6 col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= number_format($totalHoursInvoicedPriorMonth, 2) ?> hrs</h3>
                <p>Hours Invoiced (Prior Month)</p>
            </div>
            <div class="icon">
                <i class="fa fa-clock-o"></i>
            </div>
        </div>
    </div>
</div>

<!-- Bar Chart Row -->
<div class="row mt-4">
    <!-- Total Amount by Month Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white">Total Amount by Month for Last 12 Months</h3>
            </div>
            <div class="card-body">
                <canvas id="invoiceBarChart" style="min-height: 300px; height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Hours Invoiced Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title text-white">Hours Invoiced - Last 12 Months</h3>
            </div>
            <div class="card-body">
                <canvas id="hoursInvoicedBarChart" style="min-height: 300px; height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <!-- Amount Due to Providers Prior Month -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>$<?= number_format($totalAmountDuePriorMonth, 2) ?></h3>
                <p>Amount Due to Providers (Prior Month)</p>
            </div>
            <div class="icon">
                <i class="fa fa-money"></i>
            </div>
        </div>
    </div>
</div>

<!-- Bar Chart Row -->
<div class="row mt-4"> 
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white">Amount Due to Providers - Last 12 Months</h3>
            </div>
            <div class="card-body">
                <canvas id="duePaymentsBarChart" style="min-height: 300px; height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="card">
        <div class="card-header bg-danger">
            <h3 class="card-title text-white">Credential Expiry in 30/60/90 Days</h3>
        </div>
        <div class="card-body">
            <canvas id="credentialExpiryBarChart" style="min-height: 300px; height: 300px;"></canvas>
        </div>
    </div>
</div>

<table class="table table-striped mt-4">
    <thead>
        <tr>
            <th>Provider Name</th>
            <th>Expiry Date</th>
            <th>Category</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($expiryDetails as $detail) : ?>
            <tr>
                <td><?= htmlspecialchars($detail['name']); ?></td>
                <td><?= date('m/d/Y', strtotime($detail['expiry_date'])); ?></td>
                <td><?= htmlspecialchars($detail['category']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="row">
    <!-- Amount Due to Providers Prior Month -->
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>$<?= number_format($priorMonthTotal, 2) ?></h3>
                <p>Amount Due to Providers (Prior Month)</p>
            </div>
            <div class="icon">
                <i class="fa fa-money"></i>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-6">
    <div class="card">
        <div class="card-header bg-primary">
            <h3 class="card-title text-white">Time Enteries Amount Submitted</h3>
        </div>
        <div class="card-body">
            <canvas id="timesheetBarChart" style="min-height: 300px; height: 300px;"></canvas>
        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header bg-primary text-white">
        <strong>Fee Breakdown (Last 12 Months)</strong>
    </div>
    <div class="card-body">
        <canvas id="feeBreakdownChart" height="120"></canvas>
    </div>
</div>

<script>
    const feeBreakdownCtx = document.getElementById('feeBreakdownChart').getContext('2d');
    const feeBreakdownChart = new Chart(feeBreakdownCtx, {
        type: 'bar',
        data: {
            labels: <?= $feeChartLabels ?>,
            datasets: <?= $feeChartDatasets ?>
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: { mode: 'index', intersect: false },
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });
</script>

<?php \yii\widgets\Pjax::end() ?>

<?php
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js', ['position' => \yii\web\View::POS_HEAD]);


$stateData = json_encode(array_column($providersByState, 'state'));
$stateCounts = json_encode(array_column($providersByState, 'count'));
$titleData = json_encode(array_column($providersByTitle, 'surname'));
$titleCounts = json_encode(array_column($providersByTitle, 'count'));
$duePaymentsChartLabels = json_encode($duePaymentsChartLabels);
$duePaymentsChartData = json_encode($duePaymentsChartData);


$this->registerJs("
    window.chartData = {
        stateData: $stateData, 
        stateCounts: $stateCounts, 
        titleData: $titleData, 
        titleCounts: $titleCounts
    };

    window.invoiceChartData = {
        data: $barChartData,
        labels: $barChartLabels
    };
    window.duePaymentsChartData = {
        data: $duePaymentsChartData,
        labels: $duePaymentsChartLabels
    };
     window.hoursInvoicedChartData = {
        data: " . json_encode($hoursInvoicedChartData) . ",
        labels: " . json_encode($hoursInvoicedChartLabels) . "
    };
   window.expiryChartData = {
        data: " . json_encode(array_values($expiryChartData)) . ",
        labels: " . json_encode($expiryChartLabels) . ",
        colors: " . json_encode($expiryColors) . "
    };
    window.timesheetChartData = {
        data: " . json_encode($timesheetChartData) . ",
        labels: " . json_encode($timesheetChartLabels) . "
    };
", \yii\web\View::POS_HEAD);

?>

