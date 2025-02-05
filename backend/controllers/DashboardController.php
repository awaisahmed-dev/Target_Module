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
use yii\db\Expression;

/**
 * Description of DashboardController
 *
 * @author Analyst
 */
class DashboardController extends AdminDefaultController
{
    public $layout = 'common';
    //    public $freeAccess = true;
    protected $courseArray = array();
    /**
     * Lists all TimelineEvent models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TimelineEventSearch();
        $request = Yii::$app->request;

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $last30Days = (new \DateTime('-30 days'))->format('Y-m-d');
        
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
            ->andWhere(['provider.organization_id' => 15])
            ->groupBy('s.state_name')
            ->asArray()
            ->all();


        $providersByTitle = (new Query())
            ->select(['surname' => 'COALESCE(up.surname, "Unspecified")', 'count' => 'COUNT(*)'])
            ->from(['p' => 'provider'])
            ->leftJoin(['u' => 'user'], 'p.user_id = u.id')
            ->leftJoin(['up' => 'user_profile'], 'u.id = up.user_id')
            ->where(['p.status' => 1])
            ->andWhere(['IS NOT', 'up.surname', null])
            ->groupBy('up.surname')
            ->all();

        $totalSubmittedTimesheets = TimeEntry::find()->count();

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





        $pendingTimesheetsCount = TimeEntry::find()
            ->where(['is_approved' => 0]) // Pending timesheets
            ->andWhere(['>=', 'time_entry.created_at', $last30Days])
            ->count();


        $pendingTimesheets = (new Query()) 
            ->select([
                't.id',
                'p.title AS provider_name',
                't.is_approved'
            ])
            ->from(['t' => 'time_entry']) 
            ->leftJoin(['p' => 'provider'], 't.provider_id = p.id') 
            ->where(['t.is_approved' => 0]) 
            ->andWhere(['>=', 't.created_at', $last30Days]) 
            ->all();

        $pendingTimesheetsDataProvider = new ArrayDataProvider([
            'allModels' => $pendingTimesheets, 
            'pagination' => [
                'pageSize' => 20, 
            ],
        ]);


        $period = $request->get('period', 'this_year');
        $clinic = $request->get('clinic', null);

        // Determine date range based on period filter
        switch ($period) {
            case 'last_month':
                $start = new DateTime(date('Y-m-01', strtotime("first day of last month")));
                $end   = new DateTime(date('Y-m-t', strtotime("last month")));
                break;
            case 'prior_month':
                $start = new DateTime(date('Y-m-01', strtotime("first day of -2 month")));
                $end   = new DateTime(date('Y-m-t', strtotime(" -2 month")));
                break;
            case 'this_quarter':
                $currentMonth = date('n');
                $quarter = ceil($currentMonth / 3);
                $startMonth = ($quarter - 1) * 3 + 1;
                $start = new DateTime(date('Y') . "-" . str_pad($startMonth, 2, '0', STR_PAD_LEFT) . "-01");
                $end = clone $start;
                $end->modify('+3 months -1 day');
                break;
            case 'last_quarter':
                $currentMonth = date('n');
                $quarter = ceil($currentMonth / 3);
                $lastQuarter = $quarter - 1;
                if ($lastQuarter < 1) {
                    $lastQuarter = 4;
                    $year = date('Y') - 1;
                } else {
                    $year = date('Y');
                }
                $startMonth = ($lastQuarter - 1) * 3 + 1;
                $start = new DateTime($year . "-" . str_pad($startMonth, 2, '0', STR_PAD_LEFT) . "-01");
                $end = clone $start;
                $end->modify('+3 months -1 day');
                break;
            case 'this_year':
                $start = new DateTime(date('Y') . "-01-01");
                $end   = new DateTime(date('Y') . "-12-31");
                break;
            case 'last_year':
                $year = date('Y') - 1;
                $start = new DateTime($year . "-01-01");
                $end   = new DateTime($year . "-12-31");
                break;
            default:
                $start = new DateTime(date('Y') . "-01-01");
                $end   = new DateTime(date('Y') . "-12-31");
                break;
        }

        // Query for total amount submitted within the period
        $invoiceQuery = Invoice::find();
        if ($clinic) {
            $invoiceQuery->andWhere(['client_id' => $clinic]);
        }
        $invoiceQuery->andWhere(['between', 'created_at', $start->format('Y-m-d'), $end->format('Y-m-d')]);
        $totalAmountSubmitted = $invoiceQuery->sum('total_amount');
        $totalAmountSubmitted = $totalAmountSubmitted ? $totalAmountSubmitted : 0;

        // Build data for the bar chart: Total Amount by Month for last 12 months
        $barChartData = [];
        $labels = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i month"));
            $monthStart = $month . "-01";
            $monthEnd = date("Y-m-t", strtotime($monthStart));

            $query = Invoice::find();
            if ($clinic) {
                $query->andWhere(['client_id' => $clinic]);
            }
            $query->andWhere(['between', 'created_at', $monthStart, $monthEnd]);
            $amount = $query->sum('total_amount');
            $barChartData[] = $amount ? (float) $amount : 0;
            $labels[] = date('M Y', strtotime($monthStart)); // e.g. "Jan 2025"
        }

        // Set a target value for demonstration (adjust as needed)
        $target = 100000;

       
    

        return $this->render('index', [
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
            'target'               => $target,
            'barChartData'         => $barChartData,
            'barChartLabels'       => $labels,
            'period'               => $period,
            'clinic'               => $clinic,
            'startDate'            => $start->format('Y-m-d'),
            'endDate'              => $end->format('Y-m-d'),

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
