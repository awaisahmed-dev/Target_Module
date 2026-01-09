<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DuePayments $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="due-payments-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Filter Payments</h1>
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

                    </div>
                </div> <!-- End row -->

                <div class="card-footer form-group">
                <?php echo Html::submitButton(Yii::t('backend', 'Filter'), ['class' => 'btn btn-primary', 'style' => 'margin-left: 15px;']) ?>
                <?php echo Html::a('Reset', ['index'], ['class' => 'btn btn-secondary']) ?>
            </div>

            </div> <!-- End card-body -->
        
    
    <?php ActiveForm::end(); ?>

</div>
