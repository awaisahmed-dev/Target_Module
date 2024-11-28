<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var backend\modules\general_options\models\Location $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="location-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map($clients, 'id', 'title'), ['prompt' => 'Select Clinic Group','id' => 'client-dropdown']) ?>
                <?php echo $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
                
                <div class="charges-card card">
    <div class="charges-card-header card-header">
        <h3 class="charges-card-title card-title">
            <i class="fas fa-bars"></i>
            <strong>Charges/Rates</strong>
        </h3>
    </div>
    <div class="charges-card-body card-body">
        <div class="row" style="border-top: 1px solid #ddd; padding-top: 5px;">
            <div class="col-md-2" style="border-right: 1px solid #ddd; padding: 10px;">
                <?php echo $form->field($model, 'per_hour_charge')->textInput([
                    'id' => 'per-hour-charge',
                    'class' => 'charge-input form-control',
                   
                ])->label('<strong>Per-Hr:</strong>', ['style' => 'font-weight: bold;']); ?>
            </div>
            <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 5px;">
                <?php echo $form->field($model, 'per_pt')->textInput([
                    'id' => 'per-pt-charge',
                    'class' => 'charge-input form-control',
                    
                ])->label('<strong>Per-Pt:</strong>', ['style' => 'font-weight: bold;']); ?>
            </div>
            <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 5px;">
                <?php echo $form->field($model, 'fix_charge')->textInput([
                    'id' => 'fix-charge',
                    'class' => 'charge-input form-control',
                   
                ])->label('<strong>Per-Day:</strong>', ['style' => 'font-weight: bold;']); ?>
            </div>
            <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 5px;">
                <?php echo $form->field($model, 'monthly_charge')->textInput([
                    'id' => 'monthly-charge',
                    'class' => 'charge-input form-control',
                    
                ])->label('<strong>Per-Mo:</strong>', ['style' => 'font-weight: bold;']); ?>
            </div>
        </div>
        <div class="row" style="border-top: 1px solid #ddd; padding-top: 5px;">
            <div class="col-md-3" style="border-right: 1px solid #ddd; padding: 10px;">
                <?php echo $form->field($model, 'in_person')->textInput([
                    'id' => 'in-person',
                    'class' => 'charge-input form-control',
                    
                ])->label('<strong>In-Person:</strong>', ['style' => 'font-weight: bold;']); ?>
            </div>
        </div>
    </div>
</div>

                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'fax')->textInput(['maxlength' => true]) ?>
                    </div>

                    
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'website')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'address')->textarea(['rows' => 2]) ?>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                    <?php echo $form->field($model, 'state_id')->dropDownList(
            $model->getStates(), 
            [
                'prompt' => 'Select State', 
                'id' => 'state-dropdown'
            ]
        ); ?>
        </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'city')->textInput(['maxlength' => true]) ?>
                    </div>

                    <div class="col-md-6">
                        <?php echo $form->field($model, 'postal_code')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'state')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'county')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'type')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'dmh_level')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'clinic_license')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'dea_status')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <?php echo $form->field($model, 'schedule_II_IV')->textInput(['maxlength' => true]) ?>

                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'emr')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'emr_staff_id')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'camera_ext')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'polycom_ip_address')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>

                
                <?php if($model->isNewRecord or !$model->mauser):?>
                <a href="/user-management/user/create?role=provider" style="float: right; margin: 0 5px;" >
                <strong> <i class="fa fa-plus"></i>Add User</strong> </a>
                <?php endif;?>
                <?= $model->mauser? Html::a("<i class='fa fa-pencil'></i><strong>Update User</strong>", 
                yii\helpers\Url::to(['/user-management/user-profile/update?user_id='.$model->ma_user_id]), 
                    ['id'=>'update_parent_link', 'class'=>"hide", "targer"=>"_blank", 'style'=>'float: right;']  ): "";?>
                    
                <?php echo $form->field($model, 'ma_user')->label( "MA User Name") // For Create new display user autocomplete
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
                $('#location-ma_user_id').val(ui.item.id);//#user_id is the id of hiddenInput.
                
                
                $('#hash-button').click(); //$('form')[1].submit();
             }")

            ], 'options'=>['class'=>"form-control", 
                 'placeholder' => 'Please Enter User Name or Email to search',
                
                'value' =>( $model->isNewRecord or !$model->mauser) ? "" :$model->mauser->username ." (" .$model->mauser->email .")"
                ] ,
                ]);
            ?>

                <?php if($model->isNewRecord or !$model->clientuser):?>
                <a href="/user-management/user/create?role=provider" style="float: right; margin: 0 5px;" >
                <strong> <i class="fa fa-plus"></i>Add User</strong> </a>
                <?php endif;?>
                <?= $model->clientuser? Html::a("<i class='fa fa-pencil'></i><strong>Update User</strong>", 
                yii\helpers\Url::to(['/user-management/user-profile/update?user_id='.$model->client_user_id]), 
                    ['id'=>'update_parent_link', 'class'=>"hide", "targer"=>"_blank", 'style'=>'float: right;']  ): "";?>
                <?php echo $form->field($model, 'client_user')->label( "Clinic Group User Name") // For Create new display user autocomplete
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
                $('#location-client_user_id').val(ui.item.id);//#user_id is the id of hiddenInput.
                
                
                $('#hash-button').click(); //$('form')[1].submit();
             }")

            ], 'options'=>['class'=>"form-control", 
                'placeholder' => 'Please Enter User Name or Email to search',
                'value' => ($model->isNewRecord or !$model->clientuser) ? "" :$model->clientuser->username ." (" .$model->clientuser->email .")"
                ] ,
                ]);
            ?>
                <?php echo $form->field($model, 'ma_user_id')->hiddenInput()->label(false); ?>
                <?php echo $form->field($model, 'client_user_id')->hiddenInput()->label(false); ?>
                <?php echo $form->field($model, 'details')->textarea(['rows' => 6]) ?>
                <?php echo $form->field($model, 'status')->dropdownList(['1' => 'Active', '0' => 'Inactive']) ?>
          
            
            </div>


            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>

    <?php ActiveForm::end(); ?>
</div>
