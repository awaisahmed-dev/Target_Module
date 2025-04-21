<?php
namespace common\components;

use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\TimeEntry;

trait DashboardTrait
{
    public function getFeeBreakdownChartData()
{
    $feeTypes = [
        'per_hour_fee',
        'per_occurence_initial_fee',
        'per_occurence_follow_up_fee',
        'np_supervision_fee',
        'per_day_fee',
        'student_supervision_wk',
        'in_person',
    ];

    $chartLabels = [];
    $monthlyData = [];

    // Initialize 12 months
    for ($i = 11; $i >= 0; $i--) {
        $monthKey = date('Y-m', strtotime("-$i months"));
        $label = date('M Y', strtotime("-$i months"));
        $chartLabels[] = $label;

        foreach ($feeTypes as $feeType) {
            $monthlyData[$feeType][$monthKey] = 0;
        }
    }

    // Fetch data from DB
    $feeData = Provider::find()
        ->select([
            "DATE_FORMAT(FROM_UNIXTIME(created_at), '%Y-%m') AS month",
            "SUM(per_hour_fee) AS per_hour_fee",
            "SUM(per_occurence_initial_fee) AS per_occurence_initial_fee",
            "SUM(per_occurence_follow_up_fee) AS per_occurence_follow_up_fee",
            "SUM(np_supervision_fee) AS np_supervision_fee",
            "SUM(per_day_fee) AS per_day_fee",
            "SUM(student_supervision_wk) AS student_supervision_wk",
            "SUM(in_person) AS in_person",
        ])
        ->where(['>=', 'created_at', strtotime('-11 months')])
        ->groupBy('month')
        ->orderBy('month ASC')
        ->asArray()
        ->all();

    foreach ($feeData as $row) {
        $month = $row['month'];
        foreach ($feeTypes as $feeType) {
            if (isset($row[$feeType])) {
                $monthlyData[$feeType][$month] = (float) $row[$feeType];
            }
        }
    }

    // Color scheme
    $colors = [
        'per_hour_fee' => 'rgba(255, 99, 132, 1)',
        'per_occurence_initial_fee' => 'rgba(54, 162, 235, 1)',
        'per_occurence_follow_up_fee' => 'rgba(255, 206, 86, 1)',
        'np_supervision_fee' => 'rgba(75, 192, 192, 1)',
        'per_day_fee' => 'rgba(153, 102, 255, 1)',
        'student_supervision_wk' => 'rgba(255, 159, 64, 1)',
        'in_person' => 'rgba(100, 149, 237, 1)',
    ];

    $datasets = [];

    foreach ($feeTypes as $feeType) {
        $data = [];
        foreach ($chartLabels as $i => $label) {
            $monthKey = date('Y-m', strtotime("-" . (11 - $i) . " months"));
            $data[] = $monthlyData[$feeType][$monthKey];
        }

        $datasets[] = [
            'label' => ucfirst(str_replace('_', ' ', $feeType)),
            'data' => $data,
            'fill' => false,
            'borderColor' => $colors[$feeType],
            'tension' => 0.3,
        ];
    }

    return [
        'feeChartLabels' => json_encode($chartLabels),
        'feeChartDatasets' => json_encode($datasets),
    ];
}



public function getClientChargeBreakdownChartData()
    {
        $chargeTypes = [
            'per_hour_charge',
            'monthly_charge',
            'fix_charge',
            'per_pt',
            'in_person',
        ];

        $chartLabels = [];
        $monthlyData = [];

        // Initialize 12 months
        for ($i = 11; $i >= 0; $i--) {
            $monthKey = date('Y-m', strtotime("-$i months"));
            $label = date('M Y', strtotime("-$i months"));
            $chartLabels[] = $label;

            foreach ($chargeTypes as $chargeType) {
                $monthlyData[$chargeType][$monthKey] = 0;
            }
        }

        // Fetch data from DB
        $chargeData = Client::find()
            ->select([
                "DATE_FORMAT(FROM_UNIXTIME(created_at), '%Y-%m') AS month",
                "SUM(per_hour_charge) AS per_hour_charge",
                "SUM(monthly_charge) AS monthly_charge",
                "SUM(fix_charge) AS fix_charge",
                "SUM(per_pt) AS per_pt",
                "SUM(in_person) AS in_person",
            ])
            ->where(['>=', 'created_at', strtotime('-11 months')])
            ->groupBy('month')
            ->orderBy('month ASC')
            ->asArray()
            ->all();

        foreach ($chargeData as $row) {
            $month = $row['month'];
            foreach ($chargeTypes as $chargeType) {
                if (isset($row[$chargeType])) {
                    $monthlyData[$chargeType][$month] = (float) $row[$chargeType];
                }
            }
        }

        // Color scheme
        $colors = [
            'per_hour_charge' => 'rgba(255, 99, 132, 1)',
            'monthly_charge' => 'rgba(54, 162, 235, 1)',
            'fix_charge' => 'rgba(255, 206, 86, 1)',
            'per_pt' => 'rgba(75, 192, 192, 1)',
            'in_person' => 'rgba(153, 102, 255, 1)',
        ];

        $datasets = [];

        foreach ($chargeTypes as $chargeType) {
            $data = [];
            foreach ($chartLabels as $i => $label) {
                $monthKey = date('Y-m', strtotime("-" . (11 - $i) . " months"));
                $data[] = $monthlyData[$chargeType][$monthKey];
            }

            $datasets[] = [
                'label' => ucfirst(str_replace('_', ' ', $chargeType)),
                'data' => $data,
                'fill' => false,
                'borderColor' => $colors[$chargeType],
                'tension' => 0.3,
            ];
        }

        return [
            'clientChartLabels' => json_encode($chartLabels),
            'clientChartDatasets' => json_encode($datasets),
        ];
    }
    public function getProviderPerformanceChartData($loggedInProviderId)
{
    $chartLabels = [];
    $meData = [];
    $topData = [];

    $months = [];

    // Initialize 12 months
    for ($i = 11; $i >= 0; $i--) {
        $monthKey = date('Y-m', strtotime("-$i months"));
        $chartLabels[] = date('M Y', strtotime("-$i months"));
        $meData[$monthKey] = 0;
        $topData[$monthKey] = 0;
        $months[] = $monthKey;
    }

    // Fetch all time entries from the past 12 months
    $entries = TimeEntry::find()
        ->select(['provider_id', 'duration', 'start_time'])
        ->where(['>=', 'start_time', strtotime('-12 months')])
        ->all();

    // Group hours per month per provider
    $monthlyHours = [];

    foreach ($entries as $entry) {
        $month = date('Y-m', strtotime($entry->start_time));

        if (!isset($monthlyHours[$month])) {
            $monthlyHours[$month] = [];
        }

        if (!isset($monthlyHours[$month][$entry->provider_id])) {
            $monthlyHours[$month][$entry->provider_id] = 0;
        }

        $monthlyHours[$month][$entry->provider_id] += $entry->duration;
    }

    // Populate Me vs Top data
    foreach ($months as $month) {
        if (!isset($monthlyHours[$month])) continue;

        $meData[$month] = $monthlyHours[$month][$loggedInProviderId] ?? 0;
        $topData[$month] = max($monthlyHours[$month]);
    }

    // Last month & prior month values
    $lastMonthKey = date('Y-m', strtotime('-1 month'));
    $priorMonthKey = date('Y-m', strtotime('-2 month'));

    // This year data
    $thisYearStart = strtotime(date('Y-01-01'));
    $thisYearEntries = TimeEntry::find()
        ->where(['>=', 'start_time', $thisYearStart])
        ->all();

    $thisYearMe = 0;
    $thisYearTopMap = [];

    foreach ($thisYearEntries as $entry) {
        if ($entry->provider_id == $loggedInProviderId) {
            $thisYearMe += $entry->duration;
        }

        if (!isset($thisYearTopMap[$entry->provider_id])) {
            $thisYearTopMap[$entry->provider_id] = 0;
        }

        $thisYearTopMap[$entry->provider_id] += $entry->duration;
    }

    // Last year data
    $lastYearStart = strtotime(date('Y-01-01', strtotime('-1 year')));
    $lastYearEnd = strtotime(date('Y-12-31', strtotime('-1 year')));

    $lastYearEntries = TimeEntry::find()
        ->where(['between', 'start_time', $lastYearStart, $lastYearEnd])
        ->all();

    $lastYearMe = 0;
    $lastYearTopMap = [];

    foreach ($lastYearEntries as $entry) {
        if ($entry->provider_id == $loggedInProviderId) {
            $lastYearMe += $entry->duration;
        }

        if (!isset($lastYearTopMap[$entry->provider_id])) {
            $lastYearTopMap[$entry->provider_id] = 0;
        }

        $lastYearTopMap[$entry->provider_id] += $entry->duration;
    }

    return [
        'labels' => json_encode($chartLabels),
        'data' => json_encode([
            [
                'label' => 'Me',
                'data' => array_values($meData),
                'borderColor' => 'rgba(75, 192, 192, 1)',
                'fill' => false,
                'tension' => 0.3
            ],
            [
                'label' => 'Top Performer',
                'data' => array_values($topData),
                'borderColor' => 'rgba(255, 99, 132, 1)',
                'fill' => false,
                'tension' => 0.3
            ]
        ]),
        'tableData' => [
            'lastMonth' => [
                'me' => $meData[$lastMonthKey] ?? 0,
                'top' => $topData[$lastMonthKey] ?? 0,
            ],
            'priorMonth' => [
                'me' => $meData[$priorMonthKey] ?? 0,
                'top' => $topData[$priorMonthKey] ?? 0,
            ],
            'thisYear' => [
                'me' => $thisYearMe,
               'top' => !empty($thisYearTopMap) ? max($thisYearTopMap) : 0,

            ],
            'lastYear' => [
                'me' => $lastYearMe,
                'top' => !empty($lastYearTopMap) ? max($lastYearTopMap) : 0,

            ]
        ]
    ];
}

}



