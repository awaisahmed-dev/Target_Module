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
                <p>
                <a class="btn btn-primary float-right mb-2" data-toggle="collapse" href="#collapseIssueHelp" role="button" aria-expanded="false" aria-controls="collapseIssueHelp">
                    ? Help
                </a>
                
                </p>
                <div class="collapse" id="collapseIssueHelp">
                <div class="card card-body">
                    Issue Tracker Help will load here.
                </div>
                </div>
                <?php if($model->status == 6):?>
                <div class="alert alert-danger">
                This Ticket is Resolved do you really want to make changes
                </div>
                <?php endif;?>
            <?php echo $form->field($model, 'subject')->textInput(['maxlength' => true]) ?>

            <!-- Related To auto-populate (assumed $relatedTo is passed from the controller) -->
            <?php echo $form->field($model, 'related_to')->textInput() ?>
                
            <?php echo $form->field($model, 'details')->widget(
                \yii\imperavi\Widget::class,
                [
                    'plugins' => ['fullscreen', 'fontcolor', 'video'],
                    'options' => [
                        'minHeight' => 400,
                        'maxHeight' => 400,
                        'buttonSource' => true,
                        'convertDivs' => false,
                        'removeEmptyTags' => true,
                        'imageUpload' => Yii::$app->urlManager->createUrl(['/file/storage/upload-imperavi']),
                    ],
                ]
            ) ?>
            <div class= "row">
                <div class="col-md-6">
            <?php echo $form->field($model, 'type')->dropDownList([
                    0 => 'Issue', 
                    1 => 'Question', 
                    2 => 'Enhancement'
                ], ['prompt' => 'Select Type','value' => $model->type ?? 0 ]) ?>
                </div>
                <div class="col-md-6">
            <?= $form->field($model, 'priority')->dropDownList(IssueTracker::getPriorityOptions(), ['prompt' => 'Select Priority','value' => $model->priority ?? 2 ]) ?>
                </div>
            </div>
            <!-- Add bootstrap4 collapse here -->
            <?php if ($model->isNewRecord): ?>
            <a class="btn btn-primary float-right mb-2" data-toggle="collapse" href="#collapseIssueDetails" role="button" aria-expanded="false" aria-controls="collapseIssueDetails">Add details</a>
            <?php endif;?>
            <div class="<?php echo $model->isNewRecord ? 'collapse' : 'collapsed' ?>" id="collapseIssueDetails">
 
            

            <?= $form->field($model, 'status')->dropDownList(IssueTracker::getStatusOptions(), ['prompt' => 'Select Status','value' => $model->status ?? 1 ]) ?>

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

           <?php if (Yii::$app->user->role== 'trackAdmin'): ?>
           <?php echo $form->field($model, 'assigned_to')->textInput(['value' => $model->assigned_to ?? '', 'readonly' => false]) ?>
           <?php endif; ?>
               <!-- Resolution and Testing Steps text areas remain the same -->
                <?php echo $form->field($model, 'resolution')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'testing_steps')->textarea(['rows' => 6]) ?>

                <?php if (Yii::$app->user->role== 'trackAdmin'): ?>
                <!-- Autocomplete user logged by  -->
                <?php if($model->isNewRecord or !$model->logged_by):?>
                <a href="/user-management/user/create?role=provider" style="float: right; margin: 0 5px;" >
                <strong> <i class="fa fa-plus"></i>Add User</strong> </a>
                <?php endif;?>
                <?= $model->logged_by? Html::a("<i class='fa fa-pencil'></i><strong>Update User</strong>", 
                yii\helpers\Url::to(['/user-management/user-profile/update?user_id='.$model->logged_by]), 
                    ['id'=>'update_parent_link', 'class'=>"hide", "target"=>"_blank", 'style'=>'float: right;']  ): "";?>
                    
                <?php echo $form->field($model, 'logged_by_label')->label( " Reported By") // For Create new display user autocomplete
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
                $('#issuetracker-logged_by').val(ui.item.id);//#user_id is the id of hiddenInput.
                
                
                $('#hash-button').click(); //$('form')[1].submit();
             }")

            ], 'options'=>['class'=>"form-control", 
                'placeholder' => 'Please Enter User Name or Email to search',
                'value' =>( $model->isNewRecord) ? Yii::$app->user->username 
                : $model->loggedBy->username ." (" .$model->loggedBy->email .")"

                ] ,
                ]);
            
            endif;
            ?>
            <?php echo $form->field($model, 'logged_by')->hiddenInput(['maxlength' => true])->label(false) ?>
                
            </div>
            </div>
            <div class="card-footer">
                <!-- Create or Update button -->
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
