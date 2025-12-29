<?php
namespace backend\controllers;
use yii\db\Query;
use yii\data\ArrayDataProvider;
use backend\models\search\TimelineEventSearch;
use webvimark\components\AdminDefaultController;
use Yii;
use DateTime;
use yii\web\Controller;
use \backend\modules\timetrack\models\Provider;
use \backend\modules\timetrack\models\Invoice;
use \backend\modules\timetrack\models\TimeEntry;
use \backend\modules\timetrack\models\TimeOff;
use \backend\modules\timetrack\models\DuePayments;
use \backend\modules\timetrack\models\Credentials;
use yii\db\Expression;
use common\components\DashboardTrait;
use backend\models\ServiceFeedbackReportsTrait;
use common\models\KeyStorageItem;
use backend\modules\timetrack\models\MultipleScheduleTrait;

/**
 * Description of DashboardController
 *
 * @author Analyst
 */
class DashboardController extends AdminDefaultController
{
    use MultipleScheduleTrait; 
    // public $freeAccessActions = ['progress-feedback-reports', 'index'];
    use DashboardTrait, ServiceFeedbackReportsTrait;
   


    public $layout = 'common';
    //    public $freeAccess = true;
    protected $courseArray = array();
    /**
     * Lists all TimelineEvent models.
     * @return mixed
     */

