<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Holiday $model
 * @var array $exceptions
 */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Holidays', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="holiday-view">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><?= Html::encode($this->title) ?></h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?php Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('Back to List', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-striped table-bordered'],
                'attributes' => [
                    'id',
                    'name',
                    [
                        'attribute' => 'date',
                        'format' => 'date',
                    ],
                    [
                        'attribute' => 'repeat_yearly',
                        'format' => 'boolean',
                    ],
                    [
                        'attribute' => 'status',
                        'value' => $model->getStatusText(),
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => 'datetime',
                    ],
                    [
                        'attribute' => 'updated_at',
                        'format' => 'datetime',
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <?php if (!empty($exceptions)): ?>
    <div class="card mt-3">
        <div class="card-header">
            <h6 class="card-title mb-0">
                <i class="fa fa-cogs"></i> Exceptions
                <small class="text-muted">(Entities excluded from this holiday)</small>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Entity Type</th>
                            <th>Entity Name</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exceptions as $exception): ?>
                        <tr>
                            <td><?= Html::encode(ucfirst($exception->entity_type)) ?></td>
                            <td><?= Html::encode($exception->getEntityName()) ?></td>
                            <td><?= Yii::$app->formatter->asDatetime($exception->created_at) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="card mt-3">
        <div class="card-body">
            <div class="alert alert-info mb-0">
                <i class="fa fa-info-circle"></i>
                <strong>No exceptions found.</strong> This holiday applies to all entities in the system.
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>