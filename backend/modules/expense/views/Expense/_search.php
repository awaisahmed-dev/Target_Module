<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\expense $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="expense-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php echo $form->field($model, 'id') ?>
    <?php echo $form->field($model, 'expense_report_by_user') ?>
    <?php echo $form->field($model, 'subject') ?>
    <?php echo $form->field($model, 'details_description') ?>
    <?php echo $form->field($model, 'type') ?>
    <?php // echo $form->field($model, 'client') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'date') ?>
    <?php // echo $form->field($model, 'total_amount') ?>
    <?php // echo $form->field($model, 'upload_receipt') ?>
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
