<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\expense\models\Expense $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="expense-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <div class="card">
            <div class="card-header">
                <h1 class="card-title">Filter Expenses</h1>
            </div>

            <div class="card-body">
                <div class="row">
                   <!-- Month Dropdown -->
            <div class="col-md-6">
                <div class="form-group">
                    <?php echo Html::label("Month", null, ['class' => 'form-label']); ?>
                    <?php echo Html::dropDownList('_month', Yii::$app->request->get('_month'), Yii::$app->params['_months'], [
                        'prompt' => 'Select Month',
                        'class' => 'form-control',
                        'id' => 'month'
                    ]); ?>
                </div>
            </div>

            <!-- Year Dropdown -->
            <div class="col-md-6">
                <div class="form-group">
                    <?php echo Html::label("Year", null, ['class' => 'form-label']); ?>
                    <?php 
                        $selectedYear = Yii::$app->request->get('_year');
                        $years = range( date('Y'), 2024);
                    ?>
                    <?php echo Html::dropDownList('_year', $selectedYear ?: '', array_combine($years, $years), [
                        'prompt' => 'Select Year',
                        'class' => 'form-control',
                        'id' => 'year'
                    ]); ?>
                </div>
            </div>

                </div> <!-- End row -->

            </div> <!-- End card-body -->

            <div class="card-footer form-group">
                <?php echo Html::submitButton(Yii::t('backend', 'Filter'), ['class' => 'btn btn-primary']) ?>
                <?php echo Html::a('Reset', ['index'], ['class' => 'btn btn-secondary']) ?>
            </div>
    </div> <!-- End card -->

    <?php // echo $form->field($model, 'id') ?>
    <?php // echo $form->field($model, 'expense_report_by_user') ?>
    <?php // echo $form->field($model, 'subject') ?>
    <?php // echo $form->field($model, 'details_description') ?>
    <?php // echo $form->field($model, 'type') ?>
    <?php // echo $form->field($model, 'client') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'date') ?>
    <?php // echo $form->field($model, 'total_amount') ?>
    <?php // echo $form->field($model, 'upload_receipt') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>

    <?php ActiveForm::end(); ?>

</div>
