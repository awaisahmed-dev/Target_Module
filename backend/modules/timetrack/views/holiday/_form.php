<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\date\DatePicker;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Holiday $model
 * @var yii\bootstrap4\ActiveForm $form
 * @var array $states
 * @var array $providers
 * @var array $clients
 * @var array $existingExceptions
 */
?>

<div class="holiday-form">
    <?php $form = ActiveForm::begin(); ?>
    <div class="card">
        <div class="card-body">
            <?php echo $form->errorSummary($model); ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'date')->widget(DatePicker::class, [
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            'autoclose' => true,
                        ],
                        'options' => ['class' => 'form-control']
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'repeat_yearly')->checkbox() ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(
                        \backend\modules\timetrack\models\Holiday::getStatusOptions(),
                        ['prompt' => 'Select Status']
                    ) ?>
                </div>
            </div>

            <div class="form-group">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="enable-exceptions" 
                           <?= (!empty($existingExceptions) || $model->isNewRecord) ? '' : '' ?>
                           onchange="toggleExceptionManagement()">
                    <label class="custom-control-label" for="enable-exceptions">
                        <strong>Manage Exceptions</strong>
                        <small class="text-muted">(Select entities to exclude from this holiday)</small>
                    </label>
                </div>
            </div>

            <div class="card mt-3" id="exception-management-section" style="display: none;">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fa fa-cogs"></i> Exception Management
                        <small class="text-muted">(Select entities to EXCLUDE from this holiday)</small>
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>How it works:</strong> By default, ALL entities observe this holiday. Check any entities below to EXCLUDE them from observing this holiday.
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6>States</h6>
                            <?php if (!empty($states)): ?>
                                <?php foreach ($states as $state): ?>
                                    <?php $isChecked = isset($existingExceptions['state_' . $state->id]); ?>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" 
                                               name="state_exceptions[]" 
                                               value="<?= $state->id ?>" 
                                               id="state_exception_<?= $state->id ?>"
                                               <?= $isChecked ? 'checked' : '' ?>>
                                        <label class="custom-control-label" for="state_exception_<?= $state->id ?>">
                                            Exclude <?= Html::encode($state->state_name) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">No states available.</p>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <h6>
                                <a data-toggle="collapse" href="#providers-collapse" role="button" aria-expanded="false" aria-controls="providers-collapse" class="text-decoration-none">
                                    <i class="fa fa-chevron-down"></i> Providers
                                </a>
                            </h6>
                            <div class="collapse" id="providers-collapse">
                                <?php if (!empty($providers)): ?>
                                    <?php foreach ($providers as $provider): ?>
                                        <?php $isChecked = isset($existingExceptions['provider_' . $provider->id]); ?>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" 
                                                   name="provider_exceptions[]" 
                                                   value="<?= $provider->id ?>" 
                                                   id="provider_exception_<?= $provider->id ?>"
                                                   <?= $isChecked ? 'checked' : '' ?>>
                                            <label class="custom-control-label" for="provider_exception_<?= $provider->id ?>">
                                                Exclude <?= Html::encode($provider->title) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No providers available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h6>
                                <a data-toggle="collapse" href="#clients-collapse" role="button" aria-expanded="false" aria-controls="clients-collapse" class="text-decoration-none">
                                    <i class="fa fa-chevron-down"></i> Client Groups & Locations
                                </a>
                            </h6>
                            <div class="collapse" id="clients-collapse">
                                <?php if (!empty($clients)): ?>
                                    <?php foreach ($clients as $client): ?>
                                        <?php $isClientChecked = isset($existingExceptions['client_' . $client->id]); ?>
                                        <div class="card mb-2">
                                            <div class="card-body py-2">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input client-checkbox" 
                                                           name="client_exceptions[]" 
                                                           value="<?= $client->id ?>" 
                                                           id="client_exception_<?= $client->id ?>"
                                                           <?= $isClientChecked ? 'checked' : '' ?>
                                                           onchange="toggleClientLocations(<?= $client->id ?>, this.checked)">
                                                    <label class="custom-control-label font-weight-bold" for="client_exception_<?= $client->id ?>">
                                                        Exclude <?= Html::encode($client->title) ?> (Client Group)
                                                    </label>
                                                </div>

                                                <?php if (!empty($client->locations)): ?>
                                                    <div class="ml-3 mt-2">
                                                        <small class="text-muted">Or exclude individual locations:</small>
                                                        <?php foreach ($client->locations as $location): ?>
                                                            <?php $isLocationChecked = isset($existingExceptions['location_' . $location->id]); ?>
                                                            <div class="custom-control custom-checkbox ml-3">
                                                                <input type="checkbox" class="custom-control-input location-checkbox" 
                                                                       name="location_exceptions[]" 
                                                                       value="<?= $location->id ?>" 
                                                                       data-client-id="<?= $client->id ?>"
                                                                       id="location_exception_<?= $location->id ?>"
                                                                       <?= $isLocationChecked ? 'checked' : '' ?>
                                                                       <?= $isClientChecked ? 'disabled' : '' ?>>
                                                                <label class="custom-control-label" for="location_exception_<?= $location->id ?>">
                                                                    Exclude <?= Html::encode($location->name) ?>
                                                                </label>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="ml-3 text-muted">
                                                        <small>No locations available for this client.</small>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No clients available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-footer">
            <?= Html::submitButton($model->isNewRecord ? 'Create Holiday' : 'Update Holiday', [
                'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'
            ]) ?>
            <?php Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary ml-2']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<script>
