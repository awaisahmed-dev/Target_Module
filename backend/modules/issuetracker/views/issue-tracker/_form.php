<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\IssueTracker $model
 * @var yii\bootstrap4\ActiveForm $form 
 */
?>


<div class="issue-tracker-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <!-- Auto-populate logged_by with the logged-in user's name -->
                <?php echo $form->field($model, 'logged_by')->textInput(['value' => Yii::$app->user->identity->username, 'readonly' => true]) ?>

                <!-- Subject field  -->
                <?php echo $form->field($model, 'subject')->textInput(['maxlength' => true]) ?>

                <!-- Details text area  -->
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>

                <!-- Dropdown for type (Issue/Question/Enhancement) -->
                <?php echo $form->field($model, 'type')->dropDownList([
                    'Issue' => 'Issue', 
                    'Question' => 'Question', 
                    'Enhancement' => 'Enhancement'
                ], ['prompt' => 'Select Type']) ?>

                <!-- Dropdown for status, auto-default to New and disabled -->
                <?php
    // Check if the model is new (record creation)
    if ($model->isNewRecord) {
        // Auto-populate with 'New' and disable the field
        echo $form->field($model, 'status')->dropDownList([
            'New' => 'New', 
            'Hold-Future Fix' => 'Hold-Future Fix', 
            'Need More Details' => 'Need More Details', 
            'In Progress' => 'In Progress', 
            'Ready for Testing' => 'Ready for Testing', 
            'Fixed or Completed' => 'Fixed or Completed'
        ], ['value' => 'New', 'disabled' => true]);
    } else {
        // Allow the user to select from the dropdown when updating the record
        echo $form->field($model, 'status')->dropDownList([
            'New' => 'New', 
            'Hold-Future Fix' => 'Hold-Future Fix', 
            'Need More Details' => 'Need More Details', 
            'In Progress' => 'In Progress', 
            'Ready for Testing' => 'Ready for Testing', 
            'Fixed or Completed' => 'Fixed or Completed'
        ], ['prompt' => 'Select Status']);
    }
?>


                <!-- Dropdown for priority (High/Medium/Low) -->
                <?php echo $form->field($model, 'priority')->dropDownList([
                    'High' => 'High', 
                    'Medium' => 'Medium', 
                    'Low' => 'Low'
                ], ['prompt' => 'Select Priority']) ?>

                <!-- Related To auto-populate (assumed $relatedTo is passed from the controller) -->
                <?php echo $form->field($model, 'related_to')->textInput(['value' => $relatedTo ?? '', 'readonly' => true]) ?>


              <!-- Auto-populate date_created with current date -->
<?php echo $form->field($model, 'date_created')->textInput(['value' => date('Y-m-d'), 'readonly' => true]) ?>

                <!-- Date Requested By with date picker -->
<?php echo $form->field($model, 'date_requested_by')->widget(
    \kartik\datetime\DateTimePicker::class,
    [
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd', // Correct date format
            'autoclose' => true,
            'minView' => 2, // Disables selection of hours and minutes, focusing on date only
            'todayBtn' => true,
        ],
    ]
)->hint(" Set for one time or non repeating schedule") ?>





                <!-- Assigned To auto-assign based on type -->
                <?php echo $form->field($model, 'assigned_to')->textInput(['value' => ($model->type == 'Issue' || $model->type == 'Question') ? 'Office Admin X' : 'System Admin', 'readonly' => true]) ?>

                <!-- Resolution and Testing Steps text areas remain the same -->
                <?php echo $form->field($model, 'resolution')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'testing_steps')->textarea(['rows' => 6]) ?>
                
            </div>
            <div class="card-footer">
                <!-- Create or Update button -->
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
