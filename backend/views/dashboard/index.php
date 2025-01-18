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
                <h3><?= $totalActiveProviders ?></h3>
                <p>Active Providers</p>
            </div>
            <div class="icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Active Clinic Groups -->
    <div class="col-lg-4">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $activeClinicGroupCount ?></h3>
                <p>Active Clinic Groups</p>
            </div>
            <div class="icon">
                <i class="fas fa-hospital"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <!-- Active Locations -->
    <div class="col-lg-4">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3><?= $activeLocationCount ?></h3>
                <p>Active Locations/Sites</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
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
                <canvas id="barChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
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
                <canvas id="pieChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<?php \yii\widgets\Pjax::end() ?>

<?php
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js', ['position' => \yii\web\View::POS_HEAD]);
?>

<?php
$stateData = json_encode(array_column($providersByState, 'state'));
$stateCounts = json_encode(array_column($providersByState, 'count'));
$titleData = json_encode(array_column($providersByTitle, 'title'));
$titleCounts = json_encode(array_column($providersByTitle, 'count'));

$js = <<<JS
document.addEventListener('DOMContentLoaded', function () {
    // Bar Chart
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: $stateData,
            datasets: [{
                label: 'Number of Providers',
                data: $stateCounts,
                backgroundColor: 'rgba(40, 167, 69, 0.8)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Pie Chart
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: $titleData,
            datasets: [{
                data: $titleCounts,
                backgroundColor: [
                    '#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de',
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    display: true
                }
            }
        }
    });
});
JS;

$this->registerJs($js, \yii\web\View::POS_END);
?>