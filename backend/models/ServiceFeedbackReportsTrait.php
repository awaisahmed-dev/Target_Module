<?php
namespace backend\models;

use Yii;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\ServiceFeedback;

trait ServiceFeedbackReportsTrait{


    public function getMonthlyReport($year, $month, $groupBy = 'provider_id'){
        if( Yii::$app->request->get('selectedProvider')!="" and $groupBy == 'provider_id')
            return ServiceFeedback::find()
            ->select($groupBy.',MONTH(time_entry_date) selected_month,,YEAR(time_entry_date) selected_year, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            ->where([ 'status' => 1])
            ->andFilterWhere(['provider_id'=> Yii::$app->request->get('selectedProvider')])
            ->andFilterWhere(['location_id'=> Yii::$app->request->get('selectedLocation')])
            ->groupBy('MONTH(time_entry_date)')
            ->asArray()
            ->all();
        else
        return ServiceFeedback::find()
        ->select($groupBy.', SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
        ->where(['year(time_entry_date)' => $year, 'month(time_entry_date)' => $month, 'status' => 1])
        ->andFilterWhere(['provider_id'=> Yii::$app->request->get('selectedProvider')])
        ->andFilterWhere(['location_id'=> Yii::$app->request->get('selectedLocation')])
        ->groupBy($groupBy)
        ->asArray()
        ->all();
    }

    public function processLastMonthData($groupBy = 'provider_id', $_month = null, $_year = null){

       
        if($_month && $_year){
            $currentM= $_month; $currentY= $_year;
            $lastMonthlReport = $this->getMonthlyReport($currentY, $currentM, $groupBy);
            $lm = $_month-1;
            $priorM= date('n', strtotime("-$lm month") ); $priorY= date('Y', strtotime("-$lm month") );
            $priorMonthReport = $this->getMonthlyReport($priorY, $priorM, $groupBy);
        }else{
             $m= 0; $lm = $m-1;
            $currentM= date('n', strtotime("-$lm month") ); $currentY= date('Y', strtotime("-$lm month") );
            $lastMonthlReport = $this->getMonthlyReport($currentY, $currentM, $groupBy);
            
            $lm = $m-2;
            $priorM= date('n', strtotime("-$lm month") ); $priorY= date('Y', strtotime("-$lm month") );
            $priorMonthReport = $this->getMonthlyReport($priorY, $priorM, $groupBy);
        }
        foreach($lastMonthlReport as $key => $value){
                                      
            $lastMonthlReport[$key]['hours'] = $value['hours']." ". $this->setArrow($value, $priorMonthReport[$key]);
            $lastMonthlReport[$key]['scheduled'] = $value['scheduled']." ". $this->setArrow($value, $priorMonthReport[$key], 'scheduled');
        }
        return $lastMonthlReport;

    }

    function setArrow($lastMonthlReport, $priorMonthReport, $field = 'hours'){
        $arrow = ""; $difference = 0;
            if($lastMonthlReport[$field] > 0)
            $difference = 100- round($priorMonthReport[$field]*100 / $lastMonthlReport[$field]);

            if($difference > 0){
                $arrow = "<i class='fa fa-arrow-up text-success'></i>".abs($difference)."%";
            }else if($difference < 0){
                $arrow = "<i class='fa fa-arrow-down text-warning'></i>".abs($difference)."%";
            }
        return $arrow;
    }


}