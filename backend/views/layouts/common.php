<?php
/**
 * @author Eugine Terentev <eugine@terentev.net>
 * @author Victor Gonzalez <victor@vgr.cl>
 * @var yii\web\View $this
 * @var string $content
 */

use backend\assets\BackendAsset;
use backend\modules\system\models\SystemLog;
use backend\widgets\MainSidebarMenu;
use common\models\TimelineEvent;
use yii\bootstrap4\Alert;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\log\Logger;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\bootstrap4\Html;
use rmrevin\yii\fontawesome\FAR;
use rmrevin\yii\fontawesome\FAS;
use common\components\keyStorage\FormModel;
use common\components\keyStorage\FormWidget;
use backend\modules\timetrack\models\TimeOff;

$bundle = BackendAsset::register($this);
Yii::info(Yii::$app->components["i18n"]["translations"]['*']['class'], 'test');

$keyStorage = Yii::$app->keyStorage;

$logEntries = [
    [
        'label' => Yii::t('backend', 'You have {num} log items', ['num' => SystemLog::find()->count()]),
        'linkOptions' => ['class' => ['dropdown-item', 'dropdown-header']]
    ],
    '<div class="dropdown-divider"></div>',
];
foreach (SystemLog::find()->orderBy(['log_time' => SORT_DESC])->limit(5)->all() as $logEntry) {
    $logEntries[] = [
        'label' => FAS::icon('exclamation-triangle', ['class' => [$logEntry->level === Logger::LEVEL_ERROR ? 'text-red' : 'text-yellow']]). ' '. $logEntry->category,
        'url' => ['/system/log/view', 'id' => $logEntry->id]
    ];
    $logEntries[] = '<div class="dropdown-divider"></div>';
}

$logEntries[] = [
    'label' => Yii::t('backend', 'View all'),
    'url' => ['/system/log/index'],
    'linkOptions' => ['class' => ['dropdown-item', 'dropdown-footer']]
];
?>

