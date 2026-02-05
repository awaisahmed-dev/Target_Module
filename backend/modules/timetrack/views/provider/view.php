<?php

use yii\helpers\Html;
use backend\modules\UserManagement\models\UserProfile;
use yii\widgets\DetailView;
use yii\bootstrap4\Tabs;
use app\models\State;
use backend\modules\general_options\models\RateCard;
use miloschuman\highcharts\Highcharts;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Providers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <div class="text-left">
                        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                        <div class="btn-group float-right ml-2">
                            <button type="button" class="btn btn-primary dropdown-toggle float-right" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Credentials
                            </button>
                            <div class="dropdown-menu">
                                <?php if (is_array($model->credentials)):
                                    foreach ($model->credentials as $credential):
                                ?>
                                        <?php
                                        $stateName = isset(State::getStateList()[$credential->state]) ? State::getStateList()[$credential->state] : 'Unknown State';
                                        echo Html::a(
                                            $stateName . "/" . $credential->medical_license,
                                            ['credentials/view', 'id' => $credential->id],
                                            ['class' => 'dropdown-item']
                                        )
                                        ?>


                                <?php endforeach;
                                endif; ?>
                                <div class="dropdown-divider"></div>
                                <?php echo Html::a(
                                    "<i class='fas fa-plus'></i> Credentials",
                                    ['credentials/create', 'provider_id' => $model->id],
                                    ['class' => 'btn btn-success  ml-2']
                                ); ?>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <!-- Profile Card -->
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <!-- <div class="text-center">
                                        <img class="profile-user-img img-fluid img-circle" 
                                             src="/api/placeholder/160/160" 
                                             alt="Provider profile picture">
                                    </div> -->
                                    <h3 class="profile-username text-center"><?= $model->user->username ?></h3>

                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Contracts</b> <a class="float-right"><?= count($contracts) ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Schedules</b> <a class="float-right"><?= count($schedules) ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Time Entries</b> <a class="float-right"><?= count($timeEntries) ?></a>
                                        </li>

                                    </ul>

                                    <?= Html::a(
                                        'View Profile',
                                        ['/user-management/user-profile/view', 'user_id' => $model->user_id],
                                        ['class' => 'btn btn-primary btn-block']
                                    ) ?>
                                </div>
                            </div>

                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Provider Details</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-id-badge mr-1"></i> ID</strong></div>
                                        <div class="col-8 text-muted"><?= $model->id ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-user mr-1"></i> Username</strong></div>
                                        <div class="col-8 text-muted"><?= $model->user->username ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-heading mr-1"></i> Title</strong></div>
                                        <div class="col-8 text-muted"><?= $model->title ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-info-circle mr-1"></i> Details</strong></div>
                                        <div class="col-8 text-muted"><?= $model->details ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-user-tie mr-1"></i> Supervised By</strong></div>
                                        <div class="col-8 text-muted"><?= $model->supervisor->title ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-users mr-1"></i> Mid-Level Collaboration</strong></div>
                                        <div class="col-8 text-muted"><?= implode(', ', $model->getSubordinateLinks()) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Hour Fee</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_hour_fee) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Initial Visit Fee</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_occurence_initial_fee) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Follow-up Visit Fee</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_occurence_follow_up_fee) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> NP Supervision Fee</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->np_supervision_fee) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Student Supervision Fee</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->student_supervision_wk) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Day Fee</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_day_fee) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-map-marker-alt mr-1"></i> In-Person</strong></div>
                                        <div class="col-8 text-muted"><?= $model->in_person ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-flag mr-1"></i> State</strong></div>
                                        <div class="col-8 text-muted"><?= $model->state ? $model->state->state_name : 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-phone mr-1"></i> Cell Number</strong></div>
                                        <div class="col-8 text-muted"><?= $model->user->profile->cell_number ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-info-circle mr-1"></i> Status</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asStatusLabel($model->status) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-user mr-1"></i> Created By</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asUserLabel($model->created_by) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-user mr-1"></i> Updated By</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asUserLabel($model->updated_by) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-calendar-alt mr-1"></i> Created At</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asDate($model->created_at) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-calendar-alt mr-1"></i> Updated At</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asDate($model->updated_at) ?? 'N/A' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <!-- Tabs Navigation -->
                            <div class="card">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">

                                        <li class="nav-item"><a class="active nav-link " href="#contracts" data-toggle="tab">Contracts</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#schedules" data-toggle="tab">Schedules</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#timeEntries" data-toggle="tab">Time Entries</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#analytics" data-toggle="tab">Progress Feedback</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#payments" data-toggle="tab">Payments</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#rateCard" data-toggle="tab">Rate Card <small class="badge badge-primary float-right">New</small></a></li>
                                        <li class="nav-item"><a class="nav-link" href="#profile" data-toggle="tab">Profile</a></li>

                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <!-- Contracts Tab -->
                                        <div class="active tab-pane" id="contracts">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if (!empty($contracts)): ?>
                                                        <table class="table table-striped table-hover">

                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Start Date</th>
                                                                    <th>End Date</th>
                                                                    <th>Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($contracts as $contract): ?>
                                                                    <tr>
                                                                        <td><?= $contract->id; ?></td>
                                                                        <td><?= $contract->title; ?></td>
                                                                        <td><?= Yii::$app->formatter->asDate($contract->start_date); ?></td>
                                                                        <td><?= Yii::$app->formatter->asDate($contract->end_date); ?></td>
                                                                        <td> <?= Yii::$app->formatter->asStatuslabel($model->status)  ?></td>


                                                                        <td>
                                                                            <?= Html::a('View', ['/time-track/contract/view', 'id' => $contract->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No contracts found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Schedules Tab -->
                                        <div class="tab-pane" id="schedules">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if (!empty($schedules)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <!-- Existing schedules table code -->
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Day of Week</th>
                                                                    <th>Start Time</th>
                                                                    <th>End Time</th>
                                                                    <th>Location</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($schedules as $schedule): ?>
                                                                    <tr>
                                                                        <td><?= $schedule->id; ?></td>
                                                                        <td><?= $schedule->title; ?></td>
                                                                        <td><?= $schedule->getWeekday(); ?></td>
                                                                        <td><?= $schedule->start_time; ?></td>
                                                                        <td><?= $schedule->end_time; ?></td>
                                                                        <td><?= $schedule->location ? $schedule->location->name : 'N/A'; ?></td>

                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No schedules found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Time Entries Tab -->
                                        <div class="tab-pane" id="timeEntries">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4>Existing Time Entries</h4>
                                                    <?php if (!empty($timeEntries)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>

                                                                    <th>Start Time</th>
                                                                    <th>End Time</th>
                                                                    <th>Actions</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($timeEntries as $entry): ?>
                                                                    <tr>
                                                                        <td><?= $entry->id; ?></td>
                                                                        <!-- -->
                                                                        <td><?= $entry->start_time; ?></td>
                                                                        <td><?= $entry->end_time; ?></td>


                                                                        <td>
                                                                            <?= Html::a('View', ['/time-track/time-entry/view', 'id' => $entry->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No existing time entries found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Payments Tab -->
                                        <div class="tab-pane" id="payments">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4>Payments</h4>
                                                    <?php if (!empty($duePayments)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Date</th>
                                                                    <th>Total Amount</th>
                                                                    <th>Payment Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($duePayments as $payment): ?>
                                                                    <tr>
                                                                        <td><?= $payment->id; ?></td>
                                                                        <td><?= $payment->title; ?></td>

                                                                        <td><?= Yii::$app->formatter->asDate($payment->date); ?></td>
                                                                        <td><?= Yii::$app->formatter->asCurrency($payment->total_amount); ?></td>
                                                                        <td><?= Yii::$app->formatter->asStatusLabel($payment->payment_status) ?></td>
                                                                        <td>
                                                                            <?= Html::a('View', ['/time-track/due-payments/view', 'id' => $payment->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No payments found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Analytics Tab -->
                                        <div class="tab-pane" id="analytics">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <!-- Time Entries by Month Chart -->
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h3 class="card-title">Time Entries by Month</h3>
                                                        </div>
                                                        <div class="card-body">
                                                            <?php
                                                            // Group time entries by month
                                                            $monthlyHours = array_reduce($timeEntries, function ($carry, $entry) {
                                                                // Use start_time if available, otherwise fall back to created_at
                                                                $entryDate = !empty($entry->start_time)
                                                                    ? $entry->start_time
                                                                    : $entry->created_at;

                                                                // Calculate time duration
                                                                $duration = !empty($entry->end_time) && !empty($entry->start_time)
                                                                    ? (strtotime($entry->end_time) - strtotime($entry->start_time)) / 3600 // convert to hours
                                                                    : 0;


                                                                $month = date('n', strtotime($entryDate));
                                                                $carry[$month] = ($carry[$month] ?? 0) + $duration;
                                                                return $carry;
                                                            }, array_fill(1, 12, 0));

                                                            // Find max hours for scaling
                                                            $maxHours = max($monthlyHours);
                                                            $monthNames = [
                                                                1 => 'Jan',
                                                                2 => 'Feb',
                                                                3 => 'Mar',
                                                                4 => 'Apr',
                                                                5 => 'May',
                                                                6 => 'Jun',
                                                                7 => 'Jul',
                                                                8 => 'Aug',
                                                                9 => 'Sep',
                                                                10 => 'Oct',
                                                                11 => 'Nov',
                                                                12 => 'Dec'
                                                            ];
                                                            ?>
                                                            <div class="chart-container" style="position: relative; height:250px;">
                                                                <div class="chart-grid" style="display: flex; align-items: flex-end; height: 100%; gap: 5px;">
                                                                    <?php foreach ($monthlyHours as $month => $hours): ?>
                                                                        <div class="chart-bar-container" style="flex: 1; display: flex; flex-direction: column; align-items: center;">
                                                                            <div class="chart-bar" style="width: 20px; background-color: <?= $hours > 0 ? 'rgba(60,141,188,0.9)' : '#e0e0e0' ?>; height: <?= $maxHours > 0 ? ($hours / $maxHours * 200) : 0 ?>px; transition: height 0.3s ease;"></div>
                                                                            <small class="text-muted"><?= $monthNames[$month] ?></small>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <!-- Time Entry Metrics -->
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="info-box bg-info">
                                                                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                                                                <div class="info-box-content">
                                                                    <?php
                                                                    // Current month calculations
                                                                    $currentMonth = date('n');
                                                                    $currentMonthHours = array_reduce($timeEntries, function ($carry, $entry) use ($currentMonth) {
                                                                        // Use start_time if available, otherwise fall back to created_at
                                                                        $entryDate = !empty($entry->start_time)
                                                                            ? $entry->start_time
                                                                            : $entry->created_at;

                                                                        // Calculate time duration
                                                                        $duration = !empty($entry->end_time) && !empty($entry->start_time)
                                                                            ? (strtotime($entry->end_time) - strtotime($entry->start_time)) / 3600 // convert to hours
                                                                            : 0;

                                                                        return date('n', strtotime($entryDate)) == $currentMonth
                                                                            ? $carry + $duration
                                                                            : $carry;
                                                                    }, 0);

                                                                    // Previous month calculations
                                                                    $previousMonth = date('n', strtotime('-1 month'));
                                                                    $previousMonthHours = array_reduce($timeEntries, function ($carry, $entry) use ($previousMonth) {
                                                                        // Use start_time if available, otherwise fall back to created_at
                                                                        $entryDate = !empty($entry->start_time)
                                                                            ? $entry->start_time
                                                                            : $entry->created_at;

                                                                        // Calculate time duration
                                                                        $duration = !empty($entry->end_time) && !empty($entry->start_time)
                                                                            ? (strtotime($entry->end_time) - strtotime($entry->start_time)) / 3600 // convert to hours
                                                                            : 0;

                                                                        return date('n', strtotime($entryDate)) == $previousMonth
                                                                            ? $carry + $duration
                                                                            : $carry;
                                                                    }, 0);

                                                                    // Calculate progress percentage
                                                                    $progressPercentage = $previousMonthHours > 0
                                                                        ? (($currentMonthHours - $previousMonthHours) / $previousMonthHours * 100)
                                                                        : 0;
                                                                    $progressPercentage = min(max($progressPercentage, -100), 100);
                                                                    ?>
                                                                    <span class="info-box-text">Total Hours This Month</span>
                                                                    <span class="info-box-number"><?= number_format($currentMonthHours, 2) ?> hours</span>

                                                                    <div class="progress">
                                                                        <div class="progress-bar" style="width: <?= abs($progressPercentage) ?>%"></div>
                                                                    </div>
                                                                    <span class="progress-description">
                                                                        <?= $progressPercentage >= 0 ? '+' : '' ?><?= number_format($progressPercentage, 1) ?>% from Last Month
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <h5>Time Entry Insights</h5>
                                                                    <?php
                                                                    // Calculate total hours based on start and end times
                                                                    $totalHours = array_reduce($timeEntries, function ($carry, $entry) {
                                                                        $duration = !empty($entry->end_time) && !empty($entry->start_time)
                                                                            ? (strtotime($entry->end_time) - strtotime($entry->start_time)) / 3600 // convert to hours
                                                                            : 0;
                                                                        return $carry + $duration;
                                                                    }, 0);

                                                                    $averageHoursPerEntry = count($timeEntries) > 0 ? $totalHours / count($timeEntries) : 0;

                                                                    // Group by day of week
                                                                    $dayOfWeekHours = array_reduce($timeEntries, function ($carry, $entry) {
                                                                        // Use start_time if available, otherwise fall back to created_at
                                                                        $entryDate = !empty($entry->start_time)
                                                                            ? $entry->start_time
                                                                            : $entry->created_at;

                                                                        // Calculate time duration
                                                                        $duration = !empty($entry->end_time) && !empty($entry->start_time)
                                                                            ? (strtotime($entry->end_time) - strtotime($entry->start_time)) / 3600 // convert to hours
                                                                            : 0;

                                                                        $dayOfWeek = date('l', strtotime($entryDate));
                                                                        $carry[$dayOfWeek] = ($carry[$dayOfWeek] ?? 0) + $duration;
                                                                        return $carry;
                                                                    }, []);

                                                                    // Find most productive day
                                                                    $mostProductiveDay = $dayOfWeekHours
                                                                        ? array_search(max($dayOfWeekHours), $dayOfWeekHours)
                                                                        : 'N/A';
                                                                    ?>
                                                                    <ul class="list-unstyled">
                                                                        <li><strong>Total Hours:</strong> <?= number_format($totalHours, 2) ?></li>
                                                                        <li><strong>Average Entry Duration:</strong> <?= number_format($averageHoursPerEntry, 2) ?> hours</li>
                                                                        <li><strong>Total Entries:</strong> <?= count($timeEntries) ?></li>
                                                                        <li><strong>Most Productive Day:</strong> <?= $mostProductiveDay ?></li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane" id="profile">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php echo $this->render('@backend/views/user-management/user-profile/view', ['model' => $model->user->profile]); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="rateCard">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php echo $this->render('@backend/modules/general_options/views/rate-card/index', ['dataProvider' => new yii\data\ActiveDataProvider([
                                                        'query' => RateCard::find()->where(['provider_id' => $model->id]),
                                                        'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
                                                    ])]); ?>
                                                </div>
                                            </div>
                                        </div>


                                        <!-- Credentials Section -->
                                        <?php if ($model->credentials): ?>
                                            <div class="card card-secondary">
                                                <div class="card-header">
                                                    <h3 class="card-title">Credentials</h3>
                                                    <div class="card-tools">
                                                        <?= Html::a(
                                                            "<i class='fas fa-plus'></i> Add Credentials",
                                                            ['credentials/create', 'provider_id' => $model->id],
                                                            ['class' => 'btn btn-success']
                                                        ); ?>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <?php $tabItems = []; ?>
                                                    <?php foreach ($model->credentials as $index => $credential):
                                                        $tabItems[$index] = [
                                                            'label' => (isset(State::getStateList()[$credential->state]) ? State::getStateList()[$credential->state] : 'Unknown State') . "/" . $credential->medical_license,
                                                            'content' =>  DetailView::widget([
                                                                'model' => $credential,
                                                                'attributes' => [
                                                                    [
                                                                        'attribute' => 'state',
                                                                        'value' => function ($model) use ($credential) {
                                                                            $stateList = State::getStateList();
                                                                            return isset($stateList[$model->state]) ?
                                                                                $stateList[$model->state] . Html::a(
                                                                                    "<i class='fas fa-pencil'></i> Update Credential",
                                                                                    ['credentials/update', 'id' => $credential->id],
                                                                                    ['class' => 'btn btn-primary float-right ml-2']
                                                                                )
                                                                                : 'Unknown State';
                                                                        },
                                                                        'format' => 'raw'
                                                                    ],
                                                                    ['attribute' => 'provider_id', 'value' => function ($model) {
                                                                        return $model->provider->title;
                                                                    }],
                                                                    'medical_license',
                                                                    'medical_license_expiration_date:date',
                                                                    'medical_license_issuance_date:Date',
                                                                    'dea_number',
                                                                    'dea_expiration_date:date',
                                                                    'malpractice_insurance',
                                                                    'malpractice_expiration_date:date',
                                                                    'credentialing',
                                                                    'pave_username',
                                                                    'pave_password',
                                                                    'status:statuslabel',
                                                                ],
                                                            ]),
                                                            'options' => ['id' => "cred-" . $credential->id],
                                                        ];
                                                    endforeach;
                                                    ?>
                                                    <?php echo Tabs::widget(['items' => $tabItems])  ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>