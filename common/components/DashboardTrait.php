<?php
namespace common\components;

use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
use backend\modules\timetrack\models\TimeEntry;
use common\models\KeyStorageItem;
use Yii;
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
    public function getProviderPerformanceChartData($loggedInProviderId, $forceRefresh = false)
{
    echo "<!-- Debug: Starting getProviderPerformanceChartData -->";
    $chartLabels = [];
    $meData = [];
    $topPerformersData = []; // Will hold data for top 5 performers
    $topPerformerIds = []; // Will store IDs of top performers
    $months = [];

    // Initialize 12 months
    for ($i = 11; $i >= 0; $i--) {
        $monthKey = date('Y-m', strtotime("-$i months"));
        $chartLabels[] = date('M Y', strtotime("-$i months"));
        $meData[$monthKey] = 0;
        $months[] = $monthKey;
    }

    // Current month key for cache
    $currentMonthKey = date('Y-m');
    $cacheKey = 'performance_data_' . $currentMonthKey;
    
    $cachedData = KeyStorageItem::findOne(['key' => $cacheKey]);
    $isAdmin = \Yii::$app->user->role=='trackAdmin' || \Yii::$app->user->role=='superadmin';
    
    // If we're forcing refresh (for admins) or the cache doesn't exist or is empty
    if ($forceRefresh || !$cachedData || empty($cachedData->value)) {
        // Calculate from scratch
        $performanceData = $this->calculatePerformanceData($loggedInProviderId, $months);
        
        // Save to cache
        $this->savePerformanceDataToCache($cacheKey, $performanceData);
        
        return $this->formatPerformanceData($performanceData, $chartLabels, $loggedInProviderId);
    }
    
    // Use cached data, but update the logged-in user's current month data
    $performanceData = json_decode($cachedData->value, true);
    
    // Update the current user's data for the current month
    $currentMonthData = $this->getCurrentMonthUserData($loggedInProviderId);
    $performanceData['meData'][$currentMonthKey] = $currentMonthData;
    
    // If any of the top 5 includes the current user, update that data too
    if (in_array($loggedInProviderId, $performanceData['topPerformerIds'])) {
        $performanceData['topPerformersData'][$loggedInProviderId][$currentMonthKey] = $currentMonthData;
    }
    
    return $this->formatPerformanceData($performanceData, $chartLabels, $loggedInProviderId);
}

/**
 * Get current month data for a specific user
 */
private function getCurrentMonthUserData($providerId)
{
    $userEntries = TimeEntry::find()
        ->where(['provider_id' => $providerId])
        ->andWhere(['>=', 'start_time', strtotime('first day of this month')])
        ->all();
        
    $userHours = 0;
    foreach ($userEntries as $entry) {
        $userHours += $entry->duration;
    }
    
    return $userHours;
}

/**
 * Calculate performance data from scratch
 */
