<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="service-feedback-search">

    <div id="collapseIssueSearch" class="collapse collapse show card card-body">
        
        <?php $form = ActiveForm::begin([ 
            'action' => ['index'], 
            'method' => 'get',
        ]); ?>

        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Filter Feedbacks</h1>
            </div>

            <div class="card-body">
                <div class="row">
                    <!-- Month Dropdown -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <?php echo Html::label("Month", null, ['class' => 'form-label']); ?>
                            <?php echo Html::dropDownList('_month', Yii::$app->request->get('_month') ?: date('m'), Yii::$app->params['_months'], [
                                'prompt' => 'Select Month',
                                'class' => 'form-control'
                            ]); ?>
                        </div>
                    </div>

                    <!-- Year Dropdown -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <?php echo Html::label("Year", null, ['class' => 'form-label']); ?>
                            <?php 
                                // Define the range of years
                                $years = range(2022, 2025);
                            ?>
                            <?php echo Html::dropDownList('_year', Yii::$app->request->get('_year') ? Yii::$app->request->get('_year') : date('Y'), array_combine($years, $years), [
                                'prompt' => 'Select Year',
                                'class' => 'form-control'
                            ]); ?>
                        </div>
                    </div>
                </div> <!-- End row -->

                <div class="form-group">
                    <?php echo Html::submitButton(Yii::t('backend', 'Filter'), ['class' => 'btn btn-primary']) ?>
                    <?php echo Html::a('Reset', ['index'], ['class' => 'btn btn-secondary']); ?>
                </div>
            </div> <!-- End card-body -->
        </div> <!-- End card -->

        <?php ActiveForm::end(); ?>

    </div> <!-- End collapse -->
</div> <!-- End service-feedback-search -->