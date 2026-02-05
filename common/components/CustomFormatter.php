<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\components;
use backend\modules\issuetracker\models\IssueTracker;

/**
 * Description of Statuslabel
 *
 * @author Analyst
 */
class CustomFormatter extends \yii\i18n\Formatter{
    //put your code here
    
    /**
     * 
     * @param type $status [] 
     * @return type
     */
    
    public function asStatuslabel($status = null) {
        
        if($status == '1' )   $statuslabel = "<span class='badge badge-success'>Active</span>";
         
		else if($status == '0')
            $statuslabel = "<span class='badge badge-danger'>Inactive</span>";
		else if($status == '2' || $status == '50')
            $statuslabel = "<span class='badge badge-primary'>Completed</span>";
        else if($status == '3')
            $statuslabel = "<span class='badge badge-warning'>Suspended</span>";
        else if($status == '4')
            $statuslabel = "<span class='badge badge-primary'>Withdrawn</span>";
		else if($status == '6')
            $statuslabel = "<span class='badge badge-info'>Alumni</span>";
		else if($status == '10')
            $statuslabel = "<span class='badge badge-primary'>Exempted</span>";
         else $statuslabel = $status;
        return $statuslabel; 
    }
    public function asTeStatuslabel($status = null) {
        
        if($status == '1' )   $statuslabel = "<span class='badge badge-warning'>Submitted</span>";
         
		else if($status == '0')
            $statuslabel = "<span class='badge badge-danger'>Inactive</span>";
		else if($status == '5' || $status == '50')
            $statuslabel = "<span class='badge badge-success'>Approved</span>";

         else $statuslabel = $status;
        return $statuslabel; 
    }
    public function asApplicationlabel($status = null) {
        
         if($status == '1' )   $statuslabel = "<span class='badge badge-primary'>Approved</span>";
         else if($status == '10' )   $statuslabel = "<span class='badge badge-success'>Enrolled</span>";
         else if($status == '3')
            $statuslabel = "<span class='badge badge-primary'>Processed</span>";
         else if($status == '5')
            $statuslabel = "<span class='badge badge-default'>In Progress</span>";
         else if($status == '0')
            $statuslabel = "<span class='badge badge-danger'>Pending</span>";
         else if($status == '100')
            $statuslabel = "<span class='badge badge-dark'>Draft</span>";
         else if($status == '50')
            $statuslabel = "<span class='badge badge-default'>Returned</span>";
         else if($status == '-10')
            $statuslabel = "<span class='badge badge-warning'>Withdrawn</span>";
		else if($status == '4')
            $statuslabel = "<span class='badge badge-primary'>Deffered</span>";
		else if($status == '6')
            $statuslabel = "<span class='badge badge-default'>Awaiting decision</span>";
         else $statuslabel = $status;
        return $statuslabel;
                    
            
    }
    public function asPaymentStatuslabel($status = null) {
        
         if($status == '1' )   $statuslabel = "<span class='badge badge-primary'>Due / Pending</span>";
         else if($status == '5')
            $statuslabel = "<span class='badge badge-success'>Paid/received</span>";
         else if($status == '-10')
            $statuslabel = "<span class='badge badge-warning'>Cancelled</span>";
         else $statuslabel = $status;
        return $statuslabel;
                    
            
    }
    public function asResponsestatus($status = null) {
        
        if($status == '1' ) 
                $format =   "<span class='badge badge-danger'>Pending</span>" ;
        else if($status == '0' ) $format =   "<span class='badge badge-success'>InActive</span>" ;
        elseif($status == '10' ) $format =   "<span class='badge badge-primary'>Submitted</span>" ;
        else $format = $status;
        return  $format;
                    
            
    }
    public function asResultlabel($result = null) {
        
        $format = \backend\modules\assessmentms\models\Assessment::$resultList[$result];
        return  $format;
                    
            
    }
    public function asWeekdaylabel($weekday = null) {
        
        $format = \backend\modules\timetrack\models\Schedule::WEEKDAYS[$weekday];
        return  $format;
                    
            
    }
    public function asDatelabel($datetime){ return date( 'M d, Y', strtotime($datetime));}
    public function asTimelabel($datetime){ return date( 'M d, Y, H:i', strtotime($datetime));}
    public function asEndTimelabel($datetime){ return date( 'H:i', strtotime($datetime));}
    
    public function asResultformatted($result = null) {
        
        $format = \backend\modules\assessmentms\models\Assessment::$resultListFormatted[$result];
        return  $format;
                    
            
    }
    
