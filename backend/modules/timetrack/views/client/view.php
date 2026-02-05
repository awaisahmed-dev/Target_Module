<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap4\Tabs;
use app\models\State;
use backend\modules\general_options\models\RateCard;


/** 
 * @var yii\web\View $this 
 * @var backend\modules\timetrack\models\Client $model 
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Clinic Group/Clients', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <div class="text-left">
                        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                       
                        <?= Html::a('Add Location', ['/general-options/location/create'], ['class' => 'btn btn-success float-right']) ?>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <h3 class="profile-username text-center"><?= $model->title ?></h3>

                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Contracts</b> <a class="float-right"><?= count($contracts) ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Schedules</b> <a class="float-right"><?= count($schedules) ?></a>
                                        </li>
                                        <li class="list-group-item"> Status
                                        <a class="float-right">
        <?= Yii::$app->formatter->asStatuslabel($model->status) ?>
    </a>
                                        </li>
                                    </ul>

                                    <div class="card">
    <div class="card-header">
        <h5 class="card-title">Client Details</h5>
    </div>
    <div class="card-body">
        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-id-badge mr-1"></i> ID</strong></div>
            <div class="col-6 text-muted"><?= $model->id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-heading mr-1"></i> Title</strong></div>
            <div class="col-6 text-muted"><?= $model->title ?? 'N/A' ?></div>
        </div>


        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-info-circle mr-1"></i> Details</strong></div>
            <div class="col-6 text-muted"><?= $model->details ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Hour Charge</strong></div>
            <div class="col-6 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_hour_charge) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-dollar-sign mr-1"></i> Monthly Charge</strong></div>
            <div class="col-6 text-muted"><?= Yii::$app->formatter->asCurrency($model->monthly_charge) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-dollar-sign mr-1"></i> Fix Charge</strong></div>
            <div class="col-6 text-muted"><?= Yii::$app->formatter->asCurrency($model->fix_charge) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-dollar-sign mr-1"></i> Per PT</strong></div>
            <div class="col-6 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_pt) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-phone mr-1"></i> Phone</strong></div>
            <div class="col-6 text-muted"><?= $model->phone ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-fax mr-1"></i> Fax</strong></div>
            <div class="col-6 text-muted"><?= $model->fax ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-map-marker-alt mr-1"></i> City</strong></div>
            <div class="col-6 text-muted"><?= $model->city ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-mail-bulk mr-1"></i> Postal Code</strong></div>
            <div class="col-6 text-muted"><?= $model->postal_code ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-map-marker-alt mr-1"></i> County</strong></div>
            <div class="col-6 text-muted"><?= $model->county ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-globe mr-1"></i> Website</strong></div>
            <div class="col-6 text-muted">
                <?php if ($model->website): ?>
                    <a href="<?= $model->website ?>" target="_blank"><?= $model->website ?></a>
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-map-marked-alt mr-1"></i> Address</strong></div>
            <div class="col-6 text-muted"><?= $model->address ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-map-pin mr-1"></i> State</strong></div>
            <div class="col-6 text-muted">
                <?php 
                if ($model->state_id) {
                    $state = State::findOne($model->state_id);
                    echo $state ? $state->state_name : 'Not Found';
                } else {
                    echo 'No State Selected';
                }
                ?>
            </div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-5"><strong><i class="fas fa-tags mr-1"></i> Type</strong></div>
            <div class="col-6 text-muted"><?= $model->type ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-5"><strong><i class="fas fa-clipboard-check mr-1"></i> DMH Level</strong></div>
            <div class="col-6 text-muted"><?= $model->dmh_level ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-file-medical mr-1"></i> Clinic License</strong></div>
            <div class="col-6 text-muted"><?= $model->clinic_license ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-5"><strong><i class="fas fa-prescription-bottle-alt mr-1"></i> DEA Status</strong></div>
            <div class="col-6 text-muted"><?= $model->dea_status ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-8"><strong><i class="fas fa-tablets mr-1"></i> Schedule II-IV</strong></div>
            <div class="col-4 text-muted"><?= $model->schedule_II_IV ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-laptop-medical mr-1"></i> EMR</strong></div>
            <div class="col-6 text-muted"><?= $model->emr ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-user-md mr-1"></i> EMR Staff ID</strong></div>
            <div class="col-6 text-muted"><?= $model->emr_staff_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-camera mr-1"></i> Camera Ext</strong></div>
            <div class="col-6 text-muted"><?= $model->camera_ext ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-8"><strong><i class="fas fa-network-wired mr-1"></i> Polycom IP Address</strong></div>
            <div class="col-4 text-muted"><?= $model->polycom_ip_address ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-user-tag mr-1"></i> MA User ID</strong></div>
            <div class="col-6 text-muted"><?= $model->ma_user_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-user-tag mr-1"></i> Client User ID</strong></div>
            <div class="col-6 text-muted"><?= $model->client_user_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-check-circle mr-1"></i> Status</strong></div>
            <div class="col-6 text-muted"> <?= Yii::$app->formatter->asStatuslabel($model->status) ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-user-plus mr-1"></i> Created By</strong></div>
            <div class="col-6 text-muted"><?= $model->created_by ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-user-edit mr-1"></i> Updated By</strong></div>
            <div class="col-6 text-muted"><?= $model->updated_by ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-calendar-plus mr-1"></i> Created At</strong></div>
            <div class="col-6 text-muted"><?= Yii::$app->formatter->asDate($model->created_at) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-6"><strong><i class="fas fa-calendar-check mr-1"></i> Updated At</strong></div>
            <div class="col-6 text-muted"><?= Yii::$app->formatter->asDate($model->updated_at) ?? 'N/A' ?></div>

        </div>
    </div>
</div>
                                    <?= Html::a('View Locations', 
                                        ['/general-options/location/index', 'client_id' => $model->id], 
                                        ['class' => 'btn btn-primary btn-block']
                                    ) ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <!-- Tabs Navigation -->
                            <div class="card">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">
                                        <li class="nav-item"><a class="nav-link active" href="#schedules" data-toggle="tab">Schedules</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#contracts" data-toggle="tab">Contracts</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#locations" data-toggle="tab">Sites/Locations</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#rateCard" data-toggle="tab">Rate Card<small class="badge badge-primary float-right">New</small></a></li>
                                        <li class="nav-item"><a class="nav-link" href="#invoices" data-toggle="tab">Invoices</a></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <!-- Schedules Tab -->
                                        <div class="active tab-pane" id="schedules">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if($model->getSchedules()->where(['status' => 1])->exists()): ?><a class="btn btn-danger float-right" onclick="return confirm('Are you sure you want to clear all schedules of this client?');" href="/time-track/client/in-active-schedules?id=<?= $model->id ?>" > <i class="fa fa-trash"></i> Disable Schedules</a><?php endif;?>
                                                    <?php if (!empty($schedules)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Day of Week</th>
                                                                    <th>Start Time</th>
                                                                    <th>End Time</th>
                                                                    <th>Location</th>
                                                                    
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($schedules as $schedule): ?>
                                                                    <tr>
                                                                        <td><?= $schedule->id; ?></td>
                                                                        <td><?= $schedule->title; ?></td>
                                                                        <td><?= $schedule->getWeekday(); ?></td>
                                                                        <td><?= $schedule->start_time; ?></td>
                                                                        <td><?= $schedule->end_time; ?></td>
                                                                        <td><?= $schedule->location ? $schedule->location->name : 'N/A'; ?></td>
                                                                       
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No schedules found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Invoices Tab -->
                                        <div class="tab-pane" id="invoices">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4>Invoices</h4>
                                                    <?php if (!empty($invoices)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                
                                                                    <th>Date</th>
                                                                    <th>Total Amount</th>
                                                                    <th>Payment Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($invoices as $invoice): ?>
                                                                    <tr>
                                                                        <td><?= $invoice->id; ?></td>
                                                                        <td><?= $invoice->title; ?></td>
                                                                    
                                                                        <td><?= Yii::$app->formatter->asDate($invoice->date); ?></td>
                                                                        <td><?= Yii::$app->formatter->asCurrency($invoice->total_amount); ?></td>
                                                                        <td><?=  Yii::$app->formatter->asStatuslabel($invoice->payment_status)?></td>
                                                                        <td>
                                                                            <?= Html::a('View', ['/time-track/invoice/view', 'id' => $invoice->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No invoices found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Locations Tab -->
                                        <div class="tab-pane" id="locations">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4>Locations</h4>
                                                    <?php if($model->getLocations()->where(['status' => 1])->exists()): ?><a class="btn btn-danger float-right" onclick="return confirm('Are you sure you want to clear all schedules, contracts and locations of this client?');" href="/time-track/client/in-active-client-childs?child=locations&id=<?= $model->id ?>" > <i class="fa fa-trash"></i> Disable Locations</a><?php endif;?>
                                                    <?php if($model->getLocations()->where(['status' => 0])->exists()): ?><a class="btn btn-success float-right" onclick="return confirm('Are you sure you want to reset all schedules, contracts and locations of this client?');" href="/time-track/client/activate-client-childs?child=locations&id=<?= $model->id ?>" > <i class="fa fa-refresh"></i>Reset Locations</a><?php endif;?>
                                                    <?php if (!empty($locations)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Site/Location</th>
                                                                    <th>Address</th>
                                                                    <th>City</th>
                                                                    <th>Postal Code</th>
                                                                    <th>State</th>
                                                                    <th>County</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($locations as $location): ?>
                                                                    <tr>
                                                                        <td><?= $location->id; ?></td>
                                                                        <td><?= $location->name; ?></td>
                                                                        <td><?= $location->address; ?></td>
                                                                        <td><?= $location->city; ?></td>
                                                                        <td><?= $location->postal_code; ?></td>
                                                                        <td><?= $location->state; ?></td>
                                                                        <td><?= $location->county; ?></td>
                                                                        <td>
                                                                            <?= Html::a('View', ['/general-options/location/view', 'id' => $location->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No locations found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="rateCard">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <?php echo $this->render('@backend/modules/general_options/views/rate-card/index', ['dataProvider' => new yii\data\ActiveDataProvider([
                                                            'query' => RateCard::find()->where(['client_id' => $model->id]),
                                                            'sort'=>['defaultOrder'=>['id'=>SORT_DESC,],]
                                                        ])]); ?>
                                                    </div>
                                                </div>
                                            </div>

                                                                    <!-- Contracts Tab -->
                                        <div class="tab-pane" id="contracts">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if($model->getContracts()->where(['status' => 1])->exists()): ?><a class="btn btn-danger float-right" onclick="return confirm('Are you sure you want to clear all schedules and contracts of this client?');" href="/time-track/client/in-active-client-childs?child=contracts&id=<?= $model->id ?>" > <i class="fa fa-trash"></i> Disable Contracts</a><?php endif;?>
                                                    <?php if (!empty($contracts)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Start Date</th>
                                                                    <th>End Date</th>
                                                                    <th>Status</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($contracts as $contract): ?>
                                                                    <tr>
                                                                        <td><?= $contract->id; ?></td>
                                                                        <td><?= $contract->title; ?></td>
                                                                        <td><?= Yii::$app->formatter->asDate($contract->start_date); ?></td>
                                                                        <td><?= Yii::$app->formatter->asDate($contract->end_date); ?></td>
                                                                        <td> <?= Yii::$app->formatter->asStatuslabel($contract->status) ?></td>
                                                                        <td>
                                                                            <?= Html::a('View', ['/time-track/contract/view', 'id' => $contract->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No contracts found.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
        </div>
    </div>
</div>