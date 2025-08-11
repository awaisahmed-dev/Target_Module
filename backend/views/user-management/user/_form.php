<?php

use webvimark\modules\UserManagement\models\User;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use webvimark\extensions\BootstrapSwitch\BootstrapSwitch;

/**
 * @var yii\web\View $this
 * @var webvimark\modules\UserManagement\models\User $model
 * @var yii\bootstrap4\ActiveForm $form
 */
$rolesArray = ['provider'=>'Provider', 'client'=>'Clinic Group'];
$rolesArray = ['provider'=>'Provider', 'client'=>'Clinic Group','operation-assistant-data-entry'=>'Operation Assistant/ Data Entry']; //
if( $model->isNewRecord)
	$rolesArray = ['operation-assistant-data-entry'=>'Operation Assistant/ Data Entry'];
if(Yii::$app->user->role =='trackAdmin' and  $model->isNewRecord)
$rolesArray = [''=>'Select User Type', 'operation-assistant-data-entry'=>'Operation Assistant/ Data Entry',
'medical-assistant' => 'Medical Assistant', 'office-admin-scheduler' => 'Office Admin/Scheduler', 'manager-submissions'=>'Manager Submissions',
'finance-manager'=>'Finance Manager', 'executive-manager'=>'Executive Manager'
];
else if(Yii::$app->user->role == 'trackAdmin')$rolesArray = [''=>'Select User Type', 'provider'=>'Provider', 'client'=>'Clinic Group', 'operation-assistant-data-entry'=>'Operation Assistant/ Data Entry',
'medical-assistant' => 'Medical Assistant', 'office-admin-scheduler' => 'Office Admin/Scheduler', 'manager-submissions'=>'Manager Submissions',
'finance-manager'=>'Finance Manager', 'executive-manager'=>'Executive Manager'
];
?>

<div class="user-form">

	<?php $form = ActiveForm::begin([
		'id'=>'user',
		// 'layout'=>'horizontal',
		'validateOnBlur' => false,
	]); ?>

	<div class="row">
        <div class="col-md-6">
    <?= $form->field($modelProfile, 'firstname')->textInput(['maxlength' => true,'id' => 'firstname']) ?>    
                </div>
                <div class="col-md-6">    
    <?= $form->field($modelProfile, 'lastname')->textInput(['maxlength' => true,'id' => 'lastname']) ?>    
                </div>
   </div>
   <div class="row">
                <div class="col-md-6">
    <?= $form->field($modelProfile, 'surname')->textInput(['maxlength' => true,'id' => 'surname'])->label('Title') ?>    
               </div>
                <div class="col-md-6">      
    <?= $form->field($modelProfile, 'full_name')->textInput(['maxlength' => true,'readonly' => true,'id' => 'full_name']) ?>    
                </div>
   </div>

   	<?php if ( User::hasPermission('editUserEmail') ): ?>
		<div class="row">
			<div class="col-md-6">
		<?= $form->field($model, 'email')->textInput(['maxlength' => 255,  'required'=>true]) ?>
			</div>
			<div class="col-md-6">
		<?= $form->field($modelProfile, 'email_alternate')->textInput(['maxlength' => 255]) ?>
			</div>		
		</div>
		<?= $form->field($model, 'email_confirmed')->checkbox() ?>

	<?php endif; ?>

	<?= $form->field($modelProfile, 'cell_number')->textInput(['maxlength' => 255, 'autocomplete'=>'off']) ?>

	<?= $form->field($model, 'username')->textInput(['maxlength' => 255, 'autocomplete'=>'off']) ?>

	<?php if ( $model->isNewRecord ): ?>

		<?= $form->field($model, 'password')->passwordInput(['maxlength' => 255, 'autocomplete'=>'off']) ?>

		<?= $form->field($model, 'repeat_password')->passwordInput(['maxlength' => 255, 'autocomplete'=>'off']) ?>
	<?php endif; ?>


	<?php if ( User::hasPermission('bindUserToIp') ): ?>

		<?= $form->field($model, 'bind_to_ip')
			->textInput(['maxlength' => 255])
			->hint(UserManagementModule::t('back','For example: 123.34.56.78, 168.111.192.12')) ?>

	<?php endif; ?>

        <?php if ( User::hasPermission('assignRolesToUsers') ): ?>
    
        <div class="form-group">
			
            <?php 
                    $role = Yii::$app->request->post('user_role')? 
                            Yii::$app->request->post('user_role'): Yii::$app->request->get('user_role'); 
                    if($model->isNewRecord){
                        
                            $roleName =  ($role != "" ? 
                                 $role: '');
                    }else{
                        $roleName = $model->roles[0]->name !=""? $model->roles[0]->name : "" ;
                    }
            ?>        
                 <?php echo HTML::label('User Type ('.$roleName.')','user_role',['class'=>'control-label col-sm-3']); ?>
				
		
                <?php         echo HTML::dropDownList('user_role',$roleName
                        ,$rolesArray,['class'=> ' form-control', 'required'=>true], ['prompt' => 'Select User Type']);?>
				

				<?= $form->field($model->loadDefaultValues(), 'status')->dropDownList(User::getStatusList()) ?>
       
        </div> 
    <div class="form-group">
		<div class="col-sm-offset-3 col-sm-9">
			<?php if ( $model->isNewRecord ): ?>
				<?= Html::submitButton(
					'<span class="glyphicon glyphicon-plus-sign"></span> ' . UserManagementModule::t('back', 'Create'),
					['class' => 'btn btn-success']
				) ?>
			<?php else: ?>
				<?= Html::submitButton(
					'<span class="glyphicon glyphicon-ok"></span> ' . UserManagementModule::t('back', 'Save'),
					['class' => 'btn btn-primary']
				) ?>
			<?php endif; ?>
		</div>
	</div>

	<?php endif; ?>

	<?php ActiveForm::end(); ?>

</div>

<?php BootstrapSwitch::widget() ?>