<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
use backend\modules\UserManagement\models\iUser as User;

use backend\modules\timetrack\models\Contract;
use backend\modules\UserManagement\models\iUser as User;


/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Contract $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="contract-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'service_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $services,                'id',                'name'            ), ['prompt' => 'Select Service']) ?>

                <?php echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $clients,                'id',                'title'            ), ['prompt' => 'Select Clinic Group', 'id' => 'client-dropdown']) ?>
                
                <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $providers,                'id',                'title'            ), ['prompt' => 'Select Provider','id' => 'provider-dropdown']) ?>
               <input type="hidden" name="provider" id="test" value="<?php echo Provider::find()->orderBy(['updated_at' => SORT_DESC])->one()->updated_at?>" />

                <input type="hidden" name="client" id="clientup" value="<?php echo  Client::find()->orderBy(['updated_at' => SORT_DESC])->one()->updated_at?>" />
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true,'id' => 'title-input'])->hint('For Provider Full Name, Provider Title - With Abbreviated Clinic/Client Group Name') ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'type')->inline(true)->radioList($types,['id' => 'contract-type','onchange' => 'highlightSelectedType()']) ?>
                 <!-- Fields to display provider details -->
                 <div class="provider-details" style="display: none;">
                 <div class="provider-details" style="display: none;">
    <div class="provider-details-card card">
        <div class="provider-details-card-header card-header">
            <h3 class="provider-details-card-title card-title">
                <i class="fas fa-bars"></i>
                <strong>Provider Details</strong>
            </h3>
        </div>
        <div class="provider-details-card-body card-body">
            <div class="row" style="border-top: 1px solid #ddd; padding-top: 10px;">
                <div id="per-hr-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                    <p><strong>Per-Hr:</strong> <span id="per-hr">N/A</span></p>
                </div>
                <div id="initial-visit-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                    <p><strong>Initial Visit:</strong> <span id="initial-visit">N/A</span></p>
                </div>
                <div id="follow-up-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                    <p><strong>Follow-up Visit:</strong> <span id="follow-up">N/A</span></p>
                </div>
                <div id="per-day-container" class="col-md-3" style="padding: 10px;">
                    <p><strong>Per-Day:</strong> <span id="per-day">N/A</span></p>
                </div>
            </div>
            <div class="row" style="border-top: 1px solid #ddd; padding-top: 10px;">
                <div id="in-person-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                    <p><strong>In-Person:</strong> <span id="in-person">N/A</span></p>
                </div>
                <div id="np-supervision-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                    <p><strong>NP Supervision/Mo:</strong> <span id="np-supervision">N/A</span></p>
                </div>
                <div id="student-supervision-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                    <p><strong>Student Supervision/Wk:</strong> <span id="student-supervision">N/A</span></p>
                </div>
                <div class="col-md-3" style="padding: 10px;"></div> <!-- Empty column for alignment -->
            </div>
        </div>
    </div>
</div>
</div>

                <?php echo $form->field($model, 'provider_fee')->hiddenInput(['id' => 'provider-fee'])->label(false) ?>

                

                <?php echo $form->field($model, 'per_occurence_initial_fee')->hiddenInput()->label(false) ?>
                
                <div class="row">
                    <div class="col-md-6">
                <?php echo $form->field($model, 'additional_fee_label')->hiddenInput(['maxlength' => true])->label(false) ?>
                    </div>
                    <div class="col-md-6">
                <?php echo $form->field($model, 'additional_fee')->hiddenInput()->label(false) ?>
                    </div>
                </div>

                <!-- New fields to display client charges -->
                <div class="client-details" style="display: none;">
                
    <div class="client-details-card card">
        <div class="client-details-card-header card-header">
            <h3 class="client-details-card-title card-title">
                <i class="fas fa-bars"></i>
                <strong>Client Details</strong>
            </h3>
        </div>
        <div class="client-details-card-body card-body">
    <div class="row" style="border-top: 1px solid #ddd; padding-top: 10px;">
        <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;" id="per-hour-charge-container">
            <p><strong>Per-Hr:</strong> <span id="per-hour-charge">N/A</span></p>
        </div>
        <div class="col-md-3" style="border-right: 1px solid #ddd;padding: 10px;" id="per-pt-charge-container">
            <p><strong>Per-Pt:</strong> <span id="per-pt-charge">N/A</span></p>
        </div>
        <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;" id="fix-charge-container">
            <p><strong>Per-Day:</strong> <span id="fix-charge">N/A</span></p>
        </div>
        <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;" id="monthly-charge-container">
            <p><strong>Per-Mo:</strong> <span id="monthly-charge">N/A</span></p>
        </div>
        </div>

    <div class="row" style="border-top: 1px solid #ddd; padding-top: 10px;">
        <div id="in-person-container" class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;" id="in-person-container">
            <p><strong>In-Person:</strong> <span id="in-personc">N/A</span></p>
        </div>
       
    </div>
</div>
                </div>
</div>

    
                
                <?php echo $form->field($model, 'client_charges')->hiddenInput(['id' => 'client-charges'])->label(false) ?>
                <?php echo $form->field($model, 'currency')->hiddenInput()->label(false)?>
                <?php echo $form->field($model, 'start_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                ) ?>
                <?php echo $form->field($model, 'end_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,
                            'todayBtn' => true,
                        ]
                    ]
                ) ->hint(" Leave blank to set for one year.") ?>
              <?php 
                echo $form->field($model, 'in_person_charge_method')->dropDownList(Contract::BILLABLE, ['prompt' => 'Select In Person Charge Method']); 
                ?>
                <!-- <?php echo $form->field($model, 'threshold')->hiddenInput(['maxlength' => true]) ?> -->
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                </div>
                        </div>
                <input type="hidden" name="client" id="clientauth" value="<?php echo base64_encode(User::findOne(Yii::$app->user->id)->auth_key); ?>" />

           
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
