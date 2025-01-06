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
                <h1 class="card-title">Filter Feedback</h1>
            </div>

            <div class="card-body">
                <div class="row">
                    <!-- Month Dropdown -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <?php echo Html::label("Month", null, ['class' => 'form-label']); ?>
                            <?php echo Html::dropDownList('_month', Yii::$app->request->get('_month') ?: date('m'), Yii::$app->params['_months'], [
                                'prompt' => 'Select Month',
                                'class' => 'form-control'
                            ]); ?>
                        </div>
                    </div>

                    <!-- Status Dropdown -->
                    <div class="col-md-4">
                        <?php echo $form->field($model, 'status')->dropDownList(
                            [
                                0 => 'Pending',
                                1 => 'Active',
                                2 => 'Inactive',
                            ],
                            [
                                'prompt' => 'Select Status',
                                'class' => 'form-control'
                            ]
                        )->label("Status", ['class' => 'form-label']); ?>
                    </div>
                </div>
            

    
    <?php // echo $form->field($model, 'date_created') ?>
    <?php // echo $form->field($model, 'date_requested_by') ?>
    <?php // echo $form->field($model, 'assigned_to') ?>
    <?php // echo $form->field($model, 'resolution') ?>
    <?php // echo $form->field($model, 'testing_steps') ?>


    <div class="form-group">
        <?php echo Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton(Yii::t('backend', 'Reset'), ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    </div>


</div>
