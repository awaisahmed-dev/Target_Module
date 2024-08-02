<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DeveloperProgress $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="developer-progress-form">
    <?php $form = ActiveForm::begin(); ?>
        <div class="card">
            <div class="card-body">
                <?php echo $form->errorSummary($model); ?>

                <?php echo $form->field($model, 'developer_id')->textInput() ?>
                <?php echo $form->field($model, 'issue_id')->textInput() ?>
                <?php echo $form->field($model, 'date')->textInput() ?>
                <?php echo $form->field($model, 'type')->textInput(['maxlength' => true]) ?>
                <?php echo $form->field($model, 'above_beyond_coding')->textInput() ?>
                <?php echo $form->field($model, 'superb_documentation')->textInput() ?>
                <?php echo $form->field($model, 'fail_to_communicate_understanding')->textInput() ?>
                <?php echo $form->field($model, 'fail_to_test_work')->textInput() ?>
                <?php echo $form->field($model, 'poor_error_handling')->textInput() ?>
                <?php echo $form->field($model, 'fail_to_update_status')->textInput() ?>
                <?php echo $form->field($model, 'delayed_rebase')->textInput() ?>
                <?php echo $form->field($model, 'excessive_time_spent')->textInput() ?>
                <?php echo $form->field($model, 'missing_work_log')->textInput() ?>
                <?php echo $form->field($model, 'grammatical_errors')->textInput() ?>
                <?php echo $form->field($model, 'total_score')->textInput() ?>
                <?php echo $form->field($model, 'status')->textInput() ?>
                <?php echo $form->field($model, 'privacy_level')->textInput() ?>
                <?php echo $form->field($model, 'created_at')->textInput() ?>
                <?php echo $form->field($model, 'import_key')->textInput(['maxlength' => true]) ?>
                
            </div>
            <div class="card-footer">
                <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
