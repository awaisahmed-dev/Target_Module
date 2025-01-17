<?php
/**
 * @author Jawwad Ahmed <jawwad.software@gmail.com>
 * @var yii\web\View $this
 */

use rmrevin\yii\fontawesome\FAS;
use miloschuman\highcharts\Highcharts;
use yii\data\ActiveDataProvider;
use yii\grid\GridView;
use yii\bootstrap4\Html;
use yii\helpers\ArrayHelper;

$this->title = Yii::t('backend', 'Time Tracking Application Dashboard');

// Check user role
$isAuthorized = Yii::$app->user->can('superadmin') || Yii::$app->user->can('officeadmin');

// Queries for clinic statistics
$totalActiveClinicGroups = 0;
$totalActiveLocations = 0;

if ($isAuthorized) {
    // Get active clinic groups count
    $totalActiveClinicGroups = (new \yii\db\Query())
        ->from('clinic_groups')
        ->where(['status' => 1])
        ->count();

    // Get active locations count
    $totalActiveLocations = (new \yii\db\Query())
        ->from('clinic_locations')
        ->where(['status' => 1])
        ->count();
}

$formatter = Yii::$app->formatter;
?>

<?php \yii\widgets\Pjax::begin() ?>

<!-- Existing Stats Widgets -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>150</h3>
                <p>New Time Entries</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>53<sup style="font-size: 20px">%</sup></h3>
                <p>Active Providers</p>
            </div>
            <div class="icon">
                <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>44</h3>
                <p>Client/Clinic</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>65</h3>
                <p>Pending Invoices</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-pie"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- New Clinic Groups and Locations Stats Section -->
<?php if ($isAuthorized): ?>
<div class="row">
    <div class="col-12">
        <div class="card bg-gradient-info">
            <div class="card-header border-0">
                <h3 class="card-title">
                    <i class="fas fa-hospital-alt mr-1"></i>
                    Clinic Groups & Locations Overview
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-box bg-gradient-success">
                            <span class="info-box-icon"><i class="fas fa-hospital-user"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Active Clinic Groups</span>
                                <span class="info-box-number"><?= $totalActiveClinicGroups ?></span>
                                <div class="progress">
                                    <div class="progress-bar" style="width: 100%"></div>
                                </div>
                                <span class="progress-description">
                                    Currently Active Groups
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box bg-gradient-primary">
                            <span class="info-box-icon"><i class="fas fa-map-marker-alt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Active Locations/Sites</span>
                                <span class="info-box-number"><?= $totalActiveLocations ?></span>
                                <div class="progress">
                                    <div class="progress-bar" style="width: 100%"></div>
                                </div>
                                <span class="progress-description">
                                    Active Locations Across All Groups
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php \yii\widgets\Pjax::end() ?>