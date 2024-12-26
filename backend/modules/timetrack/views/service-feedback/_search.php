<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="service-feedback-search">

<div id="collapseIssueSearch" class="collapse collapse show card card-body">
    

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>
    
    <?php //echo $form->field($model, 'id') ?>
    <?php //echo $form->field($model, 'logged_by') ?>
    

    <div class="row">
        <div class="col-md-4">
        <?php echo $form->field($model, 'time_entry_date')?>
        </div>
        <div class="col-md-4">
            <?php  echo $form->field($model, 'status') ?>
        </div>
        
        <div class="col-md-6">
            <?php // echo $form->field($model, 'related_to') ?>
        </div>
    </div>
        
    
    <?php // echo $form->field($model, 'date_created') ?>
    <?php // echo $form->field($model, 'date_requested_by') ?>
    <?php // echo $form->field($model, 'assigned_to') ?>
    <?php // echo $form->field($model, 'resolution') ?>
    <?php // echo $form->field($model, 'testing_steps') ?>


    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton(Yii::t('backend', 'Reset'), ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    </div>


</div>
