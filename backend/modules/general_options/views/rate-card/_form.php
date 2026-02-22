<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;
use backend\modules\general_options\models\Client;
use backend\modules\general_options\models\Provider;
use backend\modules\general_options\models\Service;
use backend\modules\general_options\models\Contract;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\RateCard $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="rate-card-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                
                <?php echo $form->field($model, 'service_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $services,                'id',                'name'            ), ['prompt' => 'Select Service']) ?>
                <?php echo $form->field($model, 'contract_type')->dropDownList(\backend\modules\general_options\models\RateCard::TYPES, ['prompt' => 'Select Contract Type']) ?>
                <?php if(Yii::$app->request->get('object_type') == 'client' || $model->client_id != null) {
                $model->client_id ?? $model->client_id = Yii::$app->request->get('objectid');
                echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $clients,                 'id',                'title'           ), ['prompt' => 'Select Client' , 'id' => 'rate-card-client-dropdown']);
                } ?>

                <?php if(Yii::$app->request->get('object_type') == 'provider'  || $model->provider_id != null) {
                $model->provider_id?? $model->provider_id = Yii::$app->request->get('objectid');
                echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $providers,                'id',                'title'            ), ['prompt' => 'Select Provider','id' => 'rate-card-provider-dropdown']);
                 }?>
                <?php echo $form->field($model, 'amount')->textInput(['placeholder' => 'Enter amount for Per hour or initial visit or per day ']) ?>
                
                <?php echo $form->field($model, 'follow_up_rate')->textInput() ?>
                <?php $object->in_person > 0 ? $model->in_person_rate = $object->in_person: null;
                 echo $form->field($model, 'in_person_rate')->textInput() ?>
                 
                <?php echo $form->field($model, 'title')->textInput(['maxlength' => true, 'id' => 'rate-card-title-input']) ?>
                <?php echo $form->field($model, 'start_date')->widget(
    DateTimePicker::class,
    [
         'pluginOptions' => [
            'format' => 'yyyy-mm-dd', 
            'autoclose' => true,
            'minView' => 2, 
            'todayBtn' => true,
            'todayHighlight' => true,
        ]
    ]
) ?>
                <?php echo $form->field($model, 'end_date')->widget(
    DateTimePicker::class,
    [
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd', 
            'autoclose' => true,
            'minView' => 2, 
            'todayBtn' => true,
            'todayHighlight' => true,
            'startDate' => date('Y-m-d')
        ]
    ]
) ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
