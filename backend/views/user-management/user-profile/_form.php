<?php

use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use webvimark\modules\UserManagement\models\rbacDB\Role;

/* @var $this yii\web\View */
/* @var $model app\models\UserProfile */
/* @var $form yii\widgets\ActiveForm */
?>
<?php $userRoles = Role::getAvailableRoles();?>
<div class="user-profile-form">

    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6">
    <?= $form->field($model, 'firstname')->textInput(['maxlength' => true]) ?>    
                </div>
                <div class="col-md-6">    
    <?= $form->field($model, 'lastname')->textInput(['maxlength' => true]) ?>    
                </div>
   </div>
   <div class="row">
                <div class="col-md-6">
    <?= $form->field($model, 'surname')->textInput(['maxlength' => true])->label('Title') ?>    
               </div>
                <div class="col-md-6">      
    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?>    
                </div>
   </div>
    <div class="row">
        <div class="col-md-6">
   <?= $form->field($model, 'work_at')->textInput(['maxlength' => true])->label("Company name/DBA") ?>    
   </div>
                <div class="col-md-6"> 
    <?= $form->field($model, 'address')->textarea(['rows' => 3])
        ->hint('Provide complete postal address including city, state and country.') ?>    
        </div>
    </div>
    <div class="row">
                <div class="col-md-6">
    <?= $form->field($model, 'date_of_birth')->textInput(['maxlength' => true]) ?>    
                </div>
                <div class="col-md-6">
    <?= $form->field($model, 'CNIC')->textInput(['maxlength' => true])->label("Identity Number") ?>    
                </div>
   </div>
    
    <?php // $form->field($model, 'biometric_verified')->dropDownList([0=>'No', 1=>'Yes'], ['prompt'=>'Select']) ?>

   

    <div class="row">
                    <div class="col-md-6">
        <?= $form->field($model, 'cell_number')->textInput(['maxlength' => true])->label("Phone")?>
                    </div>
                    <div class="col-md-6">
        <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->label('Business Phone') ?>
                    </div>
    </div>
        <div class="row">
                    <div class="col-md-6">
        <?= $form->field($model, 'emergency_contact')->textarea(['rows' => 1]) ?>
                    </div>
                    <div class="col-md-6">
        <?= $form->field($model, 'email_alternate')->textInput(['maxlength' => true]) ?>
                    </div>
    </div>
        
   

    <div class="row " >
        <div class="col-md-12">
        <a data-toggle="collapse" href="#collapseProfile" aria-expanded="false" aria-controls="collapseProfile" class="float-right btn btn-primary mb-2">More Details</a>
        </div>
    </div >

   <div class="collapse collapsed" id="collapseProfile">

        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'profession')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6">   
            <?= $form->field($model, 'job_title')->textInput(['maxlength' => true]) ?>
                        </div>
                       
        </div>
           
        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'nationality')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
            <?= $form->field($model, 'passport_number')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        
        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'qualification')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
            <?= $form->field($model, 'profession')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'job_title')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
            <?= $form->field($model, 'join_date')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'last_date')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
            <?= $form->field($model, 'is_working')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'disablity')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
            <?= $form->field($model, 'medical_concern')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        <div class="row">
                        <div class="col-md-6">
            <?= $form->field($model, 'social_activity')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
            <?= $form->field($model, 'languages')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        
        
            <?php echo $form->field($model, 'picture')->widget(
                Upload::className(),
                [
                    'url' => ['/file-storage/upload'],
                    'maxFileSize' => 5000000, // 5 MiB
                ]);
            ?>
    </div>
    
    <div class="row">                    
                    <div class="col-md-6">
        <?= $form->field($model, 'information')->textarea(['rows' => 6]) ?>
                        </div>
    </div>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
