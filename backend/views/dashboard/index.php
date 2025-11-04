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

<!-- Dashboard Main Container -->
<div class="dashboard-container">

    <?php if ($pendingTimeoff > 0): ?><div class='alert alert-warning shadow'> <?php echo $pendingTimeoff; ?> Pending Time Off Requests, waiting for approval. <a href="/time-track/time-off?sort=approved_by&TimeOffSearch[status]=1" class="btn btn-sm btn-primary">View</a></div><?php endif; ?>

    <!-- Dashboard Header Card -->
    <div class="card mb-4">
        <div class="card-header bg-gradient-primary text-white">
            <h3 class="card-title">
                <i class="fas fa-tachometer-alt mr-2"></i>
                <?= $this->title ?>
            </h3>
        </div>
        <div class="card-body p-0">
            <!-- Key Metrics Section -->
            <div class="p-3">
                <!-- Summary Widgets: Providers, Clients, Locations -->
                <div class="row mb-4">
                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-success">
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
                        <div class="small-box bg-gradient-primary">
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
                        <div class="small-box bg-gradient-secondary">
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
                        <div class="small-box bg-gradient-info">
                            <div class="inner">
                                <h3><?= $totalSubmittedTimesheets ?></h3>
                                <p>Total Submitted Time Entries(Current Month)</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <a id="time-entry-more-info" href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-success">
                            <div class="inner">
                                <h3><?= $totalActiveProvidersTimesheets ?></h3>
                                <p>Total Active Providers' TimeEnteries</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <a class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="small-box bg-gradient-warning">
                            <div class="inner">
                                <h3><?= $pendingTimesheetsCount ?></h3>
                                <p>Pending Time Entries (Prior Month)</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <a id="last-month-time-entry" href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary Section -->
    <div class="card mb-4">
        <div class="card-header bg-gradient-success text-white">
            <h3 class="card-title">
                <i class="fas fa-dollar-sign mr-2"></i>
                Financial Summary
            </h3>
            <div class="card-tools">
                <button class="btn btn-sm btn-light mr-2" type="button" data-card-widget="collapse" aria-expanded="false">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="info-box bg-gradient-info">
                        <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Amount Submitted/Invoiced to Client</span>
                            <span class="info-box-number">$<?= number_format($totalAmountSubmitted, 2) ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box bg-gradient-info">
                        <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Hours Invoiced (Prior Month)</span>
                            <span class="info-box-number"><?= number_format($totalHoursInvoicedPriorMonth, 2) ?> hrs</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box bg-gradient-warning">
                        <span class="info-box-icon"><i class="fas fa-money-bill"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Amount Due to Providers (Prior Month)</span>
                            <span class="info-box-number">$<?= number_format($totalAmountDuePriorMonth, 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Analytics Tabs -->
    <div class="card mb-4">
        <div class="card-header bg-gradient-primary text-white p-2">
            <h3 class="card-title">
                <i class="fas fa-user mr-2"></i>
                Provider Statistics
            </h3>
            <div class="card-tools">
                <button class="btn btn-sm btn-light mr-3" type="button" data-card-widget="collapse" aria-expanded="false">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs card-header-tabs m-2" id="dashboardTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active text-dark" id="provider-tab" data-toggle="tab" href="#provider-charts" role="tab">
                        <i class="fas fa-users mr-2"></i>Provider Statistics
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" id="financial-tab" data-toggle="tab" href="#financial-charts" role="tab">
                        <i class="fas fa-chart-line mr-2"></i>Financial Analytics
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" id="credential-tab" data-toggle="tab" href="#credential-charts" role="tab">
                        <i class="fas fa-id-card mr-2"></i>Credential Tracking
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" id="breakdown-tab" data-toggle="tab" href="#breakdown-charts" role="tab">
                        <i class="fas fa-chart-pie mr-2"></i>Breakdown Analytics
                    </a>
                </li>
            </ul>


            <div class="tab-content">
                <!-- Provider Statistics Tab -->
                <div class="tab-pane fade show active" id="provider-charts" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-gradient-success text-white">
                                    <h3 class="card-title">Providers by State</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="barChart" style="min-height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-gradient-danger text-white">
                                    <h3 class="card-title">Providers by Title</h3>
                                </div>
                                <div class="card-body d-flex justify-content-center">
                                    <canvas id="pieChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <pre>
<!-- Debug Info:
providerPerformanceLabels = <?= htmlspecialchars($providerPerformanceLabels) ?> 
providerPerformanceDatasets = <?= htmlspecialchars($providerPerformanceDatasets) ?>-->
</pre>
                    <?php if (!empty($providerPerformanceTableData)): ?>
                        <div class="card shadow-sm mt-4">
                            <div class="card-header bg-gradient-primary text-white">
                                <strong>Comparative to Top Performer Provider (Total Hours)</strong>
                                <div class="card-tools">
                                    <button class="btn btn-sm btn-light mr-3" type="button" data-card-widget="collapse" aria-expanded="false">
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-body">
                                <?php if (Yii::$app->user->role == 'trackAdmin'): ?>
                                    <?= Html::a('<i class="fas fa-sync"></i> Refresh Data', ['refresh-performance-cache'], [
                                        'class' => 'btn btn-sm btn-primary',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to refresh the performance cache?',
                                            'method' => 'post',
                                        ],
                                    ])

                                    ?>
                                <?php endif; ?>
                                <canvas id="providerPerformanceChart" height="120"></canvas>

                                <hr>

                                <table class="table table-bordered mt-4 text-center">
                                    <thead>
                                        <tr class="bg-light">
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
                    <?php endif; ?>
                </div>

                <!-- Financial Analytics Tab -->
                <div class="tab-pane fade" id="financial-charts" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-gradient-primary text-white">
                                    <h3 class="card-title">Total Amount Submitted by Month for Last 12 Months</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="invoiceBarChart" style="min-height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-gradient-success text-white">
                                    <h3 class="card-title">Hours Invoiced - Last 12 Months</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="hoursInvoicedBarChart" style="min-height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-gradient-primary text-white">
                            <h3 class="card-title">Amount Due to Providers - Last 12 Months</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="duePaymentsBarChart" style="min-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Credential Tracking Tab -->
                <div class="tab-pane fade" id="credential-charts" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-gradient-danger text-white">
                                    <h3 class="card-title">Credential Expiry in 30/60/90 Days</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="credentialExpiryBarChart" style="min-height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card shadow-sm">
                                <div class="card-header bg-gradient-secondary text-white">
                                    <strong>Credential Expiry Details</strong>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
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
                    </div>
                </div>

                <!-- Breakdown Analytics Tab -->
                <div class="tab-pane fade" id="breakdown-charts" role="tabpanel">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-gradient-primary text-white">
                            <strong>Provider Breakdown (Last 12 Months)</strong>
                        </div>
                        <div class="card-body">
                            <canvas id="feeBreakdownChart" height="120"></canvas>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-gradient-success text-white">
                            <strong>Client Charge Breakdown (Last 12 Months)</strong>
                        </div>
                        <div class="card-body">
                            <canvas id="clientBreakdownChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-gradient-success text-white p-2">
            <h3 class="card-title">
                <i class="fas fa-user ml-2"></i>
                Progress Feedback Reports
            </h3>
            <div class="card-tools">
                <button class="btn btn-sm btn-light mr-3" type="button" data-card-widget="collapse" aria-expanded="false">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    echo $this->render(
                        'progress-feedback-reports',
                        [
                            'monthlyReport' => $monthlyReport,
                            'reportBy' => $reportBy,
                            'lastMonthlReportSUM' => $lastMonthlReportSUM,
                            'pastMonthsStats' => $pastMonthsStats,
                            'pastMonthsProviderStats' => $pastMonthsProviderStats,
                            'pastMonthsClinicStats' => $pastMonthsClinicStats,
                            'pastMonthsLocationStats' => $pastMonthsLocationStats
                        ]
                    );
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Pending Timesheet Data -->
    <div class="card mb-4">
        <div class="card-header bg-gradient-warning text-white">
            <h3 class="card-title d-flex justify-content-between w-100">
                <span><i class="fas fa-clock mr-2"></i>Pending Providers' Time Entries Data</span>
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
</div>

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
        labels: " . $clientChartLabels . ",
        data: " . $clientChartDatasets . "
    };

    
", \yii\web\View::POS_HEAD);

if (!empty($providerPerformanceTableData)) {
    $this->registerJs("
        window.providerPerformanceLabels = JSON.parse('$providerPerformanceLabels');
        window.providerPerformanceDatasets = JSON.parse('$providerPerformanceDatasets');
    ", \yii\web\View::POS_HEAD);
}
?>