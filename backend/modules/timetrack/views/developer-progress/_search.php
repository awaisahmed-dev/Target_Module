<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DeveloperProgress $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="developer-progress-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'developer_id') ?>
    <?php echo $form->field($model, 'issue_id') ?>
    <?php echo $form->field($model, 'date') ?>
    <?php echo $form->field($model, 'type') ?>
    <?php // echo $form->field($model, 'above_beyond_coding') ?>
    <?php // echo $form->field($model, 'superb_documentation') ?>
    <?php // echo $form->field($model, 'fail_to_communicate_understanding') ?>
    <?php // echo $form->field($model, 'fail_to_test_work') ?>
    <?php // echo $form->field($model, 'poor_error_handling') ?>
    <?php // echo $form->field($model, 'fail_to_update_status') ?>
    <?php // echo $form->field($model, 'delayed_rebase') ?>
    <?php // echo $form->field($model, 'excessive_time_spent') ?>
    <?php // echo $form->field($model, 'missing_work_log') ?>
    <?php // echo $form->field($model, 'grammatical_errors') ?>
    <?php // echo $form->field($model, 'total_score') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'privacy_level') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'import_key') ?>

    <div class="form-group">
        <?php echo Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