    public function asUserlabel($userid = null) {
        if(!$userid) return Null;
        $format = ucfirst(\common\models\User::findOne($userid)->username);
        return  $format;
                    
            
    }
    
    public function asCorelabel($status = null) {
        
         if($status == '1' )   $statuslabel = "<i class ='fa-fw fas fa-check text-success'></i>";
         else if($status == '5')
            $statuslabel = "<span class='badge badge-primary'>Completed</span>";
         else if($status == '0')
            $statuslabel = "<i class ='fa-fw fas fa-info text-info'></i>";
         else if($status == '10')
            $statuslabel = "<span class='badge badge-primary'>Draft</span>";
         else if($status == '-10')
            $statuslabel = "<span class='badge badge-warning'>Cancelled</span>";
         else $statuslabel = $status;
        return $statuslabel;
                    
            
    }
    public function asLocklabel($status = null) {
        
         if($status >= '1' )   $statuslabel = "<i class ='fa-fw fas fa-lock text-error bg-error' title='Locked'></i>";
         else if($status == '5')
            $statuslabel = "<span class='badge badge-primary'>Completed</span>";
         else if($status == '0' or $status == NULL)
            $statuslabel = "<i class ='fa-fw fas fa-clock text-warning' title='New/unlocked'></i>";
         else if($status == '10')
            $statuslabel = "<span class='badge badge-primary'>Draft</span>";
         else if($status == '-10')
            $statuslabel = "<span class='badge badge-warning'>Cancelled</span>";
         else $statuslabel = $status;
        return $statuslabel;
                    
            
    }


    public function asIssueStatuslabel($status = null) {
      $statusOptions = \backend\modules\issuetracker\models\IssueTracker::getStatusOptions();
      if (isset($statusOptions[$status])) {
          return "<span class='badge badge-" . $this->getBadgeClass($status) . "'>" . $statusOptions[$status] . "</span>";
      }
      return $status;
  }
  
  private function getBadgeClass($status)
  {
      switch ($status) {
          case 0: 
              return 'primary';
          case 1: 
              return 'success';
          case 12: 
              return 'success';
          case 2: 
              return 'secondary';
          case 3: 
              return 'warning';
          case 4: 
              return 'primary';
          case 5: 
              return 'success';
          case 6: 
              return 'dark';
          default:
              return 'default';
      }
  }
  

  public function asPrioritylabel($priority = null) {
    $priorityOptions = \backend\modules\issuetracker\models\IssueTracker::getPriorityOptions();
    if (isset($priorityOptions[$priority])) {
        return "<span class='badge badge-" . $this->getPriorityBadgeClass($priority) . "'>" . $priorityOptions[$priority] . "</span>";
    }
    return $priority;
}
  public function asIssuetypelabel($type = null) {
    $typeOptions = \backend\modules\issuetracker\models\IssueTracker::getIssueTypeOptions();
    if (isset($typeOptions[$type])) {
        return "<span class='badge badge-" . $this->getBadgeClass($type) . "'>" . $typeOptions[$type] . "</span>";
    }
    return $type;
}

private function getPriorityBadgeClass($priority) {
    switch ($priority) {
        case \backend\modules\issuetracker\models\IssueTracker::PRIORITY_HIGH:
            return 'danger';
        case \backend\modules\issuetracker\models\IssueTracker::PRIORITY_MEDIUM:
            return 'warning';
        case \backend\modules\issuetracker\models\IssueTracker::PRIORITY_LOW:
            return 'success';
        default:
            return 'default';
    }
}



public function asExpenseStatusLabel($status = null)
    {
        $statusOptions = \backend\modules\expense\models\Expense::getStatusOptions();
        if (isset($statusOptions[$status])) {
            return "<span class='badge badge-" . $this->getExpenseStatusBadgeClass($status) . "'>" . $statusOptions[$status] . "</span>";
        }
        return $status;
    }

    private function getExpenseStatusBadgeClass($status)
    {
        switch ($status) {
            case \backend\modules\expense\models\Expense::STATUS_DRAFT:
                return 'secondary'; // Badge class for draft status
            case \backend\modules\expense\models\Expense::STATUS_SUBMITTED:
                return 'primary';   // Badge class for submitted status
            case \backend\modules\expense\models\Expense::STATUS_PAID:
                return 'success';   // Badge class for paid status
            default:
                return 'default';    // Default class for unknown status
        }
    }

public function asLimittext($text) {
    return substr(strip_tags($text), 0, 200);
}

  
}
