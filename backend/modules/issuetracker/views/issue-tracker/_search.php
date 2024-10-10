<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use backend\modules\issuetracker\models\IssueTracker;

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\IssueTracker $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="issue-tracker-search">
    
  <div id="collapseIssueSearch" class="collapse collapse show">
    <div class="container">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>
    
    <?php //echo $form->field($model, 'id') ?>
    <?php //echo $form->field($model, 'logged_by') ?>
    <div class="row">
        <div class="col-md-6">
    <?php echo $form->field($model, 'subject') ?>
        </div>
        <div class="col-md-6">
    <?php echo $form->field($model, 'details') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
        <?php echo $form->field($model, 'type')->dropdownList([
                            '' => 'Type',
                            0 => 'Issue',
                            1 => 'Question',
                            2 => 'Enhancement',

                        ],) ?>
        </div>
        <div class="col-md-4">
            <?php  echo $form->field($model, 'status')->dropdownList(IssueTracker::getStatusOptions()) ?>
        </div>
        <div class="col-md-4">
            <?php  echo $form->field($model, 'priority')->dropdownList(IssueTracker::getPriorityOptions()) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <?php echo $form->field($model, 'display_details')->checkbox(); ?>
        </div>
        <div class="col-md-6">
            <?php  echo $form->field($model, 'related_to') ?>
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
</div>