private function calculatePerformanceData($loggedInProviderId, $months)
{
    // Fetch all time entries from the past 12 months
    $entries = TimeEntry::find()
        ->select(['provider_id', 'duration', 'start_time'])
        ->where(['>=', 'start_time', strtotime('-12 months')])
        ->all();

    // Debugging line to check how many records are fetched
    echo "<!-- Debug: Total TimeEntry records: {$entries} -->";

    // Initialize data structures
    $monthlyHours = [];         // Store total hours per provider per month
    $providerTotalHours = [];   // Store total hours per provider (overall), to determine top performers
    $meData = [];               // Store monthly hours specifically for the logged-in provider

    // Set up empty values for each month for the logged-in provider
    foreach ($months as $month) {
        $meData[$month] = 0;
    }

    // Loop through all fetched entries
    foreach ($entries as $entry) {
        $month = date('Y-m', strtotime($entry->start_time)); // Get month in 'YYYY-MM' format

        // Initialize month and provider slot if not already set
        if (!isset($monthlyHours[$month])) {
            $monthlyHours[$month] = [];
        }
        if (!isset($monthlyHours[$month][$entry->provider_id])) {
            $monthlyHours[$month][$entry->provider_id] = 0;
        }

        // Add duration to the correct month and provider
        $monthlyHours[$month][$entry->provider_id] += $entry->duration;

        // Track total hours per provider for ranking
        if (!isset($providerTotalHours[$entry->provider_id])) {
            $providerTotalHours[$entry->provider_id] = 0;
        }
        $providerTotalHours[$entry->provider_id] += $entry->duration;

        // Track the logged-in provider's data
        if ($entry->provider_id == $loggedInProviderId && isset($meData[$month])) {
            $meData[$month] += $entry->duration;
        }
    }

    // Sort providers by total hours in descending order
    arsort($providerTotalHours);

    // Get the top 5 performers' IDs
    $topPerformerIds = array_keys(array_slice($providerTotalHours, 0, 5, true));

    // Prepare monthly data for each top performer
    $topPerformersData = [];
    foreach ($topPerformerIds as $providerId) {
        $topPerformersData[$providerId] = [];
        foreach ($months as $month) {
            // Fill with 0 if no data exists
            $topPerformersData[$providerId][$month] = isset($monthlyHours[$month][$providerId])
                ? $monthlyHours[$month][$providerId]
                : 0;
        }
    }

    // Get keys for last and prior month
    $lastMonthKey = date('Y-m', strtotime('-1 month'));
    $priorMonthKey = date('Y-m', strtotime('-2 month'));

    // Get provider names (labels for top performers)
    $providers = [];
    foreach ($topPerformerIds as $providerId) {
        $provider = Provider::find()
            ->select(['id', 'title']) // Only fetch what's needed
            ->where(['id' => $providerId])
            ->asArray()
            ->one();

        if ($provider) {
            $providers[$providerId] = $provider;
        }
    }

    // ========== THIS YEAR DATA ==========
    $thisYearStart = strtotime(date('Y-01-01'));
    $thisYearEntries = TimeEntry::find()
        ->where(['>=', 'start_time', $thisYearStart])
        ->all();

    Yii::debug("Total entries found: " . count($entries));
    Yii::debug("Providers with data: " . json_encode(array_keys($providerTotalHours)));

    $thisYearMe = 0;
    $thisYearTopMap = [];

    // Loop for this year's data
    foreach ($thisYearEntries as $entry) {
        if ($entry->provider_id == $loggedInProviderId) {
            $thisYearMe += $entry->duration;
        }

        if (!isset($thisYearTopMap[$entry->provider_id])) {
            $thisYearTopMap[$entry->provider_id] = 0;
        }

        $thisYearTopMap[$entry->provider_id] += $entry->duration;
    }

    // ========== LAST YEAR DATA ==========
    $lastYearStart = strtotime(date('Y-01-01', strtotime('-1 year')));
    $lastYearEnd = strtotime(date('Y-12-31', strtotime('-1 year')));

    $lastYearEntries = TimeEntry::find()
        ->where(['between', 'start_time', $lastYearStart, $lastYearEnd])
        ->all();

    $lastYearMe = 0;
    $lastYearTopMap = [];

    // Loop for last year's data
    foreach ($lastYearEntries as $entry) {
        if ($entry->provider_id == $loggedInProviderId) {
            $lastYearMe += $entry->duration;
        }

        if (!isset($lastYearTopMap[$entry->provider_id])) {
            $lastYearTopMap[$entry->provider_id] = 0;
        }

        $lastYearTopMap[$entry->provider_id] += $entry->duration;
    }

    // Return all calculated data in a structured array
    return [
        'meData' => $meData,                         // Monthly data for logged-in user
        'topPerformersData' => $topPerformersData,   // Monthly data for top performers
        'topPerformerIds' => $topPerformerIds,       // Top 5 provider IDs
        'providers' => $providers,                   // Top performer provider names
        'monthly' => $monthlyHours,                  // Raw grouped data (month > provider > hours)
        'lastUpdated' => date('Y-m-d H:i:s'),        // Timestamp for UI to know when data was fetched
        'tableData' => [                             // Summary table for quick comparison
            'lastMonth' => [
                'me' => $meData[$lastMonthKey] ?? 0,
                'top' => !empty($monthlyHours[$lastMonthKey]) 
                    ? max($monthlyHours[$lastMonthKey]) 
                    : 0,
            ],
            'priorMonth' => [
                'me' => $meData[$priorMonthKey] ?? 0,
                'top' => !empty($monthlyHours[$priorMonthKey]) 
                    ? max($monthlyHours[$priorMonthKey]) 
                    : 0,
            ],
            'thisYear' => [
                'me' => $thisYearMe,
                'top' => !empty($thisYearTopMap) 
                    ? max($thisYearTopMap) 
                    : 0,
            ],
            'lastYear' => [
                'me' => $lastYearMe,
                'top' => !empty($lastYearTopMap) 
                    ? max($lastYearTopMap) 
                    : 0,
            ]
        ]
    ];
}

