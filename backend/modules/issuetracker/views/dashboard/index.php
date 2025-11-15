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
    

    <!-- Overall Statistics Cards -->
    
<div class="row mb-4">
    <div class="col-md-2">
        <!-- Total Tickets - No filter, show all -->
        <a href="<?= \yii\helpers\Url::to(['/issuetracker/issue-tracker/index']) ?>" class="text-decoration-none">
            <div class="card text-center bg-primary text-white card-hover">
                <div class="card-body">
                    <h2><?= $overallStats['total_tickets'] ?></h2>
                    <p class="card-text">Total Tickets</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-2">
        <a href="<?= \yii\helpers\Url::to(['/issuetracker/issue-tracker/index', 'status' => '1']) ?>" class="text-decoration-none">
            <div class="card text-center bg-green text-white card-hover">
                <div class="card-body">
                    <h2><?= $overallStats['open_tickets'] ?></h2>
                    <p class="card-text">Open Tickets</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-2">
        <a href="<?= \yii\helpers\Url::to(['/issuetracker/issue-tracker/index', 'status' => '4,105,12,5']) ?>" class="text-decoration-none">
            <div class="card text-center bg-blue text-white card-hover">
                <div class="card-body">
                    <h2><?= $overallStats['in_progress_tickets'] ?></h2>
                    <p class="card-text">In Progress</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-2">
        <a href="<?= \yii\helpers\Url::to(['/issuetracker/issue-tracker/index', 'status' => '3,2']) ?>" class="text-decoration-none">
            <div class="card text-center bg-yellow text-white card-hover">
                <div class="card-body">
                    <h2><?= $overallStats['pending_tickets'] ?></h2>
                    <p class="card-text">Pending</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-2">
        <a href="<?= \yii\helpers\Url::to(['/issuetracker/issue-tracker/index', 'status' => '6']) ?>" class="text-decoration-none">
            <div class="card text-center bg-success text-white card-hover">
                <div class="card-body">
                    <h2><?= $overallStats['completed_tickets'] ?></h2>
                    <p class="card-text">Completed</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-2">
        <!-- Completion Rate - No filter needed -->
        <div class="card text-center bg-secondary text-white">
            <div class="card-body">
                <h2><?= $overallStats['completion_rate'] ?>%</h2>
                <p class="card-text">Completion Rate</p>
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
    const statusLabels = statusData.map(item => item.status_label);
    const statusCounts = statusData.map(item => parseInt(item.count));
    
    // Color mapping for all statuses
    const statusColorMap = {
        'New': '#28a745',                           
        'Need More Details': '#ffc107',            
        'Hold-Future Fix': '#ffc107',               
        'Not Required/Out Of Scope': '#ffc107',   
        'Design Review': '#007bff',                 
        'Development Queue': '#007bff',            
        'In Progress': '#007bff',                   
        'Developer QA': '#007bff',                  
        'Ready for Testing': '#007bff',            
        'Testing Complete': '#007bff',              
        'Fixed or Completed': '#0b5105',            
        'Failed QA': '#dc3545',                     
    };
    
    const statusColors = statusLabels.map(label => statusColorMap[label] || '#6c757d');
    
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: statusColors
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
    const typeLabels = typeData.map(item => item.type_label);
    const typeCounts = typeData.map(item => parseInt(item.count));
    
    new Chart(document.getElementById('typeChart'), {
        type: 'pie',
        data: {
            labels: typeLabels,
            datasets: [{
                data: typeCounts,
                backgroundColor: [
                    '#007bff', 
                    '#28a745',
                    '#ffc107',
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
                    '#1a7b2fff', // high - orange
                    '#dc3545', // critical - red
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
});

setInterval(function() {
    location.reload();
}, 300000);
</script>