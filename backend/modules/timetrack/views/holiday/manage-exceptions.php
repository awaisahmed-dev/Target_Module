<?php

use yii\helpers\Html;
use yii\helpers\Json;
use yii\web\JsExpression;

$this->title = 'Manage Holiday Exceptions: ' . $holiday->name;
$this->params['breadcrumbs'][] = ['label' => 'Holidays', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $holiday->name, 'url' => ['view', 'id' => $holiday->id]];
$this->params['breadcrumbs'][] = 'Manage Exceptions';

$this->registerJs("
    function toggleException(entityType, entityId, checkbox) {
        var action = checkbox.checked ? 'add' : 'remove';
        
        $.ajax({
            url: '" . \yii\helpers\Url::to(['toggle-exception']) . "',
            type: 'POST',
            dataType: 'json',
            data: {
                holiday_id: " . $holiday->id . ",
                entity_type: entityType,
                entity_id: entityId,
                action: action,
                '<?= Yii::$app->request->csrfParam ?>': '<?= Yii::$app->request->csrfToken ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('Success: ' + response.message);
                    
                    if (entityType === 'client' && checkbox.checked) {
                        $('.location-checkbox[data-client=\"' + entityId + '\"]').prop('checked', true);
                        $('.location-checkbox[data-client=\"' + entityId + '\"]').each(function() {
                            var locationId = $(this).data('location');
                            toggleException('location', locationId, this);
                        });
                    } else if (entityType === 'client' && !checkbox.checked) {
                        $('.location-checkbox[data-client=\"' + entityId + '\"]').prop('checked', false);
                        $('.location-checkbox[data-client=\"' + entityId + '\"]').each(function() {
                            var locationId = $(this).data('location');
                            this.checked = false;
                            toggleException('location', locationId, this);
                        });
                    }
                } else {
                    alert('Error: ' + response.message);
                    checkbox.checked = !checkbox.checked;
                }
            },
            error: function() {
                alert('An error occurred while processing your request.');
                checkbox.checked = !checkbox.checked;
            }
        });
    }
");
?>

<div class="holiday-manage-exceptions">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <p class="text-info">
        <i class="fas fa-info-circle"></i> 
        Check entities to exclude them from this holiday. Unchecked entities will observe the holiday.
    </p>

    <div class="row">
        <!-- States Section -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>States</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($states)): ?>
                        <?php foreach ($states as $state): ?>
                            <?php 
                            $isExcepted = isset($exceptions['state_' . $state->id]);
                            ?>
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="state_<?= $state->id ?>"
                                       <?= $isExcepted ? 'checked' : '' ?>
                                       onchange="toggleException('state', <?= $state->id ?>, this)">
                                <label class="form-check-label" for="state_<?= $state->id ?>">
                                    <?= Html::encode($state->state_name) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No states available.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Providers Section -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Providers</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($providers)): ?>
                        <?php foreach ($providers as $provider): ?>
                            <?php 
                            $isExcepted = isset($exceptions['provider_' . $provider->id]);
                            ?>
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="provider_<?= $provider->id ?>"
                                       <?= $isExcepted ? 'checked' : '' ?>
                                       onchange="toggleException('provider', <?= $provider->id ?>, this)">
                                <label class="form-check-label" for="provider_<?= $provider->id ?>">
                                    <?= Html::encode($provider->title) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No providers available.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Clients and Locations Section -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Client Groups & Locations</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($clients)): ?>
                        <?php foreach ($clients as $client): ?>
                            <?php 
                            $isClientExcepted = isset($exceptions['client_' . $client->id]);
                            ?>
                            <div class="client-group mb-4">
                                <div class="form-check client-header">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="client_<?= $client->id ?>"
                                           <?= $isClientExcepted ? 'checked' : '' ?>
                                           onchange="toggleException('client', <?= $client->id ?>, this)">
                                    <label class="form-check-label font-weight-bold" for="client_<?= $client->id ?>">
                                        <?= Html::encode($client->title) ?>
                                    </label>
                                </div>

                                <?php if (!empty($client->locations)): ?>
                                    <div class="locations ml-4 mt-2">
                                        <?php foreach ($client->locations as $location): ?>
                                            <?php 
                                            $isLocationExcepted = isset($exceptions['location_' . $location->id]);
                                            ?>
                                            <div class="form-check">
                                                <input class="form-check-input location-checkbox" 
                                                       type="checkbox" 
                                                       id="location_<?= $location->id ?>"
                                                       data-client="<?= $client->id ?>"
                                                       data-location="<?= $location->id ?>"
                                                       <?= $isLocationExcepted ? 'checked' : '' ?>
                                                       onchange="toggleException('location', <?= $location->id ?>, this)">
                                                <label class="form-check-label" for="location_<?= $location->id ?>">
                                                    <?= Html::encode($location->name) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="ml-4 text-muted">
                                        <small>No locations available for this client.</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No clients available.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <?= Html::a('Back to Holiday', ['view', 'id' => $holiday->id], ['class' => 'btn btn-default']) ?>
        <?= Html::a('Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>
</div>

<style>
.client-group {
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    padding: 15px;
}

.client-header {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 10px;
    margin-bottom: 10px;
}

.locations {
    background-color: #f9f9f9;
    padding: 10px;
    border-radius: 3px;
}

.form-check {
    margin-bottom: 8px;
}
</style>

