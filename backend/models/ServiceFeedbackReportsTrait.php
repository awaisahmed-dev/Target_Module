<?php
namespace backend\models;

use Yii;
use backend\modules\timetrack\models\Contract;
use backend\modules\general_options\models\Location;
use backend\modules\timetrack\models\ServiceFeedback;
use backend\modules\timetrack\models\ClientEvaluation;

trait ServiceFeedbackReportsTrait{


    public function getMonthlyReport($year, $month, $groupBy = 'provider_id', $quarter = null){
        if( Yii::$app->request->get('selectedProvider')!="" and $groupBy == 'provider_id')
            return ServiceFeedback::find()
            ->select($groupBy.',MONTH(time_entry_date) selected_month, YEAR(time_entry_date) selected_year, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            ->where([ 'status' => 1])
             ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0') 
             ->andWhere('location_id IS NOT NULL and location_id != "" and duration IS NOT NULL and duration != 0') 
            ->andFilterWhere(['provider_id'=> Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider')])
            ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
            ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
            ->andFilterWhere(['quarter(time_entry_date)'=> $quarter])
            ->andFilterWhere(['year(time_entry_date)'=> $year])
            ->groupBy('MONTH(time_entry_date)')
            ->asArray()
            ->all();
        else if($groupBy == 'clinic_id')
            return $this->getClinicsMonthlyReport($groupBy, $month, $year, $quarter);    
        else{ Yii::$app->request->post('selectedProvider') ? $groupBy .= ", location_id": $groupBy;
        return ServiceFeedback::find()
        ->select($groupBy.', location_id, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
        ->where(['year(time_entry_date)' => $year,  'status' => 1])
         ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0') 
         ->andWhere('location_id IS NOT NULL and location_id != "" and duration IS NOT NULL and duration != 0') 
        // ->andFilterWhere(['month(time_entry_date)'=> $month])
        ->andFilterWhere(['in', 'month(time_entry_date)', $month])
        // ->andFilterWhere(['quarter(time_entry_date)'=> $quarter])
        ->andFilterWhere([ 'in', 'quarter(time_entry_date)', $quarter])
        ->andFilterWhere(['provider_id'=> Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider')])
        ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
        ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
        // ->groupBy('location_id')
        ->groupBy($groupBy)
        
        ->asArray()
        ->all();
        }
    }

    public function getMonthlyReportSUM($year, $month , $provider_id = null, $location_id = null, $quarter = null){ 
            // if(!$year || !$month) return [];
            $lastMonthSum = ServiceFeedback::find()
            ->select(' SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            ->where(['year(time_entry_date)' => $year,  'status' => 1])
            // ->andFilterWhere(['month(time_entry_date)'=> $month])
            ->andFilterWhere(['in', 'month(time_entry_date)', $month])
            // ->andFilterWhere(['quarter(time_entry_date)'=> $quarter])
        ->andFilterWhere([ 'in', 'quarter(time_entry_date)', Yii::$app->request->post('_quarter')])
            ->andFilterWhere(['provider_id'=> Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider')])
            ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
            ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
            ->asArray()
            ->all();

            if($month){$lm = $month[0]-1;
            $priorM= $lm >0 ?$lm: 01; $priorY= date('Y', strtotime("-$lm month") );}
            $priorMonthSum  = ServiceFeedback::find()
            ->select(' SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            ->where(['year(time_entry_date)' => $priorY, 'status' => 1])
            ->andFilterWhere(['month(time_entry_date)'=> $priorM])
        //    ->andFilterWhere(['month(time_entry_date)'=> $month])
            // ->andFilterWhere(['quarter(time_entry_date)' => $quarter])
            ->andFilterWhere(['provider_id'=> Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider')])
            ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
            ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
            ->asArray()
            ->all();

           $lastMonthSum[0]['hours']= $priorMonthSum[0]['hours'] <= 0 ? round($lastMonthSum[0]['hours']) : round($lastMonthSum[0]['hours'])." ". $this->setArrow($lastMonthSum[0], $priorMonthSum[0]);
           $lastMonthSum[0]['scheduled']= $priorMonthSum[0]['scheduled']<= 0 ? round($lastMonthSum[0]['scheduled']): $lastMonthSum[0]['scheduled']." ". $this->setArrow($lastMonthSum[0], $priorMonthSum[0], 'scheduled');
           
            return $lastMonthSum;
    }     
    
    public function getPastMonthsStats($year = null, $month = null, $provider_id = null, $location_id = null, $quarter = null){
         return ServiceFeedback::find()
            ->select(' MONTH(time_entry_date) stat_month, Year(time_entry_date) stat_year, COUNT(DISTINCT(provider_id)) active_provider, COUNT(DISTINCT(location_id)) active_location, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            // ->andFilterWhere(['year(time_entry_date)' => $year, 'month(time_entry_date)' => $month, 'service_feedback.status' => 1])
            ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0')
            // ->andFilterWhere(['month(time_entry_date)'=> $month])
            ->andFilterWhere(['in', 'month(time_entry_date)', $month])
            ->andFilterWhere(['quarter(time_entry_date)' => $quarter])
            ->andFilterWhere(['provider_id'=> $provider_id])
            ->andFilterWhere(['location_id'=> $location_id])
            ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
             ->groupBy('MONTH(time_entry_date)')
            ->asArray()
            ->all();
    }
    public function getPastMonthsProviderStats($year = null, $month = null, $location_id = null, $provider_id = null, $quarter = null){  //print ("Quarter: ".$quarter); die;
         return ServiceFeedback::find()
            ->select(' title, provider_id, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            ->where(['provider.status' => 1, 'service_feedback.status' => 1]) 
            ->andFilterWhere(['year(time_entry_date)' => $year])
            // ->andFilterWhere(['month(time_entry_date)'=> $month])
            ->andFilterWhere(['in', 'month(time_entry_date)', $month])
            ->andFilterWhere(['in', 'quarter(time_entry_date)', $quarter])
            ->andFilterWhere(['location_id'=> $location_id])
            ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
            ->andFilterWhere(['provider_id'=> $provider_id])
            ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0') 
            
            ->groupBy('provider_id')
            ->leftjoin('provider', 'provider.id = service_feedback.provider_id')
            ->asArray()
            ->all();
    }

    public function getPastMonthsLocationStats($year = null, $month = null, $provider_id = null, $location_id = null, $quarter = null){
         return ServiceFeedback::find()
            ->select(' name, location_id, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
            ->where(['location.status' => 1,]) 
            ->andFilterWhere(['year(time_entry_date)' => $year,'service_feedback.status' => 1])
            ->andFilterWhere(['in', 'month(time_entry_date)', $month])
            ->andFilterWhere(['quarter(time_entry_date)' => $quarter])
            ->andFilterWhere(['provider_id'=> $provider_id])
            ->andFilterWhere(['location_id'=> $location_id])
            ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
            ->andWhere('location_id IS NOT NULL and location_id != "" and duration IS NOT NULL and duration != 0') 
            ->groupBy('location_id')
            ->leftjoin('location', 'location.id = service_feedback.location_id')
            ->asArray()
            ->all();
    }

    public function processLastMonthData($groupBy = 'provider_id', $_month = null, $_year = null, $quarter = null){

        if($_month && $_year){
            $currentM= $_month; $currentY= $_year;
            $lastMonthlReport = $this->getMonthlyReport($currentY, $currentM, $groupBy);
            $lm = $_month[0]-1;
            $priorM= $lm >0 ?$lm: 01; $priorY= date('Y', strtotime("-$lm month") );
            $priorMonthReport = $this->getMonthlyReport($priorY, $priorM, $groupBy);
            $priorMonthReport[2]['hours']; 
        }else{  $_year =(Yii::$app->request->get('_year')? Yii::$app->request->get('_year'):date('Y'));
             $lastMonthlReport = $this->getMonthlyReport($_year, null, $groupBy, quarter: $quarter);
        //      $m= 0; $lm = $m-1;
        //     $currentM= date('n', strtotime("-$lm month") ); $currentY= date('Y', strtotime("-$lm month") );
        //     $lastMonthlReport = $this->getMonthlyReport($currentY, $currentM, $groupBy);
             
            
        //     $lm = $m-2;
        //    $priorM= date('n', strtotime("-$lm month") ); $priorY= date('Y', strtotime("-$lm month") );
        //     $priorMonthReport = $this->getMonthlyReport($priorY, $priorM, $groupBy);
        //    print $groupBy;  die(count($lastMonthlReport)."is count");
        }
        foreach($lastMonthlReport as $key => $value){
            //  print_r($lastMonthlReport[$key]); print "<br>" ;                        
             $lastMonthlReport[$key]['hours'] =$priorMonthReport[$key]['hours'] <= 0 ? round($value['hours']) : $value['hours'].$this->setArrow($value, $this->getProviderReport($priorMonthReport, $lastMonthlReport[$key]['provider_id']));
             $lastMonthlReport[$key]['scheduled'] =$priorMonthReport[$key]['scheduled'] <= 0 ? round($value['scheduled']) : $value['scheduled']." ". $this->setArrow($value, $this->getProviderReport($priorMonthReport, $lastMonthlReport[$key]['provider_id']), 'scheduled');
             $lastMonthlReport[$key]['current_hours'] = $value['hours'];
             if(Yii::$app->request->post('selectedLocation') ){
                $lastMonthlReport[$key]['productivity'] = $this->setProductivity($value);
             }else if(Yii::$app->request->post('selectedClient') ){
                $lastMonthlReport[$key]['productivity'] = $this->setProductivity($value);
            }else{ //print $_month?? $lastMonthlReport[$key]['selected_month']."here";die;
                $productivity = 0; $weightedHours = 0; $unProductivity = 0; $providerNoShowPercentage = 0; $providerMonthlyReport = [];
                if($groupBy == 'provider_id')   $providerMonthlyReport = $this->getProviderMonthlyReport($_year?? $lastMonthlReport[$key]['selected_year'], $_month?? $lastMonthlReport[$key]['selected_month'], $groupBy = 'provider_id, location_id', null, $value['provider_id']);
                if($groupBy == 'clinic_id')     $providerMonthlyReport = $this->getClinicsMonthlyReport('clinic_id',  $_month?? $lastMonthlReport[$key]['selected_month'], $_year?? $lastMonthlReport[$key]['selected_year'],'',$value['client_id']); 

                    $productivityData = $this->setProductivity($value);
                    $lastMonthlReport[$key]['productivity']['productivityPercentage'] = round($productivityData['productivityPercentage']);
                    $lastMonthlReport[$key]['productivity']['unProductivityPercentage'] = round($productivityData['unProductivityPercentage']);
                    $lastMonthlReport[$key]['productivity']['providerNoShowPercentage'] = round($productivityData['providerNoShowPercentage']);
                
                foreach($providerMonthlyReport as $pKey => $pMonthly){
                    // print_r($pMonthly);die;
                    $productivityData = $this->setProductivity($pMonthly);
                    if(count($productivityData) > 0){ //print "here2";die;
                    
                        $productivity += $productivityData['productivityPercentage']*$pMonthly['hours'] ;
                        $unProductivity +=$productivityData['unProductivityPercentage']*$pMonthly['hours'] ;
                        $providerNoShowPercentage +=$productivityData['providerNoShowPercentage']*$pMonthly['hours'] ;
                        $weightedHours += $pMonthly['hours']; 
                    }
                 // print_r($pMonthly); print "<br>"; die;
                    // print_r($lastMonthlReport[$key]); print "<br>";
                }
                if($weightedHours > 0){
                    $lastMonthlReport[$key]['productivity']['productivityPercentage'] = round($productivity/$weightedHours);
                    $lastMonthlReport[$key]['productivity']['unProductivityPercentage'] = round($unProductivity/$weightedHours);
                    $lastMonthlReport[$key]['productivity']['providerNoShowPercentage'] = round($providerNoShowPercentage/$weightedHours);
                }
                 
            }

            // print_r($lastMonthlReport[$key]); print "<br>"; //die;
        }
                        
         
        return $lastMonthlReport;

    }

    function setProductivity($lastMonthlReport){
        $lastMonthlReport['provider_id']*100;
        $clientEval = Location::find()->where(['id' => $lastMonthlReport['location_id']? $lastMonthlReport['location_id']:Yii::$app->request->post('selectedLocation')])->one()->client->clientEvaluation;
        
        if(Yii::$app->request->post('selectedClient') or $lastMonthlReport['client_id'])
             $clientEval = ClientEvaluation::find()->where(['client_id' =>$lastMonthlReport['client_id']?  $lastMonthlReport['client_id']: Yii::$app->request->post('selectedClient')])
            ->andFilterWhere(['id'=>Yii::$app->request->post('__evaluation')])->one();
        
        if(!$clientEval) return []; 
        $maxNewMonthly = round(($lastMonthlReport['hours']/$clientEval->hours_standard)*$clientEval->max_evals);
        $maxNewFollowup = round(($lastMonthlReport['hours']/$clientEval->hours_standard)*$clientEval->max_folllow_up);

        $unutilizedNew = $maxNewMonthly - $lastMonthlReport['new'];
        $unutilizedFollowup = $maxNewFollowup - $lastMonthlReport['follow_up'];
        $unutilizedTotal = $unutilizedNew - $unutilizedFollowup;

        $productivityPercentage = (($lastMonthlReport['new']* $clientEval->new_eval_time) + ($lastMonthlReport['follow_up']* $clientEval->follow_up_time))
        /(($maxNewMonthly* $clientEval->new_eval_time) + ($maxNewFollowup* $clientEval->follow_up_time))*100;
        
        $unProductivityPercentage = (($unutilizedNew* $clientEval->new_eval_time) + ($unutilizedFollowup* $clientEval->follow_up_time))
        /(($maxNewMonthly* $clientEval->new_eval_time) + ($maxNewFollowup* $clientEval->follow_up_time))*100;
        
        $providerNoShowPercentage = (($lastMonthlReport['no_show_new']* $clientEval->new_eval_time) + ($lastMonthlReport['no_show_follow_up']* $clientEval->follow_up_time))
        /(($maxNewMonthly* $clientEval->new_eval_time) + ($maxNewFollowup* $clientEval->follow_up_time))*100;

        return ['productivityPercentage'=>round($productivityPercentage, 0), 'unProductivityPercentage'=> round($unProductivityPercentage), 'providerNoShowPercentage' => round($providerNoShowPercentage)];
        
    }

    function setArrow($lastMonthlReport, $priorMonthReport, $field = 'hours'){
        $arrow = ""; $difference = 0;
            if($lastMonthlReport[$field] > 0)
            $difference = ( $priorMonthReport[$field] > 0 ? round($lastMonthlReport[$field]*100 / $priorMonthReport[$field]) : 0)-100;
            $priorMonthReport[$field]."--".$lastMonthlReport[$field];
            if($difference > 0){
                $arrow = "<i class='fa fa-arrow-up text-success'></i>+".abs($difference)."%";
            }else if($difference < 0){
                $arrow = "<i class='fa fa-arrow-down text-warning'></i>-".abs($difference)."%";
            } else{
                $arrow = "<i class='fa fa-arrow-right text-info'></i>".abs($difference)."%";
            }
        return $arrow." of ".round($priorMonthReport[$field]);
    }

    function getSelectedClinic($clinic_id = null){

        if($clinic_id){
            return Location::find()->select('id')->where(['client_id' => $clinic_id]);}
        return Yii::$app->request->post('selectedClient') ?
        Location::find()->select('id')->where(['client_id' => Yii::$app->request->post('selectedClient')])
        :null;
    }

    function getClinicsMonthlyReport($groupBy = 'client_id', $month = null, $year = null, $quarter = null, $clinic_id = null){
        if($groupBy == 'clinic_id') $groupBy = 'client_id';
        if(Yii::$app->request->get('selectedClient') or $clinic_id){
            return ServiceFeedback::find()
        ->select($groupBy.', MONTH(time_entry_date) selected_month, YEAR(time_entry_date) selected_year, title, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
        ->leftjoin('location', 'location.id = service_feedback.location_id')
        ->leftjoin('client', 'location.client_id = client.id')
        ->where(['year(time_entry_date)' => $year,  'service_feedback.status' => 1])
         ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0') 
         ->andWhere('location_id IS NOT NULL and location_id != "" and duration IS NOT NULL and duration != 0') 
        // ->andFilterWhere(['month(time_entry_date)'=> $month])
        ->andFilterWhere(['in', 'month(time_entry_date)', $month])
        ->andFilterWhere(['quarter(time_entry_date)'=> $quarter])
        ->andFilterWhere(['provider_id'=> Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider')])
        ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
        ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic($clinic_id) ])
        ->groupBy('MONTH(time_entry_date)')
        // ->groupBy($groupBy)
        ->asArray()
        ->all();
        }
        return ServiceFeedback::find()
        ->select($groupBy.', title, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
        ->leftjoin('location', 'location.id = service_feedback.location_id')
        ->leftjoin('client', 'location.client_id = client.id')
        ->where(['year(time_entry_date)' => $year,  'service_feedback.status' => 1])
         ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0') 
         ->andWhere('location_id IS NOT NULL and location_id != "" and duration IS NOT NULL and duration != 0') 
        // ->andFilterWhere(['month(time_entry_date)'=> $month])
        ->andFilterWhere(['in', 'month(time_entry_date)', $month])
        ->andFilterWhere(['quarter(time_entry_date)'=> $quarter])
        ->andFilterWhere(['provider_id'=> Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider')])
        ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
        ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic($clinic_id) ])
        ->groupBy($groupBy)
        ->asArray()
        ->all();

        
    }

    /** get provider report from provided data using provider id */
    public function getProviderReport($report, $provider_id ){

        foreach($report as $key => $value){
            if($value['provider_id'] == $provider_id){
                return $value;
            }
        }
    }

    public function getProviderMonthlyReport($year, $month, $groupBy = 'provider_id', $quarter = null, $provider_id= null){
        if(!$provider_id)
            $provider_id=Yii::$app->request->post('selectedProvider')?Yii::$app->request->post('selectedProvider'):Yii::$app->request->get('selectedProvider');

        return ServiceFeedback::find()
        ->select($groupBy.', location_id, SUM(duration) hours, SUM(scheduled_patients) scheduled, SUM(new_patients) new, SUM(follow_up) follow_up, SUM(no_show_new) no_show_new, SUM(no_show) no_show, SUM(canceled_patients) canceled')
        ->where(['year(time_entry_date)' => $year,  'status' => 1])
         ->andWhere('provider_id IS NOT NULL and provider_id != "" and duration IS NOT NULL and duration != 0') 
         ->andWhere('location_id IS NOT NULL and location_id != "" and duration IS NOT NULL and duration != 0') 
        // ->andFilterWhere(['month(time_entry_date)'=> $month])
        ->andFilterWhere(['in', 'month(time_entry_date)', $month])
        // ->andFilterWhere(['quarter(time_entry_date)'=> $quarter])
        ->andFilterWhere([ 'in', 'quarter(time_entry_date)', $quarter])
        ->andWhere(['provider_id'=> $provider_id])
        ->andFilterWhere(['location_id'=> Yii::$app->request->post('selectedLocation')])
        ->andFilterWhere(['in', 'location_id', $this->getSelectedClinic() ])
        // ->groupBy('location_id')
        ->groupBy($groupBy)
        // ->createCommand()->getRawSql();
        ->asArray()
        ->all();
    }


}