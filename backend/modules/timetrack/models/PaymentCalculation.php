<?php
namespace backend\modules\timetrack\models;

use backend\modules\expense\models\Expense;
use Yii;
use backend\modules\timetrack\models\Contract;
use backend\modules\timetrack\models\Schedule;
use backend\modules\timetrack\models\TimeEntry;

trait PaymentCalculation
{
    /** 
     * Loop through all contracts and generate due payments and invoice
     *  
     * */
    
    public $thisContract; 
    public $thisProvider; 
    public $thisClient; public $paymentRecord; public $invoiceRecord;
    public function processContracts(){

        $contractsData = Contract::find()->active()->all();

         foreach($contractsData as $contract){
        
            $this->thisContract = $contract;
            
            if(count($this->thisContract->newTimeEntries )>0){
                $this->thisContract = $contract;
                $this->processContract($contract);}
          }
        
    } 
    public function process($provider= null, $client = null){

        $this->processClients($client);
        $this->processProviders($provider);
        
       
    }    
    public function processProviders($provider){
        // Add condition and individual provider process call here.
        
        $providersData = Provider::find()->active()->all();

         foreach($providersData as $provider){
        
            $this->thisProvider = $provider; 
            
            if($this->thisProvider->getNewTimeEntries(0,5)->count() >0  or $this->thisProvider->getNewExpenses(0,2)->count() >0){
                $this->thisProvider = $provider;
                $this->processProvider($provider);}
          }
        
    } 
    public function processClients($client){
        // Add condition and individual provider process call here.

        $clientsData = Client::find()->active()->all();

         foreach($clientsData as $client){
        
            $this->thisClient = $client;
            
            if($this->thisClient->getNewTimeEntries(0,5)->count() >0 or $this->thisClient->getNewExpenses(0,2)->count() >0){
                $this->thisClient = $client;
                $this->processClient($client);}
          }
        
    } 

    public function processContract($contract)
    {      
        
        $this->generateInvoices($contract);
        $this->genareteDuePayments($contract);
        // $this->lockTimeEntries($contract);
    }

    public function processProvider($provider)
    {      
        $this->genareteDuePayments($provider);
        $this->lockTimeEntries();
        $this->lockExpenses();
    }
    public function processClient($client)
    {      
        $this->generateInvoices($client);
        $this->lockInvoiceTimeEntries(); 
        $this->lockInvoiceExpense();
    }

    public function doHourlyDifferenceCalculation()
    {
        return TimeEntry::find()->sum('(UNIX_TIMESTAMP(end_time)-UNIX_TIMESTAMP(start_time))/3600');
        
    }

    public function getContractAmount(){
        
    }

    /** This will generate due payment calculation for all Time Entries of any contract */
    public function genareteContractDuePayments() //Replaced as this generates contract payments, required is provider payments
    {
        $duePayments = new DuePayments();
        $duePayments->organization_id = $this->thisContract->organization_id;
        $duePayments->contract_id = $this->thisContract->id;
        
        $duePayments->title = 'Due Payment created for '.$this->thisContract->title. ", Time Entries: ". $this->thisContract->getNewTimeEntries()->count();
        
        $duePayments->date = date('Y-m-d');
        $duePayments->total_amount = $this->thisContract->getDuePaymentsAmount();
        $duePayments->payment_status = 1;
        $duePayments->status = 1;
        $duePayments->save();
        
        // return $this->thisContract->getDuePaymentsAmount();

    }

    /** This will generate due payment calculation for all Time Entries of any provider */
    public function genareteDuePayments()
    {
        $duePayments = new DuePayments();
        $duePayments->organization_id = $this->thisProvider->organization_id;
        
        $duePayments->provider_id = $this->thisProvider->id;
        $duePayments->title = 'Due Payment created for '.$this->thisProvider->title. ", Time Entries: ". $this->thisProvider->getNewTimeEntries(0,5)->count(). ", Expenses: ". $this->thisProvider->getNewExpenses()->count();
        
        $duePayments->date = date('Y-m-d');
        $duePayments->total_amount = $this->thisProvider->getDuePaymentsAmount()+ $this->thisProvider->getNewExpenses()->sum('total_amount');
        $duePayments->payment_status = 1;
        $duePayments->status = 1;
        $duePayments->save();
        $this->paymentRecord =  $duePayments;
    }
    
