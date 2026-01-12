<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div id="provider-search" class="provider-search collapse card card-body">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>
    <?php echo $form->field($model, 'supervisor_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                    $providers,                'id',                'title'            ), ['prompt' => 'Select Supervisor']) ?>
    <?php //echo $form->field($model, 'id') ?>
    <?php //echo $form->field($model, 'organization_id') ?>
    <?php //echo $form->field($model, 'title') ?>
    <?php //echo $form->field($model, 'details') ?>
    <?php //echo $form->field($model, 'per_hour_fee') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
