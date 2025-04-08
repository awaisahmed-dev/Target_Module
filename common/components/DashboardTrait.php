<?php
namespace common\components;

use backend\modules\timetrack\models\Provider;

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

        // Generate last 12 months
        for ($i = 11; $i >= 0; $i--) {
            $monthKey = date('Y-m', strtotime("-$i months"));
            $label = date('M Y', strtotime("-$i months"));
            $chartLabels[] = $label;
            foreach ($feeTypes as $feeType) {
                $monthlyData[$feeType][$monthKey] = 0;
            }
        }

        // Fetch data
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

        // Prepare datasets
        $colors = [
            'per_hour_fee' => 'rgba(255, 99, 132, 0.6)',
            'per_occurence_initial_fee' => 'rgba(54, 162, 235, 0.6)',
            'per_occurence_follow_up_fee' => 'rgba(255, 206, 86, 0.6)',
            'np_supervision_fee' => 'rgba(75, 192, 192, 0.6)',
            'per_day_fee' => 'rgba(153, 102, 255, 0.6)',
            'student_supervision_wk' => 'rgba(255, 159, 64, 0.6)',
            'in_person' => 'rgba(100, 149, 237, 0.6)',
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
                'backgroundColor' => $colors[$feeType],
                'borderColor' => str_replace('0.6', '1', $colors[$feeType]),
                'borderWidth' => 1,
            ];
        }

        return [
            'feeChartLabels' => json_encode($chartLabels),
            'feeChartDatasets' => json_encode($datasets),
        ];
    }
}
