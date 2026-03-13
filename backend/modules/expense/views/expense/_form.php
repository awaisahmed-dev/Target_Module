<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\jui\AutoComplete;
use yii\web\JsExpression;
use kartik\datetime\DateTimePicker;
use common\grid\EnumColumn;
use common\models\ArticleCategory;
use yii\grid\GridView;
use rmrevin\yii\fontawesome\FAS;
use backend\modules\expense\models\Expense;
use yii\helpers\ArrayHelper;
/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\Expense $model
 * @var yii\bootstrap4\ActiveForm $form
 * @var array $contracts
 */
?>

<div class="expense-form">
    <?php $form = ActiveForm::begin(['id' => 'expense-form']); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                
                <!-- Autocomplete user logged by  -->
                <?php 
                if(Yii::$app->user->role !=  "provider" and $model->isNewRecord)
                
                echo $form->field($model, 'expense_report_by_user_label')->label( "By Provider / User") // For Create new display user autocomplete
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
                $('.expense-expense_report_by_user').val(ui.item.id);//#user_id is the id of hiddenInput.
                $('.expense-expense_report_by_user').trigger('change'); // Trigger change to update contracts
                $('#hash-button').click(); //$('form')[1].submit();
             }")

            ], 'options'=>['class'=>"form-control", 
                 'placeholder' => 'Please Enter User Name or Email to search',
                
                'value' =>''
                ] ,
                ]);

            else if($model->expense_report_by_user) print "Provider: ". Yii::$app->formatter->asUserlabel($model->expense_report_by_user);  
            ?>
                <?php echo $form->field($model, 'expense_report_by_user')->hiddenInput(['maxlength' => true, 'class'=> 'form-control expense-expense_report_by_user'])->label(false) ?>
                <?php echo $form->field($model, 'subject')->textInput(['maxlength' => true]) ?>

                <?php echo $form->field($model, 'billable_to')->dropDownList(
                    Expense::getBillableOptions(),
                    [
                        'prompt' => 'Select Billable To',
                        'id' => 'expense-billable_to',
                        'value' => $model->billable_to ?: Expense::BILLABLE_INTERNAL
                    ]
                ) ?>

                <?php echo $form->field($model, 'type')->dropDownList(
                    Expense::TYPES,
                    [
                        'prompt' => 'Select Expense Type',
                        'id' => 'expense-type'
                    ]
                ) ?>

		<p class="text-muted">
		Please submit each expense separately by expense type (e.g., License, DEA, etc.). 
		Also, remember that all expenses must include a receipt in order to be processed for payment.
		</p>

                <div id="contract-wrapper" style="display: <?= $model->billable_to === Expense::BILLABLE_CLIENT ? 'block' : 'none' ?>;">
                    <div class="form-group">
                        <label class="control-label" for="expense-contract_id">Clinic Group Contract <span class="text-danger">*</span></label>
                        <select id="expense-contract_id" name="Expense[contract_id]" class="form-control">
                            <option value="">Select Contract</option>
                            <?php if (!empty($contracts)): foreach ($contracts as $contract): ?>
                                <option value="<?= Html::encode($contract->id) ?>" 
                                        data-client-id="<?= Html::encode($contract->client_id) ?>"
                                        data-provider-id="<?= Html::encode($contract->provider ? $contract->provider->user_id : '') ?>"
                                        <?= $model->contract_id == $contract->id ? 'selected' : '' ?>>
                                    <?= Html::encode($contract->title) ?>
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                        <p class="help-block help-block-error"></p>
                    </div>
                </div>

                <?php echo $form->field($model, 'client_id')->hiddenInput()->label(false) ?>
                <?php echo $form->field($model, 'details_description')->textarea(['rows' => 6]) ?>
       
                <?php echo $form->field($model, 'status')->dropDownList(Expense::getStatusOptions(), ['prompt' => 'Select Status','value' => $model->status ?? Expense::STATUS_DRAFT, ]) ?>

                <?php echo $form->field($model, 'date')->widget(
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
                )->hint(" Set for one time or non repeating schedule") ?>
                <?php echo $form->field($model, 'total_amount')->textInput() ?>
                <?php echo $form->field($model, 'uploadAttr')->widget(
                \trntv\filekit\widget\Upload::class,
                [
                   'url' => ['/file/storage/upload'],
                ]
                ) ?>

		<p class="text-muted">
		If you have more than one page to upload, please scan them together as one pdf
		</p>

                <?php if((Yii::$app->user->role == 'trackAdmin' or Yii::$app->user->role != 'executive-manager') and $model->status == 2)
                    echo $form->field($model, 'is_approved')->checkbox() ?>    
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJsFile(
    '@web/js/expense-form.js',
    ['depends' => [\yii\web\JqueryAsset::class]]
);
?>