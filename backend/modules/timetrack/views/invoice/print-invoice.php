<?php

use api\modules\v1\models\definitions\Article;
use app\models\State;
use backend\modules\timetrack\models\Contract;
use yii\helpers\Html;
use yii\widgets\DetailView;
use backend\modules\expense\models\Expense;


/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Invoice $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Invoice', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<html>
    <head>
        <style type="text/css">
            @page {
          size: A4 ; /* landscape */
          margin: 1cm;          
        }
        @media print {
            -webkit-print-color-adjust: exact;
            
        }
          .my-page-break-element {
            page-break-before: always;
        }
        body{ margin: 0;  -webkit-print-color-adjust: exact;}
        table { font-size: 14px;page-break-inside:auto; width: 95%; }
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
            .school-titlle{text-align: center; padding: 5px 0 0 0}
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
    <script type="text/javascript"> 
    window.print(); 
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
                <div class= "">
                <table><tr><td width="250px;">
                    <img src="/img/organization/<?php echo  $model->organization->id;?>.png" width="250px;">
                    </td>
                    <td>
                    <h3 class="school-titlle"><?php echo  $model->organization->title;?></h3>
                    <h4 class="school-titlle">Confidential Service Invoice</h4>
                    </td>
                    <td>&nbsp;</td>
                    </tr></table>
                </div>
                
                
                <div class=" titles"><p>
                    <?php //echo $model->provider->title;?>
                    Clinic/Client: <?php echo $model->client->title;?><br />
                    Address: <?php echo $model->client->address. ", " . $model->client->city . ", " . State::find()->where(['id' => $model->client->state_id])->one()->state_abbreviation. ", " . $model->client->postal_code ;?><br />
                    <!-- Phone: <?php echo $model->client->phone;?> -->
                    
                    </p>

                    <p>Invoice Month: <?php echo date('F', strtotime($model->date. "- 1 month"));?></p>
                    <p>Invoice Year: <?php echo date('Y', strtotime($model->date. "- 1 month"));?></p>
                    <p>Invoice date: <?php echo Yii::$app->formatter->asDatelabel($model->date);?></p>
                    <p>Invoice #: <?php echo $model->id;?></p>
                    <strong>Pay To:</strong>    
                    <Address style="margin-top: 15px;"> <?php echo $model->organization->details; ?></Address>
                    <h3>Sites List (<?php echo ($model->client->getLocations()->where(['status' => 1])->count());?>)</h3>


                    <table class="voucher">
                        <tr>
                            <td>No.</td>
                            <td>Site Name</td>
                            <td style="text-align: center;">Billed Hours</td>
                            <td>Total</td>
                            
                        </tr>
                            
                    <?php 
                        $clientTotal = 0; $billedHoursTotal =0;
                        foreach($model->client->getLocations()->where(['status' => 1])->all() as $si=> $site):
                            $siteTotal = $model->getTimeEntries()->where('location_id = :location_id ', [':location_id' => $site->id])->sum('addon_sum+rate');
                            $clientTotal += $siteTotal;
                            $billedHours = $model->getTimeEntries()->where('location_id = :location_id ', [':location_id' => $site->id])->sum('duration');
                            $billedHoursTotal += $billedHours;
                        ?>                        
                        <tr>
                            <td><?php echo $si+1;?></td>
                            <td><?php echo $site->name;?></td>
                            <td style="text-align: center;"><?php echo Yii::$app->formatter->asDecimal($billedHours, 2);?></td>
                            <td><?php echo Yii::$app->formatter->asCurrency($siteTotal);?>  </td>
                        </tr>    
                            
                    <?php endforeach;?> 

                       <tr>
                            <td>&nbsp;</td>
                            <td>Grand Total</td>
                            <td style="text-align: center;"><?php echo Yii::$app->formatter->asDecimal($billedHoursTotal, 2);?></td>
                            <td><b><?php echo Yii::$app->formatter->asCurrency($clientTotal);?> </b> </td>
                            
                        </tr>     
                    </table>

                    <!-- If invoice template is simple -->
                    <?php if(str_contains($model->client->details, '[SIMPLE_INVOICE_TEMPLATE]')):?>
                    
                        <table class="voucher">
                            <tr>
                                
                                <td>Start Time</td>
                                <td>End Time</td>
                                <!-- <td>Scheduled Hours</td> -->
                                <td>Site</td>
                                <td>Provider</td>
                                <td style="text-align: center;">Billed Hours</td>
                                <!--<td>Reason</td> -->
                                <td>Total</td>
                            </tr>           
                        <?php $shours = 0; $dhours = 0; 
                            foreach($model->getTimeEntries()->andWhere('duration > 0' )->orderBy('start_time')->all()  as $entry):?>
                            <tr>
                                
                                <td><?php echo Yii::$app->formatter->asTimelabel($entry->start_time);?></td>
                                <td><?php echo Yii::$app->formatter->asEndTimelabel($entry->end_time);?></td>
                                <!-- <td><?php //$shours +=$entry->schedule->hours; echo $entry->schedule->hours;?></td> -->
                                <td><?php echo $entry->location->name;?></td>
                                <td><?php echo $entry->provider->title;?></td>
                                
                                <td><?php $dhours +=$entry->hours; echo $entry->hours;?><?php if($entry->in_person) echo " (In Person)";?></td>
                                <!--<td><?php //echo $entry->reasons[$entry->reason_for_change];?></td> -->
                                <td><?php echo Yii::$app->formatter->asCurrency($entry->rate);?></td>
                            </tr>
                        <?php endforeach;?>    
                        <tr>
                            <td>Total Amount </td>
                            <td> </td>
                            <td> </td>
                            <!-- <td><?php //echo $shours ?> </td> -->
                            <td>&nbsp; </td>
                            <td><?php echo $dhours ?> </td>
                            <!--<td>&nbsp; </td> -->
                            <td  class="no-bottom-border"><strong><?php echo Yii::$app->formatter->asCurrency($model->getTimeEntries()->sum('addon_sum+rate'));?></strong></td>
                        </tr>
                    </table>
                    <?php if($model->getTimeEntries()->andWhere('duration > 0' )->orderBy('start_time')->count() == 0) echo "No records to list for this site.";?>    
                     

                    <?php else:?> <!-- Site based template -->   

                        <?php foreach($model->client->locations as $site):?>
                        <div class="my-page-break-element">    
                        <p><h4>Site: <?php echo $site->name;?> </h4></p>
                        <u>Providers List (<?php echo $model->getTimeEntries()->where('location_id = :location_id ', [':location_id' => $site->id])->andWhere('duration > 0 and rate is not null' )->select('provider_id')->distinct()->count();?>):</u> 
                        <?php $providers = $model->getTimeEntries()->andWhere('duration > 0' )->select('provider_id')->distinct()->all(); ?>
                        
                        <?php $pkey = 1;foreach($providers as $pi=> $pr):?>
                            <?php 
                                $providerTimeEntries = $model->getTimeEntries()->where('location_id = :location_id and provider_id= :provider_id', [':location_id' => $site->id, ':provider_id' => $pr->provider_id])->andWhere('duration > 0 and rate is not null' )->orderBy('start_time');
                                if($providerTimeEntries->count() == 0) continue;?>    
                        <p><?php print($pkey++ . ". " )?><?php print($pr->provider->title); ?></p>
                        
                    
                        <table class="voucher">
                            <tr>
                                
                                <td style="width: 22%;">Start Time</td>
                                <td>End Time</td>
                                <!-- <td>Scheduled Hours</td> 
                                <!-- <td>Provider</td> -->
                                <td style="text-align: center;">Billed Hours</td>
                                <!--<td>Reason</td> -->
                                <?php if($providerTimeEntries->one()->contract->type == 1): // Per Pts contract ?>
                                    <td>Initial Pts.</td>
                                    <td>Follow-up Pts.</td>
                                <?php endif;?>
                                <td>Total</td>
                            </tr>           
                        <?php $shours = 0; $dhours = 0; 
                            foreach($providerTimeEntries->all()  as $entry):?>
                            <tr>
                                
                                <td><?php echo Yii::$app->formatter->asTimelabel($entry->start_time);?></td>
                                <td><?php echo Yii::$app->formatter->asEndTimelabel($entry->end_time);?></td>
                                <!-- <td><?php //$shours +=$entry->schedule->hours; echo $entry->schedule->hours;?></td> -->
                               <!-- <td><?php echo $entry->provider->title;?></td> -->
                                
                                <td style="text-align: center;"><?php $dhours +=$entry->hours; echo $entry->hours;?><?php if($entry->in_person) echo " (In Person)";?></td>
                                <!--<td><?php //echo $entry->reasons[$entry->reason_for_change];?></td> -->
                                <?php if($entry->contract->type == 1):?>
                                    <td><?php echo $entry->initial_count;?></td>
                                    <td><?php echo $entry->count;?></td>
                                <?php endif;?>    
                                <td><?php echo Yii::$app->formatter->asCurrency($entry->rate);?></td>
                            </tr>
                        <?php endforeach;?> 
                        <?php $sitetimeEntries = $model->getTimeEntries()->where('location_id = :location_id and provider_id= :provider_id', [':location_id' => $site->id, ':provider_id' => $pr->provider_id]);?>   
                        <tr>
                            <td>Total Amount </td>
                            <!--<td> </td>
                             <td><?php //echo $shours ?> </td> -->
                            <td>&nbsp; </td>
                            <td style="text-align: center;"><?php echo $dhours ?> </td>
                            <!--<td>&nbsp; </td> -->
                            <?php if($entry->contract->type == 1):?>
                                <td><?php echo $sitetimeEntries->sum('initial_count');?> </td>
                                <td><?php echo $sitetimeEntries->sum('count');?> </td>
                            <?php endif;?>
                            <td  class="no-bottom-border"><strong><?php echo Yii::$app->formatter->asCurrency($sitetimeEntries->sum('addon_sum+rate'));?></strong></td>
                        </tr>
                    </table>
                    
                    <?php endforeach;?> 
                    
                    <?php if($model->getTimeEntries()->where('location_id = :location_id ', [':location_id' => $site->id])->andWhere('duration > 0 and rate is not null' )->orderBy('start_time')->count() == 0): echo "No records to list for this site.";?>    
                    <?php else:?> <div><p><h5> Site Total: <?php echo Yii::$app->formatter->asCurrency($model->getTimeEntries()->where('location_id = :location_id ', [':location_id' => $site->id])->sum('addon_sum+rate'));?></h5></p></div>
                    <?php endif;?>    
                    <?php if($site->id == 21):?>
                    <div class="my-page-break-element">

                    <p>
                    <?php 
                    print $content = \common\models\Article::findOne(15)->body;
                    ?>
                    </p>
                    </div>
                    </div>
                    <?php endif;?>
                    <?php endforeach ?>

                <?php endif?>

                <!-- end site based invoice template -->

                <?php if(Contract::find()
                            ->where(['client_id' => $model->client_id, 'type_client_contract' => 4, 'status' => Contract::STATUS_ACTIVE])->exists()):?>
                    <h3>Monthly Contracts</h3>
                    <table class="voucher">
                        <tr>
                            <td>Title</td>
                            <td>Amount</td>
                        </tr>
                    <?php $monthlyContracts = Contract::find()
                            ->where(['client_id' => $model->client_id, 'type_client_contract' => 4, 'status' => Contract::STATUS_ACTIVE])->all();
                        foreach($monthlyContracts as $contract):    
                            ?>
                            <tr>
                            <td><?php echo $contract->title;?></td>
                            <td><?php echo Yii::$app->formatter->asCurrency($contract->client_charges);?></td>
                            </tr>
                        <?php endforeach?>
                    </table>    

                    <?php endif;?>

                <?php if($model->getExpenses()->where(['billable_to' => 'client', 'status'=>2, 'is_approved'=>1])->exists()): ?>    
                    <div class="my-page-break-element">
                     <h4> Expenses/Reimbursements - Clinic Billable	</h4>

                <table class="voucher">
                    <tr>
                        <td>Date</td>
                        <td>Client</td>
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
                </div>        
                <!-- Expenses/Reimbursements End	-->
                
                <?php endif?> 
                
                <div class="row float-right" style="text-align: right;padding: 25px;">
                    <h2> Grand Total: <b><?php echo Yii::$app->formatter->asCurrency($model->total_amount);?></b></h2> 
                </div>
                

                
                    <h4>Contractor Signature: <img src="/img/organization/signature_<?php echo  $model->organization->id;?>.png" width="150px;" style="border-bottom: 2px solid gray ;"></h4>
                    <span style="margin-left: 150px;"> Jagdeep S. Garewal, MD</span>
                
                <Address style="margin-top: 15px;"> 
                Maling Address:<br/>
                Jagdeep S. Garewal, MD<br/>
                P.O. Box 21314, Bakersfield, CA 93390
                </Address>
                </div>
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
