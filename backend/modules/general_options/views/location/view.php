<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\State;
use app\models\TimeEntry;

/** 
 * @var yii\web\View $this 
 * @var backend\modules\general_options\models\Location $model 
 */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Locations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;


?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <div class="text-left">
                        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this item?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <h3 class="profile-username text-center"><?= $model->name ?></h3>

                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Time Entries</b> <a class="float-right"><?= count($timeEntries) ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Client</b> <a class="float-right"><?= $model->client ? $model->client->title : 'N/A' ?></a>
                                        </li>
                                        <li class="list-group-item"> 
                                            Status
                                            <a class="float-right">
                                                <?= Yii::$app->formatter->asStatusLabel($model->status) ?>
                                            </a>
                                        </li>
                                    </ul>

                                    <div class="card">
    <div class="card-header">
        <h5 class="card-title">Location Details</h5>
    </div>
    <div class="card-body">
        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-id-badge mr-1"></i> ID</strong></div>
            <div class="col-8 text-muted"><?= $model->id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-building mr-1"></i> Organization ID</strong></div>
            <div class="col-8 text-muted"><?= $model->organization_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-heading mr-1"></i> Site/Location</strong></div>
            <div class="col-8 text-muted"><?= $model->name ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-info-circle mr-1"></i> Details</strong></div>
            <div class="col-8 text-muted"><?= $model->details ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Hour Charge</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_hour_charge) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Month Charge</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->monthly_charge) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Day Charge</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->fix_charge) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-dollar-sign mr-1"></i> Per Patient Charge</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asCurrency($model->per_pt) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-users mr-1"></i> In-Person</strong></div>
            <div class="col-8 text-muted"><?= $model->in_person ? 'Yes' : 'No' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-phone mr-1"></i> Phone</strong></div>
            <div class="col-8 text-muted"><?= $model->phone ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-fax mr-1"></i> Fax</strong></div>
            <div class="col-8 text-muted"><?= $model->fax ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-globe mr-1"></i> Website</strong></div>
            <div class="col-8 text-muted">
                <?php if ($model->website): ?>
                    <a href="<?= $model->website ?>" target="_blank"><?= $model->website ?></a>
                <?php else: ?>
                    N/A
                <?php endif; ?>
            </div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-map-marked-alt mr-1"></i> Address</strong></div>
            <div class="col-8 text-muted"><?= $model->address ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-map-marker-alt mr-1"></i> City</strong></div>
            <div class="col-8 text-muted"><?= $model->city ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-mail-bulk mr-1"></i> Postal Code</strong></div>
            <div class="col-8 text-muted"><?= $model->postal_code ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-map-marker-alt mr-1"></i> State</strong></div>
            <div class="col-8 text-muted">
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
            <div class="col-4"><strong><i class="fas fa-map-marker-alt mr-1"></i> County</strong></div>
            <div class="col-8 text-muted"><?= $model->county ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-tags mr-1"></i> Type</strong></div>
            <div class="col-8 text-muted"><?= $model->type ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-hospital mr-1"></i> DMH Level</strong></div>
            <div class="col-8 text-muted"><?= $model->dmh_level ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-certificate mr-1"></i> Clinic License</strong></div>
            <div class="col-8 text-muted"><?= $model->clinic_license ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-prescription-bottle mr-1"></i> DEA Status</strong></div>
            <div class="col-8 text-muted"><?= $model->dea_status ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-list-ol mr-1"></i> Schedule II IV</strong></div>
            <div class="col-8 text-muted"><?= $model->schedule_II_IV ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-notes-medical mr-1"></i> EMR</strong></div>
            <div class="col-8 text-muted"><?= $model->emr ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-user-md mr-1"></i> EMR Staff ID</strong></div>
            <div class="col-8 text-muted"><?= $model->emr_staff_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-camera mr-1"></i> Camera Ext</strong></div>
            <div class="col-8 text-muted"><?= $model->camera_ext ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-network-wired mr-1"></i> Polycom IP Address</strong></div>
            <div class="col-8 text-muted"><?= $model->polycom_ip_address ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-user-tag mr-1"></i> MA User ID</strong></div>
            <div class="col-8 text-muted"><?= $model->ma_user_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-users-cog mr-1"></i> Client User ID</strong></div>
            <div class="col-8 text-muted"><?= $model->client_user_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-user-tie mr-1"></i> User ID</strong></div>
            <div class="col-8 text-muted"><?= $model->user_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-clinic-medical mr-1"></i> Clinic Group/Clients</strong></div>
            <div class="col-8 text-muted"><?= $model->client_id ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-check-circle mr-1"></i> Status</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asStatusLabel($model->status) ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-user-plus mr-1"></i> Created By</strong></div>
            <div class="col-8 text-muted"><?= $model->created_by ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-user-edit mr-1"></i> Updated By</strong></div>
            <div class="col-8 text-muted"><?= $model->updated_by ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-calendar-plus mr-1"></i> Created At</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asDate($model->created_at) ?? 'N/A' ?></div>
        </div>

        <div class="row border-bottom pb-2 mb-2">
            <div class="col-4"><strong><i class="fas fa-calendar-check mr-1"></i> Updated At</strong></div>
            <div class="col-8 text-muted"><?= Yii::$app->formatter->asDate($model->updated_at) ?? 'N/A' ?></div>
        </div>
    </div>
