<?php

namespace common\components\traits;
use backend\modules\timetrack\models\Provider;
use Yii;
use common\models\TimeEntry;

trait DashboardFeeTrait
{
    public function getMonthlyFeeChartData()
    {
        $chartLabels = [];
        $chartData = [];

        $currentMonth = date('Y-m');
        $priorMonth = date('Y-m', strtotime('-1 month'));

        $feeData = Provider::find()
            ->select([
                "DATE_FORMAT(FROM_UNIXTIME(created_at), '%Y-%m') AS month",
                "SUM(per_hour_fee + per_occurrence_initial_fee + per_occurrence_followup_fee + np_supervision_fee + per_day_fee + student_supervision_wk + in_person) AS total_fee"
            ])
            ->where(['>=', 'created_at', strtotime('-11 months')])
            ->groupBy("month")
            ->orderBy("month ASC")
            ->asArray()
            ->all();

        $monthlyFeeData = [];

        foreach ($feeData as $entry) {
            $monthlyFeeData[$entry['month']] = (float) $entry['total_fee'];
        }

        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $chartLabels[] = date('M Y', strtotime("-$i months"));
            $chartData[] = $monthlyFeeData[$month] ?? 0;
        }

        $priorMonthTotal = $monthlyFeeData[$priorMonth] ?? 0;

        return [
            'labels' => $chartLabels,
            'data' => $chartData,
            'priorMonthTotal' => $priorMonthTotal,
        ];
    }
}