    // Add a command to refresh cache if needed
    // Could be used in console controller or as an action
    public function actionRefreshPerformanceCache()
    {
        if (Yii::$app->user->can('admin')) {
            $dashboardHelper = new class { use DashboardTrait; };
            $dashboardHelper->getProviderPerformanceChartData(Yii::$app->user->id, true); // Force refresh
            Yii::$app->session->setFlash('success', 'Performance data cache has been refreshed.');
        }
        return $this->redirect(['index']);
    }
    public function actionIndex()
    {   
        if(Yii::$app->user->role == 'provider')
            $_provider_id = Yii::$app->user->provider->id;
        $searchModel = new TimelineEventSearch();
        $request = Yii::$app->request;
       
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $last30Days = (new \DateTime('-30 days'))->format('Y-m-d');

        $chartData = (new class { use DashboardTrait; })->getFeeBreakdownChartData();
        $clientChartData = (new class { use DashboardTrait; })->getClientChargeBreakdownChartData();
       
        $identity = Yii::$app->user;
    $isAdmin = $identity->role=='trackAdmin';
    echo "<!-- Debug: User ID: {$identity->id}, Role: {$identity->role}, IsAdmin: " . ($isAdmin ? 'true' : 'false') . " -->";
    // Default values
    $providerPerformanceTableData = [];
    $providerPerformanceLabels = '[]';
    $providerPerformanceDatasets = '[]';
    
    if (!$identity || $identity->role !== 'provider' && !$isAdmin) {
        // Not a provider or admin, skip rendering chart
    } else {
        $loggedInProviderId = $identity->id;
        
        $dashboardHelper = new class { use DashboardTrait; };
        
        // Force refresh of data if admin
        $forceRefresh = $isAdmin;
        $providerPerformanceData = $dashboardHelper->getProviderPerformanceChartData($loggedInProviderId, $forceRefresh);
        
        $providerPerformanceLabels = $providerPerformanceData['labels'];
        $providerPerformanceDatasets = $providerPerformanceData['data'];
        $providerPerformanceTableData = $providerPerformanceData['tableData'];
        Yii::debug("Provider Performance Labels: " . $providerPerformanceLabels);
Yii::debug("Provider Performance Datasets: " . $providerPerformanceDatasets);
    }
    
        $activeClinicGroupCount = \backend\modules\timetrack\models\Client::find()
            ->where(['client.status' => 1])
            ->andWhere([
                'exists',
                TimeEntry::find()
                    ->select(new Expression('1'))
                    ->where('time_entry.client_id = client.id')
                    ->andWhere(['>=', 'time_entry.created_at', $last30Days])
            ])
            ->count();

        // Get the total number of clients with status = 1
        $totalClients = \backend\modules\timetrack\models\Client::find()
            ->where(['status' => 1])
            ->count();

        // Get the count of active locations with time entries in the last 30 days
        $activeLocationCount = \backend\modules\general_options\models\Location::find()
            ->where(['location.status' => 1])
            ->andWhere([
                'exists',
                TimeEntry::find()
                    ->select(new Expression('1'))
                    ->where('time_entry.location_id = location.id')
                    ->andWhere(['>=', 'time_entry.created_at', $last30Days])
            ])
            ->count();

        // Get the total number of locations with status = 1
        $totalLocations = \backend\modules\general_options\models\Location::find()
            ->where(['status' => 1])
            ->count();

        // Get the count of active providers with time entries in the last 30 days
        $activeProviderCount = Provider::find()
            ->where(['provider.status' => 1])
            ->andWhere([
                'exists',
                TimeEntry::find()
                    ->select(new Expression('1'))
                    ->where('time_entry.provider_id = provider.id')
                    ->andWhere(['>=', 'time_entry.created_at', $last30Days])
            ])
            ->count();

        // Get the total number of providers with status = 1
        $totalProviders = Provider::find()
            ->where(['status' => 1])
            ->count();
        $providersByState = Provider::find()
            ->select(['COALESCE(s.state_name, "Unassigned") as state', 'COUNT(*) AS count'])
            ->leftJoin('states s', 'provider.state_id = s.id')
            ->where(['provider.status' => 1])
            
            ->groupBy('s.state_name')
            ->asArray()
            ->all();


           
            $providersByTitle = (new \yii\db\Query())
    ->select(['surname' => 'COALESCE(up.surname, "Unspecified")', 'count' => 'COUNT(*)'])
    ->from(['p' => 'provider'])
    ->leftJoin(['u' => 'user'], 'p.user_id = u.id')
    ->leftJoin(['up' => 'user_profile'], 'u.id = up.user_id')
    ->where(['p.status' => 1])
   
    ->andWhere(['IS NOT', 'up.surname', null])
    ->groupBy('up.surname')
    ->all();

        





    $startOfMonth = strtotime(date('Y-m-01 00:00:00'));
    $endOfMonth = strtotime(date('Y-m-t 23:59:59'));
    
    $totalSubmittedTimesheets = TimeEntry::find()
        // ->where(['between', 'created_at', $startOfMonth, $endOfMonth])
        ->where(['Month(start_time)'=> date('m'), 'Year(start_time)'=> date('Y')])
        ->andFilterWhere(['provider_id' => $_provider_id])
        ->count();
    

        // Total active providers' timesheets (only from active providers)
        $totalActiveProvidersTimesheets = Provider::find()
            ->where(['provider.status' => 1]) 
            ->andWhere([
                'exists',
                TimeEntry::find()
                    ->select(new Expression('1'))
                    ->where('time_entry.provider_id = provider.id')
                    ->andWhere(['>=', 'time_entry.created_at', $last30Days])
            ])
            ->count();





       // Get first and last day of the **previous month**
$startOfLastMonth = date('Y-m-01 00:00:00', strtotime('first day of last month'));
$endOfLastMonth = date('Y-m-t 23:59:59', strtotime('last day of last month'));
$_provider_id = Yii::$app->user->provider->id;
$pendingTimesheetsCount = TimeEntry::find()
    ->where(['status' => 1])
    ->andWhere(['between', 'start_time', $startOfLastMonth, $endOfLastMonth])
    ->andFilterWhere(['provider_id' => $_provider_id])
    ->count();



            $pendingTimesheets = TimeEntry::find()
    
   ->where(['is_approved' => 0]) 
                ->andFilterWhere(['provider_id' => $_provider_id])
                ->andWhere(['>=', 'created_at', $last30Days]) 
                ->all();

        $pendingTimesheetsDataProvider = new ArrayDataProvider([
            'allModels' => $pendingTimesheets, 
            'pagination' => [
                'pageSize' => 15, 
            ],
        ]);


        $totalAmountSubmitted = Invoice::find()
    ->sum('total_amount');

$totalAmountSubmitted = $totalAmountSubmitted ? (float) $totalAmountSubmitted : 0;
if(Yii::$app->user->role == 'provider' and $_provider_id){
    $totalAmountSubmittedByProvider = DuePayments::find()
    ->where(['status' => 1])
    ->andFilterWhere(['provider_id' => $_provider_id])
    ->sum('total_amount');
}

$barChartData = [];
        $barChartLabels = [];

        // Loop through the last 12 months
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i month"));
            $monthStart = $month . "-01";
            $monthEnd = date("Y-m-t", strtotime($monthStart));

            // Fetch total invoice amount for this month
            $totalAmount = Invoice::find()
                ->where(['between', 'date', $monthStart, $monthEnd])
                ->sum('total_amount');

            $barChartData[] = $totalAmount ? floatval($totalAmount) : 0;
            $barChartLabels[] = date('M Y', strtotime($monthStart)); 
}
$priorMonth = date('Y-m', strtotime('-1 month'));
    $priorMonthStart = $priorMonth . "-01";
    $priorMonthEnd = date("Y-m-t", strtotime($priorMonthStart));

