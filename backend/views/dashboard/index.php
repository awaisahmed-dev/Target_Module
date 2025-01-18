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
                <h3><?= $totalActiveProviders ?><sup style="font-size: 20px">%</sup></h3>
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

<!-- New Stats Widgets -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $activeClinicGroupCount ?></h3>
                <p>Active Clinic Groups</p>
            </div>
            <div class="icon">
                <i class="fas fa-hospital"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3><?= $activeLocationCount ?></h3>
                <p>Active Locations/Sites</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-6">
    <?= Highcharts::widget([
        'options' => [
            'chart' => ['type' => 'bar'],
            'title' => ['text' => 'Providers with Current Credentials Count by State'],
            'xAxis' => [
                'categories' => array_column($providersByState, 'state'),
                'title' => ['text' => 'States'],
            ],
            'yAxis' => [
                'title' => ['text' => 'Number of Providers'],
            ],
            'series' => [[
                'name' => 'Providers',
                'data' => array_column($providersByState, 'count'),
            ]],
        ],
    ]); ?>
</div>
<div class="col-lg-6">
    <?= Highcharts::widget([
        'options' => [
            'chart' => ['type' => 'pie'],
            'title' => ['text' => 'Providers by Title'],
            'series' => [[
                'name' => 'Providers',
                'colorByPoint' => true,
                'data' => array_map(function ($item) {
                    return ['name' => $item['title'], 'y' => $item['count']];
                }, $providersByTitle),
            ]],
        ],
    ]); ?>
</div>

</div>

<?php \yii\widgets\Pjax::end() ?>
