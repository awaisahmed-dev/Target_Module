<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use backend\modules\expense\models\Expense;
use backend\modules\timetrack\models\Provider;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DuePayments $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Due Payments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<html>
    <head>
        <style type="text/css">
            @page {
          size: A4 landscape;
          margin: 1cm;          
        }
        @media print {
            -webkit-print-color-adjust: exact;
        }
        body{ margin: 0;  -webkit-print-color-adjust: exact;}
        table { font-size: 14px;page-break-inside:auto; width: 98%; }
        table .no-bottom-border tr:last-child td{border-bottom: none !important;}
         td .no-bottom-border {border-bottom: none !important;}
            tr    { page-break-inside:avoid; page-break-after:auto }
            thead { display:table-header-group }
            td {min-height: 15px;}
            td .sp1{width: 0.7in !important}
            td .sp3{width: 1.8in !important}
            tfoot { display:table-footer-group }
            div.voucher { background: url("/img/hira-logo-marker.png") center  no-repeat !important;
             -webkit-print-color-adjust: exact; opacity: 0.2; height: 1in; z-index: -6; position: fixed}
            table.voucher  {    border: 1px solid black; margin: 10px 10px 0 10px;  }
            table.voucher-mid  {  margin: 0 25px}
            table.voucher-left  {  margin-left: 15px} table.voucher-right  {  margin-right: 15px}
            table.voucher  tr{ }
            table.voucher  td{ min-height: 18px;  border-bottom:  1px solid black;}
            table.voucher_inner   {   border: 1px solid gray; text-align: right; 
                                  font-size: 16px; font-weight:bolder; }
            table.voucher_inner td:first-child  {text-align: left}
            .font8 {font-size: 10px;}            .font10 {font-size: 10px;} .font12 {font-size: 12px;}
            .school-titlle{text-align: center; padding: 15px 0 0 0}
            .textright{ text-align: right;}
            .titles{margin-left: 5%;}
            
            #container { position: relative;   /*width: 3in;*/   }

        div#background-logo {
           position: absolute;
          
           top: 25%;
           left: 8%;
           bottom: 10%;
           right: 10%;
           z-index: -5;
           overflow: hidden;
           font-size: 35px;
           opacity: 0.2;
        }
        tr.single #container, div#background-logo{
             width: 2.4in;
        }
        #background {
           position: absolute;
           top: 0;
           /*left: 0;*/
           bottom: 0;
           right: 0;
           z-index: -5;
           overflow: hidden;
           font-size: 35px;
           opacity: 0.1;
        }

        </style>
    </head>

    <body>
    <script type="text/javascript"> window.print(); 
		window.onafterprint = function(){ 
		  window.onfocus = function(){  
			window.close();
		  }
		};
		//setTimeout( 'window.close()', 29500) 
		</script>
