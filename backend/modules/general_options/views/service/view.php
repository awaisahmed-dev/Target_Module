<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap4\Tabs;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Service $model
 */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Services', 'url' => ['index']];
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
                            <!-- Service Details Card -->
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Service Details</h3>
                                </div>
                                <div class="card-body">
                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-id-badge mr-1"></i> ID</strong></div>
                                        <div class="col-8 text-muted"><?= $model->id ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-heading mr-1"></i> Name</strong></div>
                                        <div class="col-8 text-muted"><?= $model->name ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-info-circle mr-1"></i> Details</strong></div>
                                        <div class="col-8 text-muted"><?= $model->details ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-layer-group mr-1"></i> Category</strong></div>
                                        <div class="col-8 text-muted"><?= $model->category->name ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-tags mr-1"></i> Service Type</strong></div>
                                        <div class="col-8 text-muted"><?= $model->serviceType->name ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-info-circle mr-1"></i> Status</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asStatusLabel($model->status) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-user mr-1"></i> Created By</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asUserLabel($model->created_by) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-user mr-1"></i> Updated By</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asUserLabel($model->updated_by) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-calendar-alt mr-1"></i> Created At</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asDate($model->created_at) ?? 'N/A' ?></div>
                                    </div>

                                    <div class="row border-bottom pb-2 mb-2">
                                        <div class="col-4"><strong><i class="fas fa-calendar-alt mr-1"></i> Updated At</strong></div>
                                        <div class="col-8 text-muted"><?= Yii::$app->formatter->asDate($model->updated_at) ?? 'N/A' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9">
                            <!-- Tabs Navigation -->
                            <div class="card">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">
                                        <li class="nav-item"><a class="nav-link active" href="#contracts" data-toggle="tab">Contracts</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#serviceTypes" data-toggle="tab">Service Types</a></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <!-- Contracts Tab -->
                                        <div class="active tab-pane" id="contracts">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php if (!empty($contracts)): ?>
                                                        <table class="table table-striped table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>ID</th>
                                                                    <th>Title</th>
                                                                    <th>Provider</th>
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
                                                                        <td><?= $contract->provider->title; ?></td>
                                                                        <td><?= Yii::$app->formatter->asDate($contract->start_date); ?></td>
                                                                        <td><?= Yii::$app->formatter->asDate($contract->end_date); ?></td>
                                                                        <td><?= Yii::$app->formatter->asStatusLabel($contract->status); ?></td>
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

                                        <!-- Service Types Tab -->
                                        <div class="tab-pane" id="serviceTypes">
    <div class="card">
        <div class="card-body">
            <?php if (!empty($serviceTypes)): ?>
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $serviceTypes->id; ?></td>
                            <td><?= $serviceTypes->name; ?></td>
                            <td><?= $serviceTypes->details; ?></td>
                            <td><?= Yii::$app->formatter->asStatusLabel($serviceTypes->status); ?></td>
                            <td>
                                <?= Html::a('View', ['/general-options/service-type/view', 'id' => $serviceTypes->id], ['class' => 'btn btn-xs btn-primary']); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No service type found.</p>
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