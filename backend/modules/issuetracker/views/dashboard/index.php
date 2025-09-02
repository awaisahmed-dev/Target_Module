<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $ticketsByStatus array */
/* @var $ticketsByType array */
/* @var $ticketsByPriority array */
/* @var $completionStats array */
/* @var $ticketsByUser array */
/* @var $recentActivity array */
/* @var $overallStats array */

$this->title = 'Issue Tracker Dashboard';
$this->params['breadcrumbs'][] = $this->title;

// Register Chart.js from CDN
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js', ['position' => \yii\web\View::POS_HEAD]);
?>

<div class="dashboard-index">
    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>

    <!-- Overall Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <h2><?= $overallStats['total_tickets'] ?></h2>
                    <p class="card-text">Total Tickets</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h2><?= $overallStats['open_tickets'] ?></h2>
                    <p class="card-text">Open Tickets</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h2><?= $overallStats['in_progress_tickets'] ?></h2>
                    <p class="card-text">In Progress</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h2><?= $overallStats['completed_tickets'] ?></h2>
                    <p class="card-text">Completed</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center bg-secondary text-white">
                <div class="card-body">
                    <h2><?= $overallStats['completion_rate'] ?>%</h2>
                    <p class="card-text">Completion Rate</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center bg-dark text-white">
                <div class="card-body">
                    <h2><?= $overallStats['avg_resolution_days'] ?></h2>
                    <p class="card-text">Avg Resolution (Days)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Completion Statistics -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Tickets Completed</h4>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="completion-stat">
                                <h3 class="text-success"><?= $completionStats['this_week'] ?></h3>
                                <p>This Week</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="completion-stat">
                                <h3 class="text-info"><?= $completionStats['last_week'] ?></h3>
                                <p>Last Week</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="completion-stat">
                                <h3 class="text-primary"><?= $completionStats['this_month'] ?></h3>
                                <p>This Month</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="completion-stat">
                                <h3 class="text-warning"><?= $completionStats['this_year'] ?></h3>
                                <p>This Year</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Status Chart -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Tickets by Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>

        <!-- Type Chart -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Tickets by Type</h5>
                </div>
                <div class="card-body">
                    <canvas id="typeChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>

        <!-- Priority Chart -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Tickets by Priority</h5>
                </div>
                <div class="card-body">
                    <canvas id="priorityChart" width="400" height="400"></canvas>
                </div>
            </div>
        </div>
    </div>

    

    <!-- Data Tables Row -->
    <div class="row">
        <!-- Tickets by User -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Tickets by User</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Total</th>
                                    <th>Open</th>
                                    <th>In Progress</th>
                                    <th>Completed</th>
                                    <th>Completion Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ticketsByUser as $user): ?>
                                    <?php 
                                        $completionRate = $user['total_tickets'] > 0 ? 
                                            round(($user['completed_tickets'] / $user['total_tickets']) * 100, 1) : 0;
                                    ?>
                                    <tr>
                                        <td><?= Html::encode($user['username'] ?? 'Unknown User') ?></td>
                                        <td><span class="badge badge-primary"><?= $user['total_tickets'] ?></span></td>
                                        <td><span class="badge badge-warning"><?= $user['open_tickets'] ?></span></td>
                                        <td><span class="badge badge-info"><?= $user['in_progress_tickets'] ?></span></td>
                                        <td><span class="badge badge-success"><?= $user['completed_tickets'] ?></span></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" 
                                                     style="width: <?= $completionRate ?>%"
                                                     title="<?= $completionRate ?>%">
                                                    <?= $completionRate ?>%
                                                </div>
                                            </div>
                                        </td>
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

<style>
.completion-stat {
    padding: 15px;
    border-radius: 8px;
    background-color: #f8f9fa;
    margin: 5px;
}

.activity-item:last-child {
    border-bottom: none !important;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.progress {
    background-color: #e9ecef;
}

.dashboard-index .row {
    margin-bottom: 20px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Chart
    const statusData = <?= json_encode($ticketsByStatus) ?>;
    const statusLabels = statusData.map(item => item.status);
    const statusCounts = statusData.map(item => parseInt(item.count));
    
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: [
                    '#ffc107', // warning - open
                    '#17a2b8', // info - in progress
                    '#28a745', // success - completed
                    '#dc3545', // danger - rejected
                    '#6c757d'  // secondary - other
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Type Chart
    const typeData = <?= json_encode($ticketsByType) ?>;
    const typeLabels = typeData.map(item => item.type);
    const typeCounts = typeData.map(item => parseInt(item.count));
    
    new Chart(document.getElementById('typeChart'), {
        type: 'pie',
        data: {
            labels: typeLabels,
            datasets: [{
                data: typeCounts,
                backgroundColor: [
                    '#007bff', // primary
                    '#28a745', // success
                    '#ffc107', // warning
                    '#dc3545', // danger
                    '#17a2b8', // info
                    '#6f42c1'  // purple
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Priority Chart
    const priorityData = <?= json_encode($ticketsByPriority) ?>;
    const priorityLabels = priorityData.map(item => item.priority);
    const priorityCounts = priorityData.map(item => parseInt(item.count));
    
    new Chart(document.getElementById('priorityChart'), {
        type: 'bar',
        data: {
            labels: priorityLabels,
            datasets: [{
                label: 'Tickets',
                data: priorityCounts,
                backgroundColor: [
                    '#dc3545', // critical - red
                    '#fd7e14', // high - orange
                    '#ffc107', // medium - yellow
                    '#28a745', // low - green
                    '#6c757d'  // other - gray
                ]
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
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Load and display trend chart
    fetch('<?= Url::to(['dashboard/trend-chart']) ?>')
        .then(response => response.json())
        .then(data => {
            const trendLabels = data.map(item => item.month);
            const createdData = data.map(item => item.created);
            const completedData = data.map(item => item.completed);
            
            new Chart(document.getElementById('trendChart'), {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [
                        {
                            label: 'Created',
                            data: createdData,
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.1)',
                            fill: true
                        },
                        {
                            label: 'Completed',
                            data: completedData,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            fill: true
                        }
                    ]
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
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error loading trend data:', error);
        });
});

setInterval(function() {
    location.reload();
}, 300000);
</script>