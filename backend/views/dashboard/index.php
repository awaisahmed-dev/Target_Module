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
<!-- Summary Widgets: Providers, Clients, Locations -->
<div class="row mb-4">
    <div class="col-lg-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $totalActiveProviders ?> / <?= $totalProviders ?></h3>
                <p>Active Providers</p>
            </div>
            <div class="icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <a href="/time-track/provider" class="small-box-footer">Provider's Listing <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $activeClinicGroupCount ?> / <?= $totalClients ?></h3>
                <p>Active Clinic Groups</p>
            </div>
            <div class="icon">
                <i class="fas fa-hospital"></i>
            </div>
            <a href="/time-track/client" class="small-box-footer">Client's Listing <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3><?= $activeLocationCount ?> / <?= $totalLocations ?></h3>
                <p>Active Locations/Sites</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <a href="/general-options/location" class="small-box-footer">Location's Listing <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<!-- Time Entry Stats -->
<div class="row mb-4">
    <div class="col-lg-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $totalSubmittedTimesheets ?></h3>
                <p>Total Submitted Time Enteries(Current Month)</p>
                  
                </p>
            </div>
            <div class="icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <a id="time-entry-more-info" href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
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
            <a  class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $pendingTimesheetsCount ?></h3>
                <p>Pending Time Enteries (Prior Month)</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <a id="last-month-time-entry" href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<!-- Chart Row: Providers by State and Title -->
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title">Providers by State</h3>
            </div>
            <div class="card-body">
                <canvas id="barChart" style="min-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">Providers by Title</h3>
            </div>
            <div class="card-body d-flex justify-content-center">
                <canvas id="pieChart" ></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title d-flex justify-content-between w-100">
            <span>Pending Providers' Time Entries Data</span>
            <!-- Collapsible Toggle Button -->
            <button class="btn btn-sm btn-light" type="button" data-card-widget="collapse" aria-expanded="false">
                <i class="fas fa-chevron-down"></i>
            </button>
        </h3>
    </div>
    <div class="card-body collapse">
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
<!-- Summary Financials -->
<div class="row mb-4">
    <div class="col-md-6">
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

    <div class="col-md-6">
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

    <div class="col-md-3">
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

    <!-- <div class="col-md-3">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>$<?= number_format($priorMonthTotal, 2) ?></h3>
                <p>Amount Due to Providers (Prior Month)</p>
            </div>
            <div class="icon">
                <i class="fa fa-money"></i>
            </div>
        </div>
    </div> -->
</div>

<!-- Chart Row: Invoice and Hours -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Total Amount Submitted by Month for Last 12 Months</h3>
            </div>
            <div class="card-body">
                <canvas id="invoiceBarChart" style="min-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title">Hours Invoiced - Last 12 Months</h3>
            </div>
            <div class="card-body">
                <canvas id="hoursInvoicedBarChart" style="min-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart Row: Due Amount and Credential Expiry -->
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Amount Due to Providers - Last 12 Months</h3>
            </div>
            <div class="card-body">
                <canvas id="duePaymentsBarChart" style="min-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Credential Expiry Chart & Table (Grouped Together) -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">Credential Expiry in 30/60/90 Days</h3>
            </div>
            <div class="card-body">
                <canvas id="credentialExpiryBarChart" style="min-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <strong>Credential Expiry Details</strong>
            </div>
            <div class="card-body">
                <table class="table table-striped">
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
            </div>
        </div>
    </div>
</div>

<!-- Fee Breakdown Chart -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <strong>Provider Breakdown (Last 12 Months)</strong>
    </div>
    <div class="card-body">
        <canvas id="feeBreakdownChart" height="120"></canvas>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <strong>Client Charge Breakdown (Last 12 Months)</strong>
    </div>
    <div class="card-body">
        <canvas id="clientBreakdownChart" height="120"></canvas>
    </div>
</div>

<?php if (!empty($providerPerformanceTableData)): ?>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Comparative to Top Performer Provider (Total Hours)</strong>
        </div>
        <div class="card-body">
            <canvas id="providerPerformanceChart" height="120"></canvas>

            <hr>

            <table class="table table-bordered mt-4 text-center">
                <thead>
                    <tr>
                        <th>Last Month</th>
                        <th>Prior Month</th>
                        <th>This Year</th>
                        <th>Last Year</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= round($providerPerformanceTableData['lastMonth']['me']) ?> Hrs / <?= round($providerPerformanceTableData['lastMonth']['top']) ?> Hrs</td>
                        <td><?= round($providerPerformanceTableData['priorMonth']['me']) ?> Hrs / <?= round($providerPerformanceTableData['priorMonth']['top']) ?> Hrs</td>
                        <td><?= round($providerPerformanceTableData['thisYear']['me']) ?> Hrs / <?= round($providerPerformanceTableData['thisYear']['top']) ?> Hrs</td>
                        <td><?= round($providerPerformanceTableData['lastYear']['me']) ?> Hrs / <?= round($providerPerformanceTableData['lastYear']['top']) ?> Hrs</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script> 
        window.providerPerformanceLabels = JSON.parse('<?= $providerPerformanceLabels ?>');
        window.providerPerformanceDatasets = JSON.parse('<?= $providerPerformanceDatasets ?>');

        console.log('Labels:', window.providerPerformanceLabels);
        console.log('Datasets:', window.providerPerformanceDatasets);
    </script>
<?php endif; ?>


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
window.feeBreakdownChartData = {
    labels: " . $feeChartLabels . ",
    data: " . $feeChartDatasets . "
};
 
window.clientBreakdownChartData = {
        labels: ". $clientChartLabels . ",
        data: ".$clientChartDatasets . "
    };

     
", \yii\web\View::POS_HEAD);

?>