    // Fetch total amount due for the prior month
    $totalAmountDuePriorMonth = DuePayments::find()
        ->where(['between', 'date', $priorMonthStart, $priorMonthEnd])
        ->sum('total_amount');

    $totalAmountDuePriorMonth = $totalAmountDuePriorMonth ? (float) $totalAmountDuePriorMonth : 0;

    // Prepare bar chart data for due payments
    $duePaymentsChartData = [];
    $duePaymentsChartLabels = [];

    for ($i = 11; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i month"));
        $monthStart = $month . "-01";
        $monthEnd = date("Y-m-t", strtotime($monthStart));

        // Fetch total amount due for this month
        $totalAmount = DuePayments::find()
            ->where(['between', 'date', $monthStart, $monthEnd])
            ->sum('total_amount');

        $duePaymentsChartData[] = $totalAmount ? floatval($totalAmount) : 0;
        $duePaymentsChartLabels[] = date('M Y', strtotime($monthStart));
    }

    $totalHoursInvoicedPriorMonth = TimeEntry::find()
    ->where(['between', 'end_time', $priorMonthStart, $priorMonthEnd])
    ->sum('duration');

$totalHoursInvoicedPriorMonth = $totalHoursInvoicedPriorMonth ? (float) $totalHoursInvoicedPriorMonth : 0;

// Prepare bar chart data for hours invoiced
$hoursInvoicedChartData = [];
$hoursInvoicedChartLabels = [];

for ($i = 11; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i month"));
    $monthStart = $month . "-01";
    $monthEnd = date("Y-m-t", strtotime($monthStart));

    // Fetch total hours invoiced for this month
    $totalHours = TimeEntry::find()
        ->where(['between', 'end_time', $monthStart, $monthEnd])
        ->sum('duration');

    $hoursInvoicedChartData[] = $totalHours ? floatval($totalHours) : 0;
    $hoursInvoicedChartLabels[] = date('M Y', strtotime($monthStart));
}

$expiryChartData = [
    '30_days' => 0,
    '60_days' => 0,
    '90_days' => 0
];
$expiryChartLabels = ['30 Days', '60 Days', '90 Days'];
$expiryColors = ['rgba(255, 0, 0, 0.6)', 'rgba(255, 165, 0, 0.6)', 'rgba(255, 255, 0, 0.6)'];
$expiryDetails = [];

$currentDate = date('Y-m-d');
$thirtyDays = date('Y-m-d', strtotime('+30 days'));
$sixtyDays = date('Y-m-d', strtotime('+60 days'));
$ninetyDays = date('Y-m-d', strtotime('+90 days'));

// Use Query builder with aliases to avoid ambiguous column names
$credentials = (new \yii\db\Query())
    ->select([
        'c.id', 
        'c.medical_license_expiration_date',
        'p.title AS provider_name'
    ])
    ->from(['c' => 'credentials'])
    ->leftJoin(['p' => 'provider'], 'c.provider_id = p.id')
    ->where(['c.organization_id' => \Yii::$app->user->identity->organization_id]) // Specify which table's organization_id
    ->orderBy(['c.medical_license_expiration_date' => SORT_ASC])->all();

foreach ($credentials as $credential) {
    $expiryDate = date('Y-m-d', strtotime($credential['medical_license_expiration_date']));
    
    if ($expiryDate <= $thirtyDays && $expiryDate >= $currentDate) {
        $expiryChartData['30_days']++;
        $expiryDetails[] = [
            'name' => $credential['provider_name'],
            'expiry_date' => $credential['medical_license_expiration_date'],
            'category' => '30 Days'
        ];
    } elseif ($expiryDate <= $sixtyDays && $expiryDate > $thirtyDays) {
        $expiryChartData['60_days']++;
        $expiryDetails[] = [
            'name' => $credential['provider_name'],
            'expiry_date' => $credential['medical_license_expiration_date'],
            'category' => '60 Days'
        ];
    } elseif ($expiryDate <= $ninetyDays && $expiryDate > $sixtyDays) {
        $expiryChartData['90_days']++;
        $expiryDetails[] = [
            'name' => $credential['provider_name'],
            'expiry_date' => $credential['medical_license_expiration_date'],
            'category' => '90 Days'
        ];
    }
    
}



$timesheetChartLabels = [];
    $timesheetChartData = [];
    
