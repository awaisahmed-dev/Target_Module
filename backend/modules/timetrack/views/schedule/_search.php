<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Schedule $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="schedule-search collapsed card card-body" id="scheduleSearch">

    <?php $form = ActiveForm::begin([
        'action' => ['index?calendar=1'],
        'method' => 'get',
    ]); ?>

    <?php //echo $form->field($model, 'id') ?>
    <?php //echo $form->field($model, 'organization_id') ?>
    <?php if(Yii::$app->user->role != "provider" and Yii::$app->user->role != "client"):?>
    <div class="row">
        <?php if(Yii::$app->user->role != "provider"):?>
        <div class="col-md-6">
            <?php echo $form->field($model, 'provider_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $providers,                'id',                'title'            ), ['prompt' => 'Select Provider']) ?>
        <?php endif;?>        
        </div>
        <?php if(Yii::$app->user->role != "client"):?>
        <div class="col-md-6">
        <?php echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $clients,                'id',                'title'            ), ['prompt' => 'Select Clinic/Client']) ?>
            </div>
            <?php endif; ?>
    </div>
    
    <?php endif; ?>
    <?php //echo $form->field($model, 'contract_id') ?>
    <?php  //echo $form->field($model, 'title') ?>
    <?php // echo $form->field($model, 'details') ?>
    <div class="row">
        <div class="col-md-4">    
   
        <?php echo $form->field($model, 'location_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                $locations,                'id',                'name'            ), ['prompt' => 'Select Location']) ?>
        </div>
        <div class="col-md-4">
        <?php  echo $form->field($model, 'day_of_week')->dropDownList($weekdays, ['prompt' => 'Select Week day']) ?>
        </div>
        <div class="col-md-4">
        <?php  echo $form->field($model, 'title')->label("Schedule Title") ?>
        </div>
    </div>
    <?php // echo $form->field($model, 'start_time') ?>
    <?php // echo $form->field($model, 'end_time') ?>
    <?php  //echo $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive'], ['prompt' => 'Select Status']) ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Fliter', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
