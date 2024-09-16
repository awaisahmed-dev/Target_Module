<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use kartik\datetime\DateTimePicker;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use common\grid\EnumColumn;
use common\models\ArticleCategory;
use yii\grid\GridView;

use backend\modules\issuetracker\models\IssueTracker;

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

                <!-- Autocomplete user logged by  -->
                <?php echo $form->field($model, 'logged_by')->label( "Logged by") // For Create new display user autocomplete
                ->widget(AutoComplete::classname(),[
                'clientOptions' => [
                'autoFill'=>true,
                'source' => ['USA', 'RUS', 'pakistan'],
                'minLength' => 3,
                'source' =>  !Yii::$app->user->isSuperadmin?
                    backend\modules\UserManagement\models\iUser::find()
                    
                    ->where('user.organization_id=:organization' , ["organization"=>Yii::$app->user->organization->id ])
                    ->select(['username as value', 'concat(username, " (" ,user.email, ")") as  label',
                        'user.id as id',
                        ])
                    ->asArray()
                    ->all()
                    :
                    backend\modules\UserManagement\models\iUser::find()
                    
                    ->where('user.organization_id=:organization' , ["organization"=>Yii::$app->user->organization->id ])
                    ->select(['concat(username,  " (" ,user.email, ")") as value ', 'concat(username, " (" ,user.email, ")") as  label',
                        'user.id as id',
                        ])
                    ->asArray()
                    ->all()
                ,
            'select' => new JsExpression("function( event, ui ) {
                console.log('>>'+ui.item.class)
                $('#client-ma_user_id').val(ui.item.id);//#user_id is the id of hiddenInput.
                
                
                $('#hash-button').click(); //$('form')[1].submit();
             }")

            ], 'options'=>['class'=>"form-control", 
                 'placeholder' => 'Please Enter User Name or Email to search',
                
                'value' =>( $model->isNewRecord or !$model->logged_by) ? "" :$model->logged_by->username ." (" .$model->logged_by->email .")"
                ] ,
                ]);
            ?>

                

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

<?= $form->field($model, 'status')->dropDownList(
    IssueTracker::getStatusOptions(), 
    [
        'prompt' => 'Select Status',
        'value' => $model->status ?? IssueTracker::STATUS_NEW // Default to 'New' if status is not set
    ]
) ?>



                <!-- Dropdown for priority (High/Medium/Low) -->
                <?php echo $form->field($model, 'priority')->dropDownList([
                    'High' => 'High', 
                    'Medium' => 'Medium', 
                    'Low' => 'Low'
                ], ['prompt' => 'Select Priority']) ?>

                <!-- Related To auto-populate (assumed $relatedTo is passed from the controller) -->
                <?php echo $form->field($model, 'related_to')->textInput(['value' => $relatedTo ?? '', 'readonly' => true]) ?>


             <!-- Date Created field with date picker and current date auto-populated -->
<?php echo $form->field($model, 'date_created')->widget(
    \kartik\datetime\DateTimePicker::class,
    [
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd', // Correct date format
            'autoclose' => true,
            'minView' => 2, // Disables hours and minutes selection
            'todayBtn' => true, // Show the today button
            'todayHighlight' => true, // Highlight today's date
        ],
        'options' => [
            'value' => $model->isNewRecord ? date('Y-m-d') : $model->date_created, // Default to current date if new record
        ],
    ]
) ?>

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





<?php if (Yii::$app->user->role== 'admin'): ?>
    <?php echo $form->field($model, 'assigned_to')->textInput(['value' => $model->assigned_to ?? '', 'readonly' => false]) ?>
<?php endif; ?>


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
