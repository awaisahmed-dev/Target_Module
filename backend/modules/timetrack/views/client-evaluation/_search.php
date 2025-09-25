<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ClientEvaluation $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="client-evaluation-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'organization_id') ?>
    <?php echo $form->field($model, 'client_id') ?>
    <?php echo $form->field($model, 'new_eval_time') ?>
    <?php echo $form->field($model, 'follow_up_time') ?>
    <?php // echo $form->field($model, 'hours_standard') ?>
    <?php // echo $form->field($model, 'max_evals') ?>
    <?php // echo $form->field($model, 'max_folllow_up') ?>
    <?php // echo $form->field($model, 'type') ?>
    <?php // echo $form->field($model, 'details') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton(Yii::t('backend', 'Reset'), ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