/**
 * Save performance data to the key_storage_item table
 */
private function savePerformanceDataToCache($key, $data)
{
    // Try to find existing cache record by key
    $model = KeyStorageItem::findOne(['key' => $key]);
    
    // If no record exists, create a new KeyStorageItem model
    if (!$model) {
        $model = new KeyStorageItem();
        $model->key = $key;
    }
    
    // Save the performance data as a JSON-encoded string
    $model->value = json_encode($data);
    $model->save();
    
    // Save a historical snapshot under a key like 'performance_history_2025-04'
    $historicalKey = 'performance_history_' . date('Y-m');
    $historyModel = KeyStorageItem::findOne(['key' => $historicalKey]);
    
    // Only save history once per month if it doesn't already exist
    if (!$historyModel) {
        $historyModel = new KeyStorageItem();
        $historyModel->key = $historicalKey;
        $historyModel->value = json_encode($data);
        $historyModel->save();
    }
}

/**
 * Prepares performance data for chart rendering.
 *
 * @param array $performanceData      Data returned from calculatePerformanceData()
 * @param array $chartLabels          X-axis labels (months like ['2024-05', '2024-06', ...])
 * @param int $loggedInProviderId     Currently logged-in provider ID to highlight "Me"
 * @return array                      Formatted labels and datasets for use in Chart.js
 */
private function formatPerformanceData($performanceData, $chartLabels, $loggedInProviderId)
{
    $datasets = [];
    
    // Define a set of color codes to use for each line in the chart
    $colors = [
        'rgba(75, 192, 192, 1)',  // Teal-ish (for Me)
        'rgba(255, 99, 132, 1)',  // Red
        'rgba(54, 162, 235, 1)',  // Blue
        'rgba(255, 206, 86, 1)',  // Yellow
        'rgba(153, 102, 255, 1)', // Purple
        'rgba(255, 159, 64, 1)'   // Orange
    ];
    
    // Add dataset for "Me" (current provider)
    $datasets[] = [
        'label' => 'Me',
        'data' => array_values($performanceData['meData']), // Values over months
        'borderColor' => $colors[0],                        // Use the first color
        'backgroundColor' => 'rgba(75, 192, 192, 0.2)',     // Semi-transparent fill
        'fill' => false,
        'tension' => 0.3                                    // Smooth curves
    ];
    
    $colorIndex = 1; // Start from second color for other providers

    // Add datasets for top 5 performers excluding the current provider
    foreach ($performanceData['topPerformerIds'] as $key=> $providerId) {
        // Skip current provider to avoid duplicate display
        if ($providerId == $loggedInProviderId) {
            continue;
        }
        
        // Get the provider's display name (or fallback if missing)
        $providerName = isset($performanceData['providers'][$providerId]['title']) 
            ? (Yii::$app->user->role == 'provider' ? $key+1 :$performanceData['providers'][$providerId]['title'] )
            : 'Provider #' . $providerId;
        
        // Add each top provider's data to the chart
        $datasets[] = [
            'label' => $providerName,
            'data' => array_values($performanceData['topPerformersData'][$providerId]),
            'borderColor' => $colors[$colorIndex % count($colors)], // Rotate colors
            'backgroundColor' => 'rgba(0, 0, 0, 0)', // Transparent fill
            'fill' => false,
            'tension' => 0.3
        ];
        
        $colorIndex++; // Move to next color
    }
    
    // Return formatted labels and datasets for use in front-end chart rendering
    return [
        'labels' => json_encode($chartLabels), // Months on x-axis
        'data' => json_encode($datasets),      // All lines on chart
        'tableData' => $performanceData['tableData'] // Summary stats for table
    ];
}
}