    $currentMonth = date('Y-m');
    $priorMonth = date('Y-m', strtotime('-1 month'));
    
    $timesheetData = TimeEntry::find()
    ->select(["DATE_FORMAT(FROM_UNIXTIME(created_at), '%Y-%m') AS month", "SUM(addon_sum + total_fee) AS total_amount"])
    ->where(['>=', 'created_at', strtotime('-11 months')]) 
    ->groupBy("month")
    ->orderBy("month ASC")
    ->asArray()
    ->all();

    
    $monthlyTimesheetData = [];
    
    foreach ($timesheetData as $entry) {
        $monthlyTimesheetData[$entry['month']] = (float) $entry['total_amount'];
    }

    // Fill missing months with zero values
    for ($i = 11; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $timesheetChartLabels[] = date('M Y', strtotime("-$i months"));
        $timesheetChartData[] = $monthlyTimesheetData[$month] ?? 0;
    }


    /**Progress feedback reports start*/
        $reportBy = 'provider_id'; $_month = null; $_year = date('Y');
        if(Yii::$app->user->role == 'provider')$provider_id = $_GET['selectedProvider'] = Yii::$app->user->provider->id;
        $lastMonthlReport = $this->processLastMonthData($reportBy, $_month, $_year);
        $lastMonthlReportSUM = $this->getMonthlyReportSUM($_year, $_month, $provider_id );
        $pastMonthsStats = $this->getPastMonthsStats($_year, $_month, $provider_id );
        $pastMonthsProviderStats = $this->getPastMonthsProviderStats($_year, $_month, null,$provider_id); $pastMonthsLocationStats = $this->getPastMonthsLocationStats($_year, $_month, $provider_id );
        $pastMonthsClinicStats = $this->getClinicsMonthlyReport('clinic_id',$_month, $_year);
        
       
    /**Progress feedback reports end*/     