</div>
            </div>
            </div>
        </div>
                          

                        <div class="col-md-9">
                            <!-- Tabs Navigation -->
                            <div class="card">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">
                                        <li class="nav-item"><a class="nav-link active" href="#time-entries" data-toggle="tab">Time Entries</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#client-details" data-toggle="tab">Client Details</a></li>
        
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <!-- Time Entries Tab -->
                                        <div class="active tab-pane" id="time-entries">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if (!empty($timeEntries)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Provider</th>
                                                                    <th>Start Time</th>
                                                                    <th>End Time</th>
                                                                    <th>Client Charge</th>
                                                                    <th>Provider Fee</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($timeEntries as $entry): ?>
                                                                    <tr>
                                                                        <td><?= $entry->id; ?></td>
                                                                        <td><?= $entry->title; ?></td>
                                                                        <td><?= $entry->provider ? $entry->provider->title : 'N/A'; ?></td>
                                                                        <td><?= $entry->start_time; ?></td>
                                                                        <td><?= $entry->end_time; ?></td>
                                                                        <td><?= Yii::$app->formatter->asCurrency($entry->client_charge); ?></td>
                                                                        <td><?= Yii::$app->formatter->asCurrency($entry->provider_fee); ?></td>
                                                                        <td>
                                                                            <?= Html::a('View', ['time-track/time-entry/view','id' => $entry->id], ['class' => 'btn btn-xs btn-primary']); ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    <?php else: ?>
                                                        <p>No time entries found.</p>
                                                    <?php endif; ?>
                                                    
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="tab-pane" id="client-details">
    <div class="card">
        <div class="card-body">
            <?php if (!empty($model->client)): ?>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Per Hour Charge</th>
                            <th>Monthly Charge</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $model->client->id; ?></td>
                            <td><?= $model->client->title; ?></td>
                            <td><?= $model->client->phone ?? 'N/A'; ?></td>
                            <td><?= Yii::$app->formatter->asCurrency($model->client->per_hour_charge); ?></td>
                            <td><?= Yii::$app->formatter->asCurrency($model->client->monthly_charge); ?></td>
                            <td><?= $model->client->city ?? 'N/A'; ?></td>
                            <td><?= Yii::$app->formatter->asStatusLabel($model->status) ?></td>
                            <td>
                                <?= Html::a('View', ['/time-track/client/view', 'id' => $model->client->id], ['class' => 'btn btn-xs btn-primary']); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No client entries found.</p>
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