function toggleExceptionManagement() {
    const checkbox = document.getElementById('enable-exceptions');
    const section = document.getElementById('exception-management-section');
    
    if (checkbox.checked) {
        section.style.display = 'block';
    } else {
        section.style.display = 'none';
        const exceptionCheckboxes = section.querySelectorAll('input[type="checkbox"]');
        exceptionCheckboxes.forEach(function(cb) {
            cb.checked = false;
            cb.disabled = false;
        });
    }
}

function toggleClientLocations(clientId, checked) {
    const locationCheckboxes = document.querySelectorAll(`input[data-client-id="${clientId}"]`);
    locationCheckboxes.forEach(function(checkbox) {
        checkbox.checked = checked;
        checkbox.disabled = checked;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($existingExceptions)): ?>
    document.getElementById('enable-exceptions').checked = true;
    toggleExceptionManagement();
    <?php endif; ?>

    const locationCheckboxes = document.querySelectorAll('.location-checkbox');
    locationCheckboxes.forEach(function(locationCheckbox) {
        locationCheckbox.addEventListener('change', function() {
            const clientId = this.dataset.clientId;
            const clientCheckbox = document.getElementById(`client_exception_${clientId}`);
            
            if (!this.checked && clientCheckbox.checked) {
                clientCheckbox.checked = false;
                const allLocations = document.querySelectorAll(`input[data-client-id="${clientId}"]`);
                allLocations.forEach(function(cb) {
                    cb.disabled = false;
                });
            }
        });
    });

    const clientCheckboxes = document.querySelectorAll('.client-checkbox');
    clientCheckboxes.forEach(function(clientCheckbox) {
        if (clientCheckbox.checked) {
            const clientId = clientCheckbox.value;
            toggleClientLocations(clientId, true);
        }
    });

    const collapseElements = document.querySelectorAll('[data-toggle="collapse"]');
    collapseElements.forEach(function(element) {
        const target = element.getAttribute('href');
        const icon = element.querySelector('i');
        
        document.querySelector(target).addEventListener('show.bs.collapse', function() {
            if (icon) {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        });
        
        document.querySelector(target).addEventListener('hide.bs.collapse', function() {
            if (icon) {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        });
    });
});
</script>