    /** This will generate invoice calculation for all Time Entries of any contract */
    public function generateContractInvoices()
    {

        $invoice = new Invoice();
        $invoice->organization_id = $this->thisContract->organization_id;
        $invoice->contract_id = $this->thisContract->id;
        $invoice->client_id = $this->thisContract->client_id;
        $invoice->title = 'Invoice created for '.$this->thisContract->title. ", Time Entries: ". $this->thisContract->getNewTimeEntries(0,5)->count();;
        $invoice->date = date('Y-m-d');
        $invoice->total_amount = $this->thisContract->getInvoiceAmount();
        $invoice->payment_status = 1;
        $invoice->status = 1;
        $invoice->save();
        // return $this->thisContract->getInvoiceAmount();
    }
    /** This will generate invoice calculation for all Time Entries of any client */
    public function generateInvoices()
    {

        $invoice = new Invoice();
        $invoice->organization_id = $this->thisClient->organization_id;
        
        $invoice->client_id = $this->thisClient->id;
        $invoice->title = 'Invoice created for '.$this->thisClient->title. ", Time Entries: ". $this->thisClient->getNewTimeEntries(0,5)->count(). ", Expenses: ". $this->thisClient->getNewExpenses()->count();
        $invoice->date = date('Y-m-d');
        $invoice->total_amount = $this->thisClient->getInvoiceAmount()+ $this->thisClient->getNewExpenses()->sum('total_amount');
        $invoice->payment_status = 1;
        $invoice->status = 1;
        $invoice->save();
        $this->invoiceRecord =  $invoice;
    }

    public function lockContractTimeEntries()
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );
        $monthYear = ( date('Y', strtotime('-1 month') ) );
        TimeEntry::updateAll(['is_locked' => 1], ['contract_id' => $this->thisContract->id ,'Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear]);
    }
    public function approveTimeEntries($providerId)
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        TimeEntry::updateAll(['status' => 5], [ 'and',
            ['status'=>1, 'provider_id' => $providerId], 
            [ '<=', 'DATE(start_time)', date("Y-m-t", strtotime(date('Y-m')." -1 month"))]
        ]);
    }
    public function lockTimeEntries()
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        TimeEntry::updateAll(['is_locked' => $this->paymentRecord->id], [ 'status'=>5, 'is_locked'=>0, 'Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear, 'provider_id' => $this->thisProvider->id]);
    }
    public function lockExpenses()
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        Expense::updateAll(['is_locked' => $this->paymentRecord->id], ['is_approved'=>1,  'status'=>2, 'is_locked'=>0, 'Month(date)' => $lastMonth, 'Year(date)' => $monthYear, 'expense_report_by_user' => $this->thisProvider->user_id]);
    }
    public function lockInvoiceTimeEntries()
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        TimeEntry::updateAll(['invoice_locked' => $this->invoiceRecord->id], [ 'status'=>5, 'invoice_locked' =>0, 'Month(start_time)' => $lastMonth, 'Year(start_time)' => $monthYear, 'client_id' => $this->thisClient->id]);
    }
    public function lockInvoiceExpense()
    {
        $lastMonth = ( date('m', strtotime('-1 month') ) );        $monthYear = ( date('Y', strtotime('-1 month') ) );
        $thisMonth = ( date('m', strtotime('this month') ) );        $thisYear = ( date('Y', strtotime('this month') ) );
        Expense::updateAll(['invoice_locked' => $this->invoiceRecord->id], [ 'is_approved'=>1,  'status'=>2, 'invoice_locked' =>0, 'Month(date)' => $lastMonth, 'Year(date)' => $monthYear, 'client_id' => $this->thisClient->id]);
    }
}
