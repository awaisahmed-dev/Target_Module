<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use yii\widgets\Pjax;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="provider-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php //echo $form->field($model, 'organization_id')->textInput() ?>
                <?php if($model->isNewRecord):?>
                <a href="/user-management/user/create?role=provider" style="float: right; margin: 0 5px;" >
                <strong> <i class="fa fa-plus"></i>Add User</strong> </a>
                <?php endif;?>
                <?= $model->user? Html::a("<i class='fa fa-pencil'></i><strong>Update User</strong>", 
                yii\helpers\Url::to(['/user-management/user-profile/update?user_id='.$model->user_id]), 
                    ['id'=>'update_parent_link', 'class'=>"hide", "targer"=>"_blank", 'style'=>'float: right;']  ): "";?>
                    
                <?php echo $form->field($model, 'title')->label($model->isNewRecord? "User Name": "Provide Name") // For Create new display user autocomplete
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
                $('#provider-user_id').val(ui.item.id);//#user_id is the id of hiddenInput.
                
                
                $('#hash-button').click(); //$('form')[1].submit();
             }")

            ], 'options'=>['class'=>"form-control", 
                'placeholder' => 'Please Enter User Name or Email to search'] ,
                'value' => $model->isNewRecord ? "" :$model->user->username ." (" .$model->user->email .")"
        ]);
    ?>
    
                <?php echo $form->field($model, 'user_id')->hiddenInput()->label(false); //for update display title to update ?>
                <?php //if(!$model->isNewRecord)  echo $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'per_hour_fee')->textInput() ?>

                <?php echo $form->field($model, 'per_occurence_initial_fee')->textInput() ?>
                <?php echo $form->field($model, 'per_occurence_follow_up_fee')->textInput() ?>
                <?php echo $form->field($model, 'np_supervision_fee')->textInput() ?>
                <?php echo $form->field($model, 'per_day_fee')->textInput() ?>

                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
