<?php

use trntv\filekit\widget\Upload;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use webvimark\modules\UserManagement\models\rbacDB\Role;
use kartik\datetime\DateTimePicker;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\models\UserProfile */
/* @var $form yii\widgets\ActiveForm */
?>
<?php $userRoles = Role::getAvailableRoles();?>
<div class="user-profile-form">

    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6">
    <?= $form->field($model, 'firstname')->textInput(['maxlength' => true,'id' => 'firstname']) ?>    
                </div>
                <div class="col-md-6">    
    <?= $form->field($model, 'lastname')->textInput(['maxlength' => true,'id' => 'lastname']) ?>    
                </div>
   </div>
   <div class="row">
                <div class="col-md-6">
    <?= $form->field($model, 'surname')->textInput(['maxlength' => true,'id' => 'surname'])->label('Title') ?>    
               </div>
                <div class="col-md-6">      
    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true,'readonly' => true,'id' => 'full_name']) ?>    
                </div>
   </div>
    <div class="row">
        <div class="col-md-6">
   <?= $form->field($model, 'medical_concern')->textInput(['maxlength' => true])->label("DBA") ?>    
   </div>
                <div class="col-md-6"> 
    <?= $form->field($model, 'address')->textarea(['rows' => 3])
        ->hint('Provide complete postal address including city, state and country.') ?>    
        </div>
    </div>
    <?php echo $form->field($model, 'state_id')->dropDownList(
            $model->getStates(), 
            [
                'prompt' => 'Select State', 
                'id' => 'state-dropdown'
            ]
        ); ?>
    <div class="row">
                <div class="col-md-6">
    <!-- <?= $form->field($model, 'date_of_birth')->textInput(['maxlength' => true]) ?> 
    <?php
    // if date of birth is not set set to 30 years ago
    if (!$model->date_of_birth) {
        $model->date_of_birth = date('m/d/y', strtotime('-30 years'));
    }
    ?> -->
    <?php echo $form->field($model, 'date_of_birth')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                )?>   
                </div>
                <div class="col-md-6">
    <?= $form->field($model, 'CNIC')->textInput(['maxlength' => true])->label("Identity Number") ?>    
                </div>
   </div>
    
    <?php // $form->field($model, 'biometric_verified')->dropDownList([0=>'No', 1=>'Yes'], ['prompt'=>'Select']) ?>

   

    <div class="row">
                    <div class="col-md-4">
                        <?php //if($model->phone == '') $model->phone = '+1 (234) 5689';?>
        <?= $form->field($model, 'phone')->textInput(['maxlength' => true, 'placeholder' => '+1 (234) 5689'])->label("Phone")->hint('Add number as: +1 (234) 5689')?>
                    </div>
                    <div class="col-md-4">
                    <?= $form->field($model, 'cell_number')->textInput(['maxlength' => true])?>
   
                   </div>
        
                    <div class="col-md-4">
                    <?= $form->field($model, 'fax')->textInput(['maxlength' => true])->label('Fax') ?>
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
        <a data-toggle="collapse" href="#collapseProviderDetails" aria-expanded="false" aria-controls="collapseProviderDetails" class="float-right btn btn-primary mb-2">Provider Details</a>
        </div>
    </div >

   <div class="collapse collapsed" id="collapseProviderDetails">
    <h2>Provider Details </h2>
        <div class="row">
            <div class="col-md-6">
            <?= $form->field($model, 'npi_number')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
            <?= $form->field($model, 'dmv_state')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        
        <?php echo $form->field($model, 'dl_expiration')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                )?>  

        <div class="row">
            <div class="col-md-6">
            <?= $form->field($model, 'cv_uploaded')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
            
            <?php echo $form->field($model, 'cv_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                )?>  
            
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
            <?= $form->field($model, 'npdb_reviewed')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
            
            <?php echo $form->field($model, 'npdb_date')->widget(
                    DateTimePicker::class,
                    [
                        // 'type' => DateTimePicker::TYPE_INLINE,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            // 'showMeridian' => true,
                            'autoclose' => true,
                            'minView'=> 2,

                            'todayBtn' => true,
                        ]
                    ]
                )?>  
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
            <?= $form->field($model, 'cme_60_day')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
            <?= $form->field($model, 'cahq_number')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
            <?= $form->field($model, 'cahq_username')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
            <?= $form->field($model, 'cahq_password')->textInput(['maxlength' => true]) ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
            <?= $form->field($model, 'pecos_login')->textInput(['maxlength' => true]) ?>
            </div>
            <div class="col-md-6">
            <?= $form->field($model, 'pecos_password')->textInput(['maxlength' => true]) ?>
            </div>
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
            <?php $form->field($model, 'job_title')->textInput(['maxlength' => true]) ?>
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
                        <div class="col-md-6"><?= $form->field($model, 'join_date')->textInput(['maxlength' => true]) ?>
            <?php // $form->field($model, 'profession')->textInput(['maxlength' => true]) ?>    
                        </div>
        </div>
        <div class="row hide">
                        <div class="col-md-6">
            <?php // $form->field($model, 'job_title')->textInput(['maxlength' => true]) ?>    
                        </div>
                        <div class="col-md-6">
                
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
            <?= $form->field($model, 'work_at')->textInput(['maxlength' => true]) ?>    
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
        
        
            <?php
            //  echo $form->field($model, 'picture')->widget(
            //     Upload::className(),
            //     [
            //         'url' => ['/file-storage/upload'],
            //         'maxFileSize' => 5000000, // 5 MiB
            //     ]);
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


