<?php
$config = [
    'components' => [
        'assetManager' => [
            'class' => yii\web\AssetManager::class,
            'linkAssets' => env('LINK_ASSETS'),
            'appendTimestamp' => YII_ENV_DEV
        ],
        'formatter' => [
            'class' => '\common\components\CustomFormatter',
            // other settings for formatter
    //        'dateFormat' => 'yyyy-MM-dd',
        ], 
		'mailer' => [
			'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => env('SMTP_HOST') == 'mailcatcher', //true,
			'transport' => [
				'class' => 'Swift_SmtpTransport',
				'host' => 'smtp.gmail.com',
				'username' => 'noreply.pmpi.timetrack@gmail.com',	   
				'password' => 'lvbaqsrfcnvlpjoy',
				'port' => '465',
				'encryption' => 'ssl',
				],
		],   
		'mailer_timetrack_portal' => [
			'class' => 'yii\swiftmailer\Mailer',
			'transport' => [
				'class' => 'Swift_SmtpTransport',
				'host' => 'smtp.gmail.com',
				'username' => 'S',	   
				'password' => '',
				'port' => '465',
				'encryption' => 'ssl',
				],
		],   	
	],
    'as locale' => [
        'class' => common\behaviors\LocaleBehavior::class,
        'enablePreferredLanguage' => true
    ],
    'container' => [
        'definitions' => [
           \yii\widgets\LinkPager::class => \yii\bootstrap4\LinkPager::class,
        ],
    ],
];

if (YII_DEBUG and Yii::$app->user->isSuperamdin) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => yii\debug\Module::class,
        'allowedIPs' => ['1.2.3.4', '127.0.0.1', '::1']
    ];
}

if (YII_ENV_DEV and Yii::$app->user->isSuperamdin) {
    $config['modules']['gii'] = [
        'allowedIPs' => ['1.2.3.4', '127.0.0.1', '::1']
    ];
}


return $config;
