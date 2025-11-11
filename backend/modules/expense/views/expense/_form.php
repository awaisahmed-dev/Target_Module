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

                <?php
                $isBLS = in_array($model->type, [5, '5']);
                $initialBillable = $isBLS ? 'client' : 'pmpi';
                $pmpiOptions = array_intersect_key(Expense::TYPES, array_flip(Expense::PMPI_EXPENSE_TYPES));
                $clientOptions = array_intersect_key(Expense::TYPES, array_flip(Expense::CLIENT_EXPENSE_TYPES));
                $contractClientMap = ArrayHelper::map($contracts ?? [], 'id', 'client_id');
                
                $selectedContractId = null;
                if (!$model->isNewRecord && $isBLS && $model->client_id) {
                    foreach ($contracts as $c) {
                        if ($c->client_id == $model->client_id) {
                            $selectedContractId = $c->id;
                            break;
                        }
                    }
                }
                ?>

                <div class="form-group">
                    <label class="control-label" for="billable-select">Billable</label>
                    <select id="billable-select" class="form-control">
                        <option value="">Select Billable</option>
                        <option value="client" <?= $initialBillable==='client'?'selected':''; ?>>Client Billable</option>
                        <option value="pmpi" <?= $initialBillable==='pmpi'?'selected':''; ?>>Internal Billable (PMPI)</option>
                    </select>
                </div>

                <?php
                // Expense Type uses existing model attribute `type`
                echo $form->field($model, 'type')->label('Expense Type')->dropDownList(
                    $initialBillable==='client' ? $clientOptions : $pmpiOptions,
                    [
                        'prompt' => 'Select Expense Type',
                        'id' => 'expense-type-select'
                    ]
                );
                ?>

                <!-- Hidden client_id to be set from selected contract when Client Billable -->
                <?php echo $form->field($model, 'client_id')->hiddenInput()->label(false) ?>

                <div id="contract-wrapper" class="form-group" style="display: <?= $initialBillable==='client' ? 'block' : 'none' ?>;">
                    <label class="control-label" for="contract-select">Clinic Group Contract <span class="text-danger">*</span></label>
                    <select id="contract-select" name="contract_id" class="form-control">
                        <option value="">Select Contract</option>
                        <?php if (!empty($contracts)):
                            foreach ($contracts as $c): ?>
                                <option value="<?= Html::encode($c->id) ?>" 
                                        data-client-id="<?= Html::encode($c->client_id) ?>" 
                                        <?= ($selectedContractId == $c->id) ? 'selected' : '' ?>>
                                    <?= Html::encode($c->title) ?>
                                </option>
                            <?php endforeach; endif; ?>
                    </select>
                </div>
                <?php echo $form->field($model, 'details_description')->textarea(['rows' => 6]) ?>
                <?php //echo $form->field($model, 'client_id')->dropDownList(\yii\helpers\ArrayHelper::map(
                //$clients,                'id',                'title'            ), ['prompt' => 'Select Client']) ?>
       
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
use yii\helpers\Json;
use yii\helpers\Url;

$pmpiJson = Json::htmlEncode($pmpiOptions);
$clientJson = Json::htmlEncode($clientOptions);
$mapJson = Json::htmlEncode($contractClientMap);
$providerContractsUrl = Url::to(['get-provider-contracts']);

$js = <<<JS
window.expenseFormData = {
    opts: { pmpi: $pmpiJson, client: $clientJson },
    map: $mapJson,
    providerContractsUrl: '$providerContractsUrl'
};
JS;

$this->registerJs($js, \yii\web\View::POS_HEAD);
?>