<div class="due-payments-view">
    <div class="card">
        
                <div class="card-body">
                <h3 class="school-titlle">PSYCHIATRIC MEDICAL PRACTITIONERS, INC</h3>
                <h5 class="school-titlle">Confidential Service Payment Receipt</h5>
                    <div class=" titles"><p>
                        <?php //echo $model->provider->title;?>
                        Provider: <?php echo $model->provider->user->profile->surname;?>
                        <?php echo $model->provider->user->profile->firstname;?>
                        <?php echo $model->provider->user->profile->lastname;?><br />
                        DBA: <?php echo $model->provider->user->profile->work_at;?><br />
                        Phone: <?php echo $model->provider->user->profile->cell_number;?><br />
                        Address: <?php echo $model->provider->user->profile->address;?>
                        </p>

                        <p>Receipt Month: <?php echo date('F', strtotime($model->date. "- 1 month"));?></p>
                        <p>Receipt Year: <?php echo date('Y', strtotime($model->date. "- 1 month"));?></p>
                        <p>Receipt date: <?php echo Yii::$app->formatter->asDate($model->date);?></p>
                    </div>
                    <table class="voucher">
                        <tr>
                            
                            <td>Start Time</td>
                            <td>End Time</td>
                            <td style="text-align: center;">Scheduled Hours</td>
                            <td>Site/Location</td>
                            <td style="text-align: center;">Billed Hours</td>
                            <td>Initial</td>
                            <td>Follow-up</td>
                            <td>Reason</td>
                            <td>Add-ons</td>
                            <td>Total</td>
                        </tr>           
                    <?php foreach($model->getTimeEntries()->andWhere('duration > 0' )->orderBy('start_time')->all() as $entry):?>
                        <tr>
                            <?php $abilledTotal +=floatval($entry->hours) ?><?php $ascheduleTotal +=floatval($entry->schedule->hours) ?>
                            <?php $addonTotal += floatval($entry->addon_sum) ?><?php $apatientTotal += floatval($entry->count) ?><?php $ainitail += floatval($entry->initial_count) ?>
                            <td><?php echo Yii::$app->formatter->asTimelabel($entry->start_time);?></td>
                            <td><?php echo Yii::$app->formatter->asEndTimelabel($entry->end_time);?></td>
                            <td style="text-align: center;"><?php echo $entry->schedule->hours;?></td>
                            <td><?php echo $entry->location->name;?></td>
                            
                            <td style="text-align: center;"><?php echo $entry->hours;?><?php if($entry->in_person) echo " (In Person)";?></td>
                            <td><?php echo $entry->initial_count;?></td>
                            <td><?php echo $entry->count;?></td>
                            <td><?php echo $entry->reasons[$entry->reason_for_change];?></td>
                            <td><?php echo $entry->addon_sum? Yii::$app->formatter->asCurrency($entry->addon_sum): '--';?></td>
                            <td><?php echo Yii::$app->formatter->asCurrency($entry->total_fee);?></td>
                        </tr>
                    <?php endforeach;?>    
                    <tr>
                        <td>Total  </td>
                        <td> </td>
                        <td style="text-align: center;"><?php echo Yii::$app->formatter->asDecimal($ascheduleTotal);?> </td>
                        <td> </td>
                        <td style="text-align: center;"><?php echo Yii::$app->formatter->asDecimal($abilledTotal);?> </td>
                        <td><?php echo Yii::$app->formatter->asDecimal($ainitail);?> </td>
                        <td><?php echo Yii::$app->formatter->asDecimal($apatientTotal);?> </td>
                        <td> </td>
                        <td><?php echo Yii::$app->formatter->asCurrency($addonTotal);?> </td>
                        <td colspan="6" class="no-bottom-border float-right"><strong><?php echo Yii::$app->formatter->asCurrency($model->getTimeEntries()->andWhere('duration > 0' )->orderBy('start_time')->sum('total_fee')); Yii::$app->formatter->asCurrency($model->total_amount);?></strong></td>
                    </tr>
                </table>
                <!-- Expenses/Reimbursements Start	-->

                <?php if($model->getExpenses()->where(['billable_to' => 'internal', 'status'=>2, 'is_approved'=>1])->exists()):?>
                <h4> Expenses/Reimbursements - PMPI Billable	</h4>

                <table class="voucher">
                    <tr>
                        <td>Date</td>
                        
                        <td>Type</td>
                        
                        <td>Amount</td>
                    </tr>
                    <?php foreach($model->getExpenses() // submisted and approved internal expense
                        ->where(['billable_to' => 'internal', 'status'=>2, 'is_approved'=>1])->all() as $expense):?>
                        <tr>
                            <td><?php echo Yii::$app->formatter->asDate($expense->date);?></td>
                            
                            <td><?php echo Expense::TYPES[$expense->type];?></td>
                            
                            <td><?php echo Yii::$app->formatter->asCurrency($expense->total_amount);?></td>
                        </tr>
                    <?php endforeach;?>    
                </table>
                <?php endif; ?>

                <!-- Expenses/Reimbursements End	-->

                <?php if($model->getExpenses()->where(['billable_to' => 'client', 'status'=>2, 'is_approved'=>1])->exists()):?>
                <h4> Expenses/Reimbursements - Clinic Billable	</h4>

                <table class="voucher">
                    <tr>
                        <td>Date</td>
                        <td>Clinic</td>
                        <td>Type</td>
                        
                        <td>Amount</td>
                    </tr>
                    <?php foreach($model->getExpenses()->where(['billable_to' => 'client', 'status'=>2, 'is_approved'=>1])->all() as $expense):?>
                        <tr>
                            <td><?php echo Yii::$app->formatter->asDate($expense->date);?></td>
                            <td><?php echo $expense->client->title;?></td>
                            <td><?php echo Expense::TYPES[$expense->type];?></td>
                            
                            <td><?php echo Yii::$app->formatter->asCurrency($expense->total_amount);?></td>
                        </tr>
                    <?php endforeach;?>    
                </table>
                
                <?php endif;?> 

                <!-- Expenses/Reimbursements End	-->
                
                <!-- NP Supervision Start	-->
                <?php 
                if($model->getNPBreakDown()):?>
                <table class="voucher">
                        <tr>
                            <td>Provider</td>
                            <td>Hours</td>
                            <td>Amount</td>
                            
                            
                        </tr>
                <?php foreach($model->getNPBreakDown() as $provider):
                    $providerObj = Provider::find()->where(['id'=>$provider['provider_id']])->one()
                    ?>
                        <tr>
                            <td><?php echo $providerObj->title;?></td>
                            <td><?php echo $provider['sum_hours']?></td>
                            <td>$<?php echo $model->provider->np_supervision_fee?></td>
                            
                            
                        </tr>
                
                <?php endforeach?>
                </table>        
               <!-- Dispaly NP Supervision Stats and total here	-->     
                <?php endif?>    
                <!-- NP Supervision END	-->

                <div class="row float-right" style="text-align: right;padding: 25px;">
                    <h2> Grand Total: <?php echo Yii::$app->formatter->asCurrency($model->total_amount);?></h2>        
                </div>     
                 
            <?php  DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'organization_id',
                    'provider_id',
                    'title',
                    'details:ntext',
                    'date',
                    'total_amount',
                    'payment_status',
                    'status',
                    'created_by',
                    'updated_by',
                    'created_at',
                    'updated_at',
                    'contract_id',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>

</body>
</html>
