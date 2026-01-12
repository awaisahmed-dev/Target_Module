<?php

for ($yr = date('Y', strtotime("+1 year")); $yr >= 2022; $yr-- )
$yearOptions[ $yr]= $yr;
return [
    'adminEmail' => 'admin@example.com',
    'progressType' => ['1'=>'Job description', '2'=>'Evaluation', '3'=>'Training',
        '4'=>'Disciplinarians', '5'=>'Awards','6'=>'Holidays Request', '7'=>'Complaints or concerns'],
    'comapny_name' => 'Time Management',
    'currency' => 'USD',
    
    'statusOptions'=> [ '1' => 'Active', '0' => 'Disabled', 'other' => 'Other' ],
    'statusPrompt'=> ['prompt' => 'Select Status'],
    
    '_months_string'=>   ['january'=>'January', 'february'=>'Feburary', 'March'=>'March', 'april'=>'April',
                      'may'=>'May', 'june'=>'June', 'july'=>'July', 'august'=>'August',  
                      'september'=>'September', 'october'=>'October', 'november'=>'November',
                      'december'=>'December',  ],
    '_months'=>   [01=>'January', 02=>'Feburary', 03 =>'March', 04=>'April',
                      05=>'May', 06=>'June', 07=>'July', 8=>'August',  
                      "09"=>'September', 10=>'October', 11=>'November',
                      12=>'December',  ],
    '_years' => $yearOptions,
    'pagination_dd_options' => [5=>5, 10=>10, 20=>20, 50=>50, 100=>100, 200=>200 , 500=>500 , 1200=>1200 , 2000=>2000],
    
    'days_of_week'=>['Monday'=>'Monday', 'Tuesday'=>'Tuesday', 'Wednesday'=>'Wednesday',
        'Thursday'=>'Thursday', 'Friday'=>'Friday','Saturday'=>'Saturday' ,'Sunday'=>'Sunday' ],
        
    'shortcut_options' =>[
        ['title'=>'Schedules', 'url'=>'/time-track/schedule/index?calendar=1', 'index'=>'', 'icon'=>'clock'],
        ['title'=>'Time Entries', 'url'=>'/time-track/time-entry', 'index'=>'', 'icon'=>'list'],
        ['title'=>'Service Feedback', 'url'=>'/time-track/service-feedback/index', 'index'=>'', 'icon'=>'check-square'],
		['title'=>'Payments', 'url'=>'/time-track/due-payments/index', 'index'=>'', 'icon'=>'bank'],
		['title'=>'Contracts', 'url'=>'/time-track/contract/index', 'index'=>'', 'icon'=>'stream'],
		
    ],
    'shortcut_add_options' =>[
        ['title'=>'Process Time Entries', 'url'=>'/time-track/time-entry/create-multiple', 'index'=>''],
        ['title'=>'Multiple Service Feedback', 'url'=>'/time-track/service-feedback/create-multiple', 'index'=>''],
        ['title'=>'Expense', 'url'=>'/expense-log/expense/create', 'index'=>'' , 'icon'=>'money'],
		['title'=>'Time Off', 'url'=>'/time-track/time-off/create', 'index'=>'' , 'icon'=>'money'],
    ],
    'shortcut_add_options_admin' =>[
        ['title'=>'Schedules', 'url'=>'/time-track/contract/index?selectcontract=1', 'index'=>'', 'icon'=>'clock'],
        ['title'=>'Expense', 'url'=>'/expense-log/expense/create', 'index'=>'' , 'icon'=>'money'],
		['title'=>'Time Off', 'url'=>'/time-track/time-off/create', 'index'=>'' , 'icon'=>'money'],
        ['title'=>'Contract', 'url'=>'/time-track/contract/create', 'index'=>''],
		
    ],

    'time-entry-types'=>[ 1=>'Mandatory Training',2=>'IT help', 3=> 'JV220a',
     105=> 'Adjustments', 106=>'QIC Meeting', 107=>'Met with Supervisor', 108=>'Onboarding', 109=>'Monthly / Qrtly Chart Reviews',
     110=>'NP Supervision/Mo', 111=>'Student Supervision/Wk', 120=>'EMR Training', 121=>'Clinical time',
     ]
];