    $this->loadMultipleSchedules(date('m', strtotime('last month')), date('Y')); // This will load schedules in thisSchedules
    $priorMonthschedules = $this->thisSchedules;
    $this->thisSchedules = null;
     $this->loadMultipleSchedules(Yii::$app->request->get('schedule_month'), Yii::$app->request->get('schedule_year')); // This will load schedules in thisSchedules
    
    $thisMonthschedules = $this->thisSchedules;
    
    $priorMonthTotal = $monthlyTimesheetData[$priorMonth] ?? 0;
    $pendingTimeoff = Timeoff::find()->where('approved_by is null')->andWhere(['status' =>1])->count();

    $view = 'index';
    if(Yii::$app->user->role == 'provider'){
        $view = 'index-provider';
    }

        return $this->render($view, [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'activeClinicGroupCount' => $activeClinicGroupCount,
            'activeLocationCount' => $activeLocationCount,
            'totalActiveProviders' => $activeProviderCount,
            'totalProviders' => $totalProviders,
            'totalClients' => $totalClients,
            'totalLocations' => $totalLocations,
            'providersByState' => $providersByState,
            'providersByTitle' => $providersByTitle,
            'pendingTimesheetsCount' => $pendingTimesheetsCount,
            'pendingTimesheets' => $pendingTimesheetsDataProvider,
            'totalSubmittedTimesheets' => $totalSubmittedTimesheets,
            'totalActiveProvidersTimesheets' => $totalActiveProvidersTimesheets,
            'totalAmountSubmitted' => $totalAmountSubmitted,
            'totalAmountSubmittedByProvider' => $totalAmountSubmittedByProvider,
            // 'target'               => $target,
            'barChartData' => json_encode($barChartData),
            'barChartLabels' => json_encode($barChartLabels),
            'feeChartLabels' => $chartData['feeChartLabels'],
            'feeChartDatasets' => $chartData['feeChartDatasets'],
            'clientChartLabels' => $clientChartData['clientChartLabels'],
            'clientChartDatasets' => $clientChartData['clientChartDatasets'],


            'totalAmountDuePriorMonth' => $totalAmountDuePriorMonth,
            'duePaymentsChartLabels' => $duePaymentsChartLabels,
            'duePaymentsChartData' => $duePaymentsChartData,
            // 'period'               => $period,
            // 'clinic'               => $clinic,
            // 'startDate'            => $start->format('Y-m-d'),
            // 'endDate'              => $end->format('Y-m-d'),
            'totalHoursInvoicedPriorMonth' => $totalHoursInvoicedPriorMonth,
            'hoursInvoicedChartLabels' => $hoursInvoicedChartLabels,
            'hoursInvoicedChartData' => $hoursInvoicedChartData,
            'expiryChartLabels' => $expiryChartLabels,
            'expiryColors' => $expiryColors,
            'expiryDetails' => $expiryDetails,
            'expiryChartData' => $expiryChartData,
            'timesheetChartLabels' => $timesheetChartLabels,
            'timesheetChartData' => $timesheetChartData,
            'priorMonthTotal' => $priorMonthTotal,
            'providerPerformanceLabels' => $providerPerformanceLabels,
            'providerPerformanceDatasets' => $providerPerformanceDatasets,
            'providerPerformanceTableData' => $providerPerformanceTableData,

            'monthlyReport' => $lastMonthlReport,
            'reportBy' => $reportBy,
            'lastMonthlReportSUM' => $lastMonthlReportSUM[0],
            'pastMonthsStats' => $pastMonthsStats,
            'pastMonthsProviderStats' => $pastMonthsProviderStats,
            'pastMonthsLocationStats' => $pastMonthsLocationStats,
            'pastMonthsClinicStats' => $pastMonthsClinicStats,

            'priorMonthschedules' => $priorMonthschedules,
            'priortimeEntry' => new TimeEntry(),
            'schedules' => $thisMonthschedules,
            'timeEntry' => new TimeEntry(),
            'pendingTimeoff' => $pendingTimeoff
        ]);
    }

    public function actionProgressFeedbackReports($reportBy = 'provider_id', $_month = null, $_year = null, $selectedLocation = null, $selectedProvider = null, $_quarter = null)
    {  
        // As we have to receive data in post for multiple selection.
        $_year =(Yii::$app->request->post('_year')? Yii::$app->request->post('_year'):date('Y'));
        $_month =(Yii::$app->request->post('_month')? Yii::$app->request->post('_month'):null);
        $reportBy =(Yii::$app->request->get('reportBy')? Yii::$app->request->get('reportBy'):'provider_id');
        $selectedLocation =(Yii::$app->request->post('selectedLocation')? Yii::$app->request->post('selectedLocation'):Yii::$app->request->get('selectedLocation'));
        $selectedProvider =(Yii::$app->request->post('selectedProvider')? Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider'));

        $lastMonthlReport = $this->processLastMonthData($reportBy, $_month, $_year, quarter: $_quarter);
        $lastMonthlReportSUM = $this->getMonthlyReportSUM($_year, $_month, quarter: $_quarter);
        $pastMonthsStats = $this->getPastMonthsStats($_year, $_month, $selectedProvider, $selectedLocation, quarter: $_quarter);
        $pastMonthsProviderStats = $this->getPastMonthsProviderStats($_year, $_month, $selectedLocation, $selectedProvider, quarter: $_quarter); $pastMonthsLocationStats = $this->getPastMonthsLocationStats($_year, $_month, $selectedProvider, $selectedLocation, quarter: $_quarter);
        $pastMonthsClinicStats = $this->getClinicsMonthlyReport('clinic_id',$_month, $_year, quarter: $_quarter);
        
        return $this->render('progress-feedback-reports',
         ['monthlyReport' => $lastMonthlReport, 'reportBy' => $reportBy, 'lastMonthlReportSUM' => $lastMonthlReportSUM[0],
          'pastMonthsStats' => $pastMonthsStats, 'pastMonthsProviderStats' => $pastMonthsProviderStats, 'pastMonthsClinicStats' => $pastMonthsClinicStats, 'pastMonthsLocationStats' => $pastMonthsLocationStats
         ]);
    }

    public function actionApplicationReports()
    {
        $searchModel = new TimelineEventSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->sort = [
            'defaultOrder' => ['created_at' => SORT_DESC]
        ];
        $intake = \backend\modules\studentms\models\Intake::find()->admission()->one();
        return $this->render('application-reports', ['reports' => $this->getReport($intake->id), 'intake' => $intake]);
    }

    public function actionDataReports()
    {

        $dataReport = $this->dataReport();
        $applicationDataReport = $this->applicationDataReport();
        return $this->render('data-reports', ['dataReport' => $dataReport, 'applicationDataReport' => $applicationDataReport]);
    }

    protected function getReport($intake = null, $month = null, $year = null)
    {
        $reportTypes = ['proposed_programme', 'ethnicity', 'campus_location', 'mode_of_study', 'nationality', 'gender'];

        foreach ($reportTypes as $reportType) {

            $report[$reportType] = \frontend\modules\studentms\models\ApplicationDetail::find()
                ->select('intake_id, ' . $reportType . ',  count(application_id) application_count')
                ->andWhere(['not', [$reportType => null]])
                ->andWhere(['intake_id' => $intake])
                //                ->andWhere(['MONTH(DATE)' => $month, 'Year(DATE)' => $year] )
//                ->andWhere(['hospital_id' => Yii::$app->user->hospital->id, 'status'=>1] )
                ->groupBy($reportType)->orderBy(['application_count' => SORT_DESC])->all();

        }
        return $report;

    }

    protected function dataReport()
    {

        $data = array();
        $courseArray = array();

        $studentObj = \backend\modules\studentms\models\Student::find();

        foreach (\backend\modules\studentms\models\Course::findAll(['status' => 1]) as $course) {
            $courseArray[$course->id]['title'] = $course->title;
        }
        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id'])->where(['status' => 1])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['student_count'] = $course->student_count;
        }
        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id'])->where(['status' => 1, 'gender' => 'male'])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['male_count'] = $course->student_count;
        }
        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id'])->where(['status' => 1, 'gender' => 'female'])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['female_count'] = $course->student_count;
        }
        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id'])->leftJoin('application_detail as app', 'student.application_id = app.application_id')->where(['student.status' => 1, 'app.applicant_type' => 0])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['ukstudent_count'] = $course->student_count;
        }
        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id'])->leftJoin('application_detail as appd', 'student.application_id = appd.application_id')->where(['student.status' => 1, 'appd.applicant_type' => 1])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['overseastudent_count'] = $course->student_count;
        }
        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id']) //                ->leftJoin('application_detail as appe', 'student.application_id = appe.application_id')
            ->where(['student.status' => 1])->andWhere(['in', 'ethinicity', [10, 13, 14, 16, 19]])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['whitestudent_count'] = $course->student_count;
        }

        foreach (\backend\modules\studentms\models\Student::find()->select(['COUNT(student.id) as student_count', 'course_id'])->leftJoin('student_information as ust_info', 'student.id = ust_info.student_id')->where(['student.status' => 1,])->andWhere(['>', 'ust_info.date_of_birth', '2000-01-01'])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['tw_count'] = $course->student_count;
        }

        foreach (\backend\modules\studentms\models\Student::find()->select(['COUNT(student.id) as student_count', 'course_id'])->leftJoin('student_information as st_info', 'student.id = st_info.student_id')->where(['student.status' => 1,])->andWhere(['<', 'st_info.date_of_birth', '2000-01-01'])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['twplus_count'] = $course->student_count;
        }

        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id']) //                ->leftJoin('application_detail as appe', 'student.application_id = appe.application_id')
            ->where(['student.status' => 1])->andWhere(['not in', 'ethinicity', [10, 13, 14, 16, 19]])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['otherstudent_count'] = $course->student_count;
        }

        foreach ($studentObj->select(['COUNT(student.id) as student_count', 'course_id'])->leftJoin('application_detail as appdis', 'student.application_id = appdis.application_id')->where(['student.status' => 1,])->andWhere(['!=', 'appdis.disablity_health_condition', NULL])->groupBy('course_id')->all() as $course) {
            $courseArray[$course->course_id]['disable_count'] = $course->student_count;
        }





        return $courseArray;
    }


    protected function applicationDataReport()
    {

        $data = array();
        $courseArray = array();

        $intake = \backend\modules\studentms\models\Intake::find()->admission()->one();

        $applicationObj = \frontend\modules\studentms\models\ApplicationDetail::find();


        foreach (\backend\modules\studentms\models\Course::findAll(['status' => 1]) as $course) {
            $courseArray[$course->id]['title'] = $course->title;
        }

        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['application_count'] = $course->application_count;
        }

        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => 0])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['pending_count'] = $course->application_count;
        }
        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => 0])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['pending_count'] = $course->application_count;
        }

        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => 1])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['approved_count'] = $course->application_count;
        }
        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => 5]) //->andWhere(['IS NOT', 'agreement_consent', NULL ])
            ->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['inprogress_count'] = $course->application_count;
        }
        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => 4])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['deffered_count'] = $course->application_count;
        }
        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => 10])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['enrolled_count'] = $course->application_count;
        }

        foreach ($applicationObj->select(['COUNT(application_id) as application_count', 'proposed_programme'])->where(['intake_id' => $intake->id, 'status' => -10])->groupBy('proposed_programme')->all() as $course) {
            $courseArray[$course->proposed_programme]['withdrawn_count'] = $course->application_count;
        }



        return $courseArray;
    }


}
