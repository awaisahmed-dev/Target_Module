<?php

namespace backend\modules\issuetracker\controllers;

use Yii;
use backend\modules\issuetracker\models\IssueTracker;
use backend\modules\issuetracker\models\TimelineEvent;
use yii\web\Controller;
use yii\db\Query;

/**
 * DashboardController implements dashboard actions for Issue Tracker analytics.
 */

class DashboardController extends Controller
{
    /**
     * Dashboard index page with various statistics and charts
     * @return mixed
    */
    
    public $freeAccess = true;

    /**
     * Status mapping array
     * @return array
     */
    protected function getStatusMapping()
    {
        return [
            '01' => 'New',
            '03' => 'Need More Details',           
            '02' => 'Hold-Future Fix',
            '12' => 'Development Queue',
            '04' => 'In Progress',
            '105' => 'Developer QA',
            '106' => 'Failed QA',
            '05' => 'Ready for Testing',
            '06' => 'Fixed or Completed',
            '07' => 'Not Required/Out Of Scope',
        ];
    }

    /**
     * Get completed status codes
     * @return array
     */
    protected function getCompletedStatusCodes()
    {
        return ['06', '07']; // Fixed or Completed, Not Required/Out Of Scope
    }

    /**
     * Get open status codes
     * @return array
     */
    protected function getOpenStatusCodes()
    {
        return ['01']; // New
    }

    /**
     * Get in progress status codes
     * @return array
     */
    protected function getInProgressStatusCodes()
    {
        return ['04', '105', '106', '05']; // In Progress, Developer QA, Failed QA, Ready for Testing
    }

    public function actionIndex()
    {
        $ticketsByStatus = $this->getTicketsByStatus();
        
        $ticketsByType = $this->getTicketsByType();
        
        $ticketsByPriority = $this->getTicketsByPriority();
        
        $completionStats = $this->getCompletionStats();
        
        $ticketsByUser = $this->getTicketsByUser();
        
        $overallStats = $this->getOverallStats();

        return $this->render('index', [
            'ticketsByStatus' => $ticketsByStatus,
            'ticketsByType' => $ticketsByType,
            'ticketsByPriority' => $ticketsByPriority,
            'completionStats' => $completionStats,
            'ticketsByUser' => $ticketsByUser,
            'overallStats' => $overallStats,
        ]);
    }

    /**
     * Get tickets count grouped by status
     * @return array
     */
    protected function getTicketsByStatus()
    {
        $statusMapping = $this->getStatusMapping();
        $results = (new Query())
            ->select(['status', 'COUNT(*) as count'])
            ->from('issue_tracker')
            ->groupBy('status')
            ->all();

        // Map status codes to labels
        foreach ($results as &$result) {
            $result['status_label'] = $statusMapping[$result['status']] ?? 'Unknown Status';
        }

        return $results;
    }

    /**
     * Get tickets count grouped by type
     * @return array
     */
    protected function getTicketsByType()
    {
        return (new Query())
            ->select(['type', 'COUNT(*) as count'])
            ->from('issue_tracker')
            ->groupBy('type')
            ->all();
    }

    /**
     * Get tickets count grouped by priority
     * @return array
     */
    protected function getTicketsByPriority()
    {
        return (new Query())
            ->select(['priority', 'COUNT(*) as count'])
            ->from('issue_tracker')
            ->groupBy('priority')
            ->orderBy(['priority' => SORT_ASC])
            ->all();
    }

    /**
     * Get completion statistics for different time periods
     * @return array
     */
   protected function getCompletedTicketsCount($start, $end)
{
    return (new \yii\db\Query())
        ->from('issue_tracker')
        ->where(['between', 'updated_at', $start, $end])
        ->count();
}

protected function getCompletionStats()
{
    $now = time();
    $startOfWeek = strtotime('monday this week', $now);
    $startOfLastWeek = strtotime('monday last week', $now);
    $startOfMonth = strtotime('first day of this month', $now);
    $startOfYear = strtotime('first day of january this year', $now);

    return [
        'this_week'  => $this->getCompletedTicketsCount($startOfWeek, $now),
        'last_week'  => $this->getCompletedTicketsCount($startOfLastWeek, $startOfWeek - 1),
        'this_month' => $this->getCompletedTicketsCount($startOfMonth, $now),
        'this_year'  => $this->getCompletedTicketsCount($startOfYear, $now),
    ];
}


    /**
     * Get tickets count grouped by user
     * @return array
     */
    protected function getTicketsByUser()
    {
        $completedStatusCodes = $this->getCompletedStatusCodes();
        $openStatusCodes = $this->getOpenStatusCodes();
        $inProgressStatusCodes = $this->getInProgressStatusCodes();

        $completedStatusStr = '"' . implode('","', $completedStatusCodes) . '"';
        $openStatusStr = '"' . implode('","', $openStatusCodes) . '"';
        $inProgressStatusStr = '"' . implode('","', $inProgressStatusCodes) . '"';

        return (new Query())
            ->select([
                'u.username',
                'u.id as user_id',
                'COUNT(it.id) as total_tickets',
                "SUM(CASE WHEN it.status IN ({$completedStatusStr}) THEN 1 ELSE 0 END) as completed_tickets",
                "SUM(CASE WHEN it.status IN ({$openStatusStr}) THEN 1 ELSE 0 END) as open_tickets",
                "SUM(CASE WHEN it.status IN ({$inProgressStatusStr}) THEN 1 ELSE 0 END) as in_progress_tickets"
            ])
            ->from('issue_tracker it')
            ->leftJoin('user u', 'it.created_by = u.id')
            ->groupBy('it.created_by')
            ->orderBy(['total_tickets' => SORT_DESC])
            ->limit(10)
            ->all();
    }

    /**
     * Get overall statistics
     * @return array
     */
    protected function getOverallStats()
    {
        $completedStatusCodes = $this->getCompletedStatusCodes();
        $openStatusCodes = $this->getOpenStatusCodes();
        $inProgressStatusCodes = $this->getInProgressStatusCodes();

        $totalTickets = IssueTracker::find()->count();
        $openTickets = IssueTracker::find()->where(['in', 'status', $openStatusCodes])->count();
        $inProgressTickets = IssueTracker::find()->where(['in', 'status', $inProgressStatusCodes])->count();
        $completedTickets = IssueTracker::find()
            ->where(['in', 'status', $completedStatusCodes])
            ->count();

        // Calculate average resolution time (in days)
        $avgResolutionTime = (new Query())
            ->select(['AVG(updated_at - created_at) / 86400 as avg_days'])
            ->from('issue_tracker')
            ->where(['in', 'status', $completedStatusCodes])
            ->scalar();

        return [
            'total_tickets' => $totalTickets,
            'open_tickets' => $openTickets,
            'in_progress_tickets' => $inProgressTickets,
            'completed_tickets' => $completedTickets,
            'completion_rate' => $totalTickets > 0 ? round(($completedTickets / $totalTickets) * 100, 1) : 0,
            'avg_resolution_days' => round($avgResolutionTime ?? 0, 1),
        ];
    }

    /**
     * Get priority distribution data for charts
     * @return mixed
     */
    public function actionPriorityChart()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        return $this->getTicketsByPriority();
    }

    /**
     * Get status distribution data for charts
     * @return mixed
     */
    public function actionStatusChart()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        return $this->getTicketsByStatus();
    }
}