<?php $this->beginContent('@backend/views/layouts/base.php'); ?>
<div class="wrapper custom-wrapper">
    <!-- navbar -->
    <?php NavBar::begin([
        'renderInnerContainer' => false,
        'options' => [
            'class' => [
                'main-header',
                'navbar',
                'navbar-expand',
                'navbar-dark',
                $keyStorage->get('adminlte.navbar-no-border') ? 'border-bottom-0' : null,
                $keyStorage->get('adminlte.navbar-small-text') ? 'text-sm' : null,
            ],
        ],
    ]); ?>

        <!-- left navbar links -->
        <?php echo Nav::widget([
            'options' => ['class' => ['navbar-nav']],
            'encodeLabels' => false,
            'items' => [
                [
                    // sidebar menu toggler
                    'label' => FAS::icon('bars'),
                    'url' => '#',
                    'options' => [
                        'data' => ['widget' => 'pushmenu'],
                        'role' => 'button',
                    ]
                ],
            ]
        ]); ?>

        <ul class="nav navbar-nav">
                                
            <li id="dropdown" class="dropdown notifications-menu hidden-sm hidden-xs">
                <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                    <i class="fa fa-plus fa-4 nav-icon"> <strong> New </strong></i>
                </a>
                <ul class="dropdown-menu">
                                
                                <li class="">
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu list-group">
                                        <?php $addOptions = Yii::$app->user->role =='trackAdmin'?
                                            Yii::$app->params['shortcut_add_options_admin']: Yii::$app->params['shortcut_add_options'];?>
                                        <?php foreach($addOptions as $addShortCut): ?>
                                            <li class="list-group-item">
                                                <a href="<?php echo Yii::$app->urlManager->createUrl([$addShortCut['url']]) ?>" class="dropdown-item">
                                                    <i class="fa fa-plus "></i>
                                                    <?php echo $addShortCut['title'] ?>
                                                </a>
                                                
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
								
                            </ul>
            </li>
            <li id="dropdown" class="dropdown notifications-menu hidden-sm hidden-xs">
                <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                    <i class="fa fa-plus fa-4 nav-icon"> <strong> Quick </strong></i>
                </a>
                <ul class="dropdown-menu">
                                
                                <li class="">
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu list-group">
                                        <?php foreach(Yii::$app->params['shortcut_options'] as $addShortCut): ?>
                                            <li class="list-group-item">
                                                <a href="<?php echo Yii::$app->urlManager->createUrl([$addShortCut['url']]) ?>" class="dropdown-item">
                                                    <i class="fa fa-<?php echo $addShortCut['icon'] ?> "></i>
                                                    <?php echo $addShortCut['title'] ?>
                                                </a>
                                                
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
								
                            </ul>
            </li>
            <li  class="  hidden-sm hidden-xs">
                <a href="/issuetracker/issue-tracker/create" class=" nav-link" target="_blank" >
                    <i class="fa fa-plus fa-4 nav-icon"> <strong> Support </strong></i>
                </a>
            </li> 
            <?php if(Yii::$app->session->get('user.idbeforeswitch')!==null):?>
                <li class=" col-md-3 col-xs-1 bg-red">
                    <a href="/user-management/user/back-to-admin?originalId=<?php echo Yii::$app->session->get('user.idbeforeswitch');?>">
                    <i class="fa fa-user"><strong class="hidden-sm hidden-xs"> Switch </strong></i>

                    </a>
                </li>
            <?php endif;?>   
        </ul>    
        <!-- /left navbar links -->

        <!-- right navbar links -->
        <?php echo Nav::widget([
            'options' => ['class' => ['navbar-nav', 'ml-auto']],
            'encodeLabels' => false,
            'items' => [
                [
                    // timeline events
                    'label' => FAR::icon('bell').' <span class="badge badge-success navbar-badge">'.TimelineEvent::find()->today()->count().'</span>',
                    'url'  => ['/timeline-event/index']
                ],
                [
                    // log events
                    'label' => FAS::icon('clipboard-list').' <span class="badge badge-warning navbar-badge">'.SystemLog::find()->count().'</span>',
                    'url' => '#',
                    'linkOptions' => ['class' => ['no-caret']],
                    'dropdownOptions' => [
                        'class' => ['dropdown-menu', 'dropdown-menu-lg', 'dropdown-menu-right'],
                    ],
                    'items' => $logEntries,
                    'visible' => Yii::$app->user->role != 'provider' and (Yii::$app->user->isSuperadmin || Yii::$app->user->role == 'trackAdmin' or Yii::$app->user->organization->id == 15)
                ],
                '<li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        
                        '.Html::tag('span', Yii::$app->user->identity->username, ['class' => ['d-none', 'd-md-inline']]).'
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <!-- User image -->
                        <li class="user-header bg-primary">
                            '.Html::img("/img/anonymous.png", ['class' => ['img-circle', 'elevation-2', 'bg-white'], 'alt' => 'User image']).'
                            <p>
                                '.Yii::$app->user->identity->username.'
                                <small>'.Yii::t('backend', 'Member since {0, date, short}', Yii::$app->user->identity->created_at).'</small>
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="float-left">
                                '.Html::a(Yii::t('backend', 'Profile'), ['/sign-in/profile'], ['class' => 'btn btn-default btn-flat']).'
                            </div>
                            <div class="float-left">
                                '.Html::a(Yii::t('backend', 'Account'), ['/sign-in/account'], ['class' => 'btn btn-default btn-flat']).'
                            </div>
                            <div class="float-right">
                                '.Html::a(Yii::t('backend', 'Logout'), ['/sign-in/logout'], ['class' => 'btn btn-default btn-flat', 'data-method' => 'post']).'
                            </div>
                        </li>
                    </ul>
                </li>
                ',
                [
                    // control sidebar button
                    'label' => FAS::icon('th-large'),
                    'url'  => '#',
                    'linkOptions' => [
                        'data' => ['widget' => 'control-sidebar', 'slide' => 'true'],
                        'role' => 'button'
                    ],
                    'visible' => Yii::$app->user->can('administrator'),
                ],
            ]
        ]);
        //'.Html::img(Yii::$app->user->identity->userProfile->getAvatar('/img/anonymous.png'), ['class' => ['img-circle', 'elevation-2', 'bg-white', 'user-image'], 'alt' => 'User image']).'
        //Yii::$app->user->identity->userProfile->getAvatar('/img/anonymous.png')
        ?>
        <!-- /right navbar links -->

    <?php NavBar::end(); ?>
    <!-- /navbar -->

    <!-- main sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4 <?php echo $keyStorage->get('adminlte.sidebar-no-expand') ? 'sidebar-no-expand' : null ?>">
        <!-- brand logo -->
        <a href="/" class="brand-link text-center <?php echo $keyStorage->get('adminlte.brand-text-small') ? 'text-sm' : null ?>">
            <!-- <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
                style="opacity: .8"> -->
            <span class="brand-text font-weight-bold"><?php echo Yii::$app->name ?></span>
        </a>
        <!-- /brand logo -->

        <!-- sidebar -->
        <div class="sidebar">
            <!-- sidebar user panel -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <?php echo Html::img(
//                        Yii::$app->user->identity->userProfile->getAvatar('/img/anonymous.png'),
                            "/img/anonymous.png",
                        ['class' => ['img-circle', 'elevation-2', 'bg-white'], 'alt' => 'User image']
                    ) ?>
                </div>
                <div class="info">
                    <a href="#" class="d-block"><?php echo Yii::$app->user->identity->username ?></a>
                </div>
            </div>
            <!-- /sidebar user panel -->

            <!-- sidebar menu -->
            <nav class="mt-2">
                <?php echo MainSidebarMenu::widget([
                    'options' => [
                        'class' => [
                            'nav',
                            'nav-pills',
                            'nav-sidebar',
                            'flex-column',
                            $keyStorage->get('adminlte.sidebar-small-text') ? 'text-sm' : null,
                            $keyStorage->get('adminlte.sidebar-flat') ? 'nav-flat' : null,
                            $keyStorage->get('adminlte.sidebar-legacy') ? 'nav-legacy' : null,
                            $keyStorage->get('adminlte.sidebar-compact') ? 'nav-compact' : null,
                            $keyStorage->get('adminlte.sidebar-child-indent') ? 'nav-child-indent' : null,
                        ],
                        'data' => [
                            'widget' => 'treeview',
                            'accordion' => 'false'
                        ],
                        'role' => 'menu',
                    ],
                    'items' => [
                        [
                            'label' => Yii::t('backend', 'Main Navigation'),
                            'options' => ['class' => 'nav-header'],
                        ],
                        
                        [
                            'label' => Yii::t('backend', 'Dashboard'),
                            'icon' => FAS::icon('tachometer-alt', ['class' => ['nav-icon']]),
                            'url' => ['/dashboard'],
                            // 'badge' => TimelineEvent::find()->today()->count(),
                            'badgeBgClass' => 'badge-success',
                        ],
                        [
                            'label' => Yii::t('backend', 'Timeline'),
                            'icon' => FAS::icon('stream', ['class' => ['nav-icon']]),
                            'url' => ['/timeline-event/index'],
                            'badge' => TimelineEvent::find()->today()->count(),
                            'badgeBgClass' => 'badge-success',
                        ],
                        
                        [
                            'label' => Yii::t('backend', 'Content'),
                            'options' => ['class' => 'nav-header'],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Static pages'),
                            'url' => ['/content/page/index'],
                            'icon' => FAS::icon('thumbtack', ['class' => ['nav-icon']]),
                            'active' => Yii::$app->controller->id === 'page',
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'General Options'),
                            'url' => '#',
                            'icon' => FAS::icon('gear', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => 'general-options' === Yii::$app->controller->module->id ||
                                ('category' === Yii::$app->controller->id || 'service' === Yii::$app->controller->id 
                                || 'location' === Yii::$app->controller->id  || 'client' === Yii::$app->controller->id || 'provider' === Yii::$app->controller->id
                                || 'credentials' === Yii::$app->controller->id || 'holiday' === Yii::$app->controller->id
                                ),
                            'visible' => Yii::$app->user->can('view-general_options'),

                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Categories'),
                                    'url' => ['/general-options/category/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'category',
                                    'visible' => Yii::$app->user->can('general_permission'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Service Types'),
                                    'url' => ['/general-options/service-type/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'service-type',
                                    'visible' => Yii::$app->user->can('general_permission'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Services'),
                                    'url' => ['/general-options/service/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'service',
                                    'visible' => Yii::$app->user->can('general_permission'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Clinic Group/Clients'),
                                    'url' => ['/time-track/client/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'client',
                                    'visible' => Yii::$app->user->can('manageClient'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Sites/Locations'),
                                    'url' => ['/general-options/location/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'location',
                                    'visible' => Yii::$app->user->can('manageLocation'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Providers'),
                                    'url' => ['/time-track/provider/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'provider',
                                    'visible' => Yii::$app->user->can('manageProvider'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Client Evaluation'),
                                    'url' => ['/time-track/client-evaluation/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'provider',
                                    'visible' => Yii::$app->user->can('manage-client-evaluation'),
                                ],
                                
                            ]
                        ],
                        [
                            'label' => Yii::t('backend', 'Time Tracks'),
                            'visible' => false,
                            'url' => '#',
                            'icon' => FAS::icon('clock', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => 'time-track' === Yii::$app->controller->module->id &&
                                ('contract' === Yii::$app->controller->id || 'schedule' === Yii::$app->controller->id || 'time-off' === Yii::$app->controller->id
                                || 'time-entry' === Yii::$app->controller->id || 'service-feedback' === Yii::$app->controller->id 
                                // || 'invoice' === Yii::$app->controller->id || 'due-payments' === Yii::$app->controller->id
                                ),
                            // 'active' =>true,    

                            'items' => [
                                
                                [
                                    'label' => Yii::t('backend', 'Contracts'),
                                    'url' => ['/time-track/contract/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'contract',
                                    'visible' => Yii::$app->user->can('viewContracts') || Yii::$app->user->can('manageContract'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Schedules'),
                                    'url' => ['/time-track/schedule/index?calendar=1'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'schedule',
                                    'visible' => Yii::$app->user->can('viewSchedule'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Time Entries'),
                                    'url' => ['/time-track/time-entry/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'time-entry',
                                    'visible' => Yii::$app->user->can('manageTimeEntry'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Progress / Feeback'),
                                    'url' => ['/time-track/service-feedback/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'service-feedback',
                                    'visible' => Yii::$app->user->can('view-feedback'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Time Offs'),
                                    'url' => ['/time-track/time-off/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'time-off',
                                    'badge' => TimeOff::find()->active()->notapproved()->count() > 0 ?  TimeOff::find()->active()->notapproved()->count():'',
                                    'badgeBgClass' => 'badge-warning',
                                    'visible' => Yii::$app->user->can('manage-timeoff'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Holidays'),
                                    'url' => ['/time-track/holiday/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'holiday',
                                    'visible' => Yii::$app->user->can('view-holidays'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Expenses'),
                                    'url' => ['/expense-log/expense/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'expense',
                                    // 'visible' => Yii::$app->user->can('viewInvoice'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Client Evaluation'),
                                    'url' => ['/time-track/client-evaluation/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'provider',
                                    'visible' => Yii::$app->user->can('manage-client-evaluation'),
                                ],
                                
                            ]
                        ], 
                        [
                            'label' => Yii::t('backend', 'Accounts & Finance'),
                            'url' => '#',
                            'icon' => FAS::icon('dollar-sign', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' =>
                                ('due-payments' === Yii::$app->controller->id || 'invoice' === Yii::$app->controller->id
                                || 'payment-invoice-review' === Yii::$app->controller->id),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Payments Review'),
                                    'url' => ['/time-track/payment-invoice-review/
'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'payment-invoice-review' && Yii::$app->controller->action->id === 'index',
                                    'visible' => Yii::$app->user->can('reviewDuePayments'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Due Payments'),
                                    'url' => ['/time-track/due-payments/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'due-payments',
                                    'visible' => Yii::$app->user->can('viewDuePayments'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Invoices Review'),
                                    'url' => ['/time-track/payment-invoice-review/invoice-review'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->action->id === 'invoice-review',
                                    'visible' => Yii::$app->user->can('reviewInvoice'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Invoices'),
                                    'url' => ['/time-track/invoice/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'invoice',
                                    'visible' => Yii::$app->user->can('viewInvoice'),
                                ],
                                
                               
                            ],
                            // 'visible' => Yii::$app->user->can('administrator'),
                            // 'visible' => Yii::$app->user->can('viewDuePayments') || Yii::$app->user->can('viewInvoice'),
                            'visible' => false,
                        ],
                        [
                            'label' => Yii::t('backend', 'Issue Tracker'),
                            'icon' => FAS::icon('tasks', ['class' => ['nav-icon']]),
                            'url' => ['/issuetracker/issue-tracker/index'],
                            'encode' => false, // Ensure HTML is not escaped
                            'visible' => !Yii::$app->user->isGuest,
                        ],

                    
[
    'label' => 'Target',
    'icon' => \rmrevin\yii\fontawesome\FAS::icon('bullseye', ['class' => ['nav-icon']]), // target module added
    'url' => ['/target/target/index'],
],                        
                

                        [
                            'label' => Yii::t('backend', 'Articles'),
                            'url' => '#',
                            'icon' => FAS::icon('newspaper', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => 'content' === Yii::$app->controller->module->id &&
                                ('article' === Yii::$app->controller->id || 'category' === Yii::$app->controller->id),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Articles'),
                                    'url' => ['/content/article/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'article'
                                ],
                                [
                                    'label' => Yii::t('backend', 'Categories'),
                                    'url' => ['/content/category/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'category',
                                    'visible' => Yii::$app->user->role === 'trackAdmin',
                                ],
                            ],
                            // 'visible' => Yii::$app->user->can('administrator'),
                            // 'visible' => Yii::$app->user->can('manage-articles'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Widgets'),
                            'url' => '#',
                            'icon' => FAS::icon('puzzle-piece', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => Yii::$app->controller->module->id === 'widget',
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Text Blocks'),
                                    'url' => ['/widget/text/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'text',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Menu'),
                                    'url' => ['/widget/menu/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'menu',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Carousel'),
                                    'url' => ['/widget/carousel/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => in_array(Yii::$app->controller->id, ['carousel', 'carousel-item']),
                                ],
                            ],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Translation'),
                            'options' => ['class' => 'nav-header'],
                            'visible' => Yii::$app->components["i18n"]["translations"]['*']['class'] === \yii\i18n\DbMessageSource::class,
                        ],
                        [
                            'label' => Yii::t('backend', 'Translation'),
                            'url' => ['/translation/default/index'],
                            'icon' => FAS::icon('language', ['class' => ['nav-icon']]),
                            'active' => (Yii::$app->controller->module->id == 'translation'),
                            'visible' => Yii::$app->components["i18n"]["translations"]['*']['class'] === \yii\i18n\DbMessageSource::class,
                        ],
                        [
                            'label' => Yii::t('backend', 'System'),
                            'options' => ['class' => 'nav-header'],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'RBAC Rules'),
                            'url' => '#',
                            'icon' => FAS::icon('user-shield', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => (Yii::$app->controller->module->id == 'rbac'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Assignments'),
                                    'url' => ['/rbac/rbac-auth-assignment/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Items'),
                                    'url' => ['/rbac/rbac-auth-item/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Child Items'),
                                    'url' => ['/rbac/rbac-auth-item-child/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Rules'),
                                    'url' => ['/rbac/rbac-auth-rule/index'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                ],
                            ],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Files'),
                            'url' => '#',
                            'icon' => FAS::icon('folder-open', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => (Yii::$app->controller->module->id == 'file'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Storage'),
                                    'url' => ['/file/storage/index'],
                                    'icon' => FAS::icon('database', ['class' => ['nav-icon']]),
                                    'active' => (Yii::$app->controller->id == 'storage'),
                                ],
                                [
                                    'label' => Yii::t('backend', 'Manager'),
                                    'url' => ['/file/manager/index'],
                                    'icon' => FAS::icon('archive', ['class' => ['nav-icon']]),
                                    'active' => (Yii::$app->controller->id == 'manager'),
                                ],
                            ],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Key-Value Storage'),
                            'url' => ['/system/key-storage/index'],
                            'icon' => FAS::icon('exchange-alt', ['class' => ['nav-icon']]),
                            'active' => (Yii::$app->controller->id == 'key-storage'),
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Cache'),
                            'url' => ['/system/cache/index'],
                            'icon' => FAS::icon('sync', ['class' => ['nav-icon']]),
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'System Information'),
                            'url' => ['/system/information/index'],
                            'icon' => FAS::icon('tachometer-alt', ['class' => ['nav-icon']]),
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'Logs'),
                            'url' => ['/system/log/index'],
                            'icon' => FAS::icon('clipboard-list', ['class' => ['nav-icon']]),
                            'badge' => SystemLog::find()->count(),
                            'badgeBgClass' => 'badge-danger',
                            'visible' => Yii::$app->user->isSuperadmin,
                        ],

                        [
                            'label' => Yii::t('backend', 'User Management'),
                            'options' => ['class' => 'nav-header'],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [
                            'label' => Yii::t('backend', 'User'),
                            'url' => ['/user-management/user'],
                            'icon' => FAS::icon('user', ['class' => ['nav-icon']]),
                            'active' => Yii::$app->controller->id === 'page',
                            'visible' => Yii::$app->user->can('viewUsers'),
                        ],
                        [
                            'label' => Yii::t('backend', 'RBAC'),
                            'url' => '#',
                            'icon' => FAS::icon('newspaper', ['class' => ['nav-icon']]),
                            'options' => ['class' => 'nav-item has-treeview'],
                            'active' => 'content' === Yii::$app->controller->module->id &&
                                ('article' === Yii::$app->controller->id || 'category' === Yii::$app->controller->id),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Role'),
                                    'url' => ['/user-management/role'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'article',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Permissions'),
                                    'url' => ['/user-management/permission'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'category',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Permission group'),
                                    'url' => ['/user-management/auth-item-group'],
                                    'icon' => FAR::icon('circle', ['class' => ['nav-icon']]),
                                    'active' => Yii::$app->controller->id === 'category',
                                ],
                            ],
                            'visible' => Yii::$app->user->can('administrator'),
                        ],

                        
                        
                    ],
                ]) ?>
            </nav>
            <!-- /sidebar menu -->
        </div>
        <!-- /sidebar -->
    </aside>
    <!-- /main sidebar -->

    <!-- content wrapper -->
    <div class="content-wrapper" style="min-height: 402px;">
        <!-- content header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark"><?php echo Html::encode($this->title) ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <?php echo Breadcrumbs::widget([
                            'tag' => 'ol',
                            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                            'options' => ['class' => ['breadcrumb', 'float-sm-right']]
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- /content header -->

        <!-- main content -->
         <!-- Main content -->
         <section class="content">
                <?php if ( Yii::$app->session->hasFlash('success') ): ?>
	<div class="alert alert-success text-center">
		<?= Yii::$app->session->getFlash('success') ?>
	</div>
    <?php endif;
        if ( Yii::$app->session->hasFlash('info') ): ?> 
        <div class="alert alert-info text-center">
		<?= Yii::$app->session->getFlash('info') ?>
	</div>
    <?php endif; 
        if ( Yii::$app->session->hasFlash('warning') ): ?> 
        <div class="alert alert-warning text-center">
		<?= Yii::$app->session->getFlash('warning') ?>
	</div>
    <?php endif; 
        if ( Yii::$app->session->hasFlash('danger') ): ?> 
        <div class="alert alert-danger text-center">
		<?= Yii::$app->session->getFlash('danger') ?>
	</div>
    <?php endif; ?>
                
            </section><!-- /.content -->
        <section class="content">
            <div class="container-fluid">
                <?php if (Yii::$app->session->hasFlash('alert')) : ?>
                    <?php echo Alert::widget([
                        'body' => ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'body'),
                        'options' => ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'options'),
                    ]) ?>
                <?php endif; ?>
                <?php echo $content ?>
            </div>
        </section>
        <!-- /main content -->

        <?php echo Html::a(FAS::icon('chevron-up'), '#', [
            'class' => ['btn', 'btn-primary', 'back-to-top'],
            'role' => 'button',
            'aria-label' => 'Scroll to top',
        ]) ?>
    </div>
    <!-- /content wrapper -->

    <!-- footer -->
    <footer class="main-footer <?php echo $keyStorage->get('adminlte.footer-small-text') ? 'text-sm' : null ?>">
        <strong>&copy; TechKorner <?php echo date('Y') ?></strong>
        <div class="float-right d-none d-sm-inline-block"><?php echo Yii::powered() ?></div>
    </footer>
    <!-- /footer -->

    <?php //if (Yii::$app->user->can('administrator')) : ?>
    <!-- control sidebar -->
    <div class="control-sidebar control-sidebar-dark overflow-auto">
        <div class="control-sidebar-content p-3">
            <?php echo FormWidget::widget([
                'model' => new FormModel([
                    'keys' => [
                        'frontend.options' => [
                            'type' => FormModel::TYPE_HEADER,
                            'content' => 'Frontend Options'
                        ],
                        'frontend.maintenance' => [
                            'label' => Yii::t('backend', 'Maintenance mode'),
                            'type' => FormModel::TYPE_DROPDOWN,
                            'items' => [
                                'disabled' => Yii::t('backend', 'Disabled'),
                                'enabled' => Yii::t('backend', 'Enabled'),
                            ],
                        ],
                        'backend.options' => [
                            'type' => FormModel::TYPE_HEADER,
                            'content' => 'Backend Options'
                        ],
                        'adminlte.body-small-text' => [
                            'label' => Yii::t('backend', 'Body small text'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.no-navbar-border' => [
                            'label' => Yii::t('backend', 'No navbar border'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.navbar-small-text' => [
                            'label' => Yii::t('backend', 'Navbar small text'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.navbar-fixed' => [
                            'label' => Yii::t('backend', 'Fixed navbar'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.footer-small-text' => [
                            'label' => Yii::t('backend', 'Footer small text'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.footer-fixed' => [
                            'label' => Yii::t('backend', 'Fixed footer'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-small-text' => [
                            'label' => Yii::t('backend', 'Sidebar small text'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-flat' => [
                            'label' => Yii::t('backend', 'Sidebar flat style'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-legacy' => [
                            'label' => Yii::t('backend', 'Sidebar legacy style'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-compact' => [
                            'label' => Yii::t('backend', 'Sidebar compact style'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-fixed' => [
                            'label' => Yii::t('backend', 'Fixed sidebar'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-collapsed' => [
                            'label' => Yii::t('backend', 'Collapsed sidebar'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-mini' => [
                            'label' => Yii::t('backend', 'Mini sidebar'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-child-indent' => [
                            'label' => Yii::t('backend', 'Indent sidebar child menu items'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.sidebar-no-expand' => [
                            'label' => Yii::t('backend', 'Disable sidebar hover/focus auto expand'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                        'adminlte.brand-small-text' => [
                            'label' => Yii::t('backend', 'Brand small text'),
                            'type' => FormModel::TYPE_CHECKBOX,
                        ],
                    ],
                ]),
                'submitText' => FAS::icon('save').' '.Yii::t('backend', 'Save'),
                'submitOptions' => ['class' => 'btn btn-primary'],
                'formOptions' => [
                    'action' => ['/system/settings/index'],
                    'method' => 'post'
                ],
            ]) ?>
        </div>
    </div>
    <!-- /control sidebar -->
    <?php //endif; ?>
     <link href="/css/custom.css" rel="stylesheet">
     
     
</div>
<?php $this->endContent(); ?>
