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

$formatter = Yii::$app->formatter;
?>

<?php \yii\widgets\Pjax::begin() ?>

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
                <p>Client Registrations</p>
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
                <p>Invoice Amount</p>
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



<h5 class="mb-2 mt-4">Provider Fee Structure</h5>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Fee Overview & Analytics</h5>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <p class="text-center">
                            <strong>Fee Distribution Analysis</strong>
                        </p>
                        <div class="chart">
                            <canvas id="feeDistributionChart" height="180"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <p class="text-center">
                            <strong>Most Used Fee Types</strong>
                        </p>
                        <div class="progress-group">
                            Hourly Rate Usage
                            <span class="float-right"><b>82</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-primary" style="width: 82%"></div>
                            </div>
                        </div>
                        <div class="progress-group">
                            Initial Visits
                            <span class="float-right"><b>68</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: 68%"></div>
                            </div>
                        </div>
                        <div class="progress-group">
                            Follow-up Visits
                            <span class="float-right"><b>75</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-warning" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="progress-group">
                            Supervision Hours
                            <span class="float-right"><b>45</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-danger" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <span class="description-text text-sm">HOURLY RATE</span>
                            <h5 class="description-header">$150</h5>
                            <span class="badge badge-success">Standard Rate</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <span class="description-text text-sm">DAILY RATE</span>
                            <h5 class="description-header">$120</h5>
                            <span class="badge badge-info">Full Day</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <span class="description-text text-sm">STUDENT SUPERVISION</span>
                            <h5 class="description-header">$75</h5>
                            <span class="badge badge-warning">Per Week</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block">
                            <span class="description-text text-sm">NP SUPERVISION</span>
                            <h5 class="description-header">$500</h5>
                            <span class="badge badge-danger">Monthly</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card bg-gradient-info">
            <div class="card-header border-0">
                <h3 class="card-title">
                    <i class="fas fa-clock mr-1"></i>
                    Additional Fee Details
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="info-box bg-gradient-light">
                            <span class="info-box-icon"><i class="fas fa-user-md"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Initial Visit</span>
                                <span class="info-box-number">$300</span>
                                <span class="progress-description">Description 1</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-gradient-light">
                            <span class="info-box-icon"><i class="fas fa-clipboard-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Follow-up Visit</span>
                                <span class="info-box-number">$120</span>
                                <span class="progress-description">Description 2</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-gradient-light">
                            <span class="info-box-icon"><i class="fas fa-handshake"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">In-Person Rate</span>
                                <span class="info-box-number">$180</span>
                                <span class="progress-description">Description 3</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<h5 class="mb-2 mt-4">Client Fee Structure</h5>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Client Fee Overview</h5>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <p class="text-center">
                            <strong>Client Fee Distribution</strong>
                        </p>
                        <div class="chart">
                            <canvas id="clientFeeChart" height="180"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <p class="text-center">
                            <strong>Fee Type Usage</strong>
                        </p>
                        <div class="progress-group">
                            Hourly Charges
                            <span class="float-right"><b>78</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-primary" style="width: 78%"></div>
                            </div>
                        </div>
                        <div class="progress-group">
                            Monthly Plans
                            <span class="float-right"><b>65</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: 65%"></div>
                            </div>
                        </div>
                        <div class="progress-group">
                            Per Patient
                            <span class="float-right"><b>70</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-warning" style="width: 70%"></div>
                            </div>
                        </div>
                        <div class="progress-group">
                            In-Person Visits
                            <span class="float-right"><b>55</b>%</span>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-danger" style="width: 55%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <span class="description-text text-sm">PER HOUR</span>
                            <h5 class="description-header">$200</h5>
                            <span class="badge badge-primary">Hourly Rate</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <span class="description-text text-sm">MONTHLY</span>
                            <h5 class="description-header">$2500</h5>
                            <span class="badge badge-success">Monthly Plan</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <span class="description-text text-sm">PER PATIENT</span>
                            <h5 class="description-header">$150</h5>
                            <span class="badge badge-warning">Per Case</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block">
                            <span class="description-text text-sm">IN-PERSON</span>
                            <h5 class="description-header">$250</h5>
                            <span class="badge badge-danger">Visit Rate</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card bg-gradient-success">
            <div class="card-header border-0">
                <h3 class="card-title">
                    <i class="fas fa-dollar-sign mr-1"></i>
                    Additional Client Rates
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="info-box bg-gradient-light">
                            <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Daily Rate</span>
                                <span class="info-box-number">$800</span>
                                <span class="progress-description">Fixed Day Charge</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-gradient-light">
                            <span class="info-box-icon"><i class="fas fa-calendar-alt"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Monthly Package</span>
                                <span class="info-box-number">$3000</span>
                                <span class="progress-description">Unlimited Access</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-gradient-light">
                            <span class="info-box-icon"><i class="fas fa-user-friends"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">In-Person</span>
                                <span class="info-box-number">$350</span>
                                <span class="progress-description">Per Session</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php \yii\widgets\Pjax::end() ?>