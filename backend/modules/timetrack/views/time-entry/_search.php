<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\ArrayHelper;
use backend\modules\timetrack\models\Provider;
use backend\modules\timetrack\models\Client;
/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 * @var yii\bootstrap4\ActiveForm $form
 */
?>

<div class="time-entry-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>
    

    <div class="card" >
    <div class="card-header">
        <h1 class="card-title"> Select to filter time entries</h1>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">        
            <?php echo  Html::label("Month"); ?>
            <?php echo Html::dropDownList('_month', Yii::$app->request->get('_month')? Yii::$app->request->get('_month'):date('m'), Yii::$app->params['_months'],
                            ['prompt' => 'Select Months', 'class' => 'form-control', 'id' => '_month']) ?>                
            </div>
            <div class="col-md-6">
            <?php echo Html::label("Year"); ?>
            <?php echo Html::dropDownList('_year', Yii::$app->request->get('_year')?Yii::$app->request->get('_year'):date('Y') , Yii::$app->params['_years'],
                            ['prompt' => 'Select Year', 'class' => 'form-control', 'id' => '_year']) ?>                
            </div>
        </div>
        <?php if(Yii::$app->user->role != "client" and Yii::$app->user->role != "provider"):?>
        <div class="row">
            <div class="col-md-6">        
            <?php echo $form->field($model, 'provider_id')
                ->dropdownList(ArrayHelper::map(Provider::find()->orderBy(['title' => SORT_ASC])->active()->all(), 'id', 'title'),
                    ['prompt' => 'Select Provider', 'id' => 'provider'])?>
                        
            </div>
            <div class="col-md-6">
            <?php echo $form->field($model, 'client_id')
                ->dropdownList(ArrayHelper::map(Client::find()->orderBy(['title' => SORT_ASC])->all(), 'id', 'title'),
                    ['prompt' => 'Select Client', 'id' => 'client'])?>               
            </div>
        </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-12">
                <?php asort(Yii::$app->params['time-entry-types']);echo $form->field($model, 'type')->dropdownList(Yii::$app->params['time-entry-types'],['prompt' => 'Select Type']) ?>
            </div>
        </div>
    </div>

    <?php //echo $form->field($model, 'id') ?>
    <?php //echo $form->field($model, 'organization_id') ?>
    <?php //echo $form->field($model, 'provider_id') ?>
    <?php //echo $form->field($model, 'client_id') ?>
    <?php //echo $form->field($model, 'title') ?>
    <?php // echo $form->field($model, 'details') ?>
    <?php // echo $form->field($model, 'contract_id') ?>
    <?php // echo $form->field($model, 'provider_fee') ?>
    <?php // echo $form->field($model, 'client_charge') ?>
    <?php // echo $form->field($model, 'start_time') ?>
    <?php // echo $form->field($model, 'end_time') ?>
    <?php // echo $form->field($model, 'count') ?>
    <?php // echo $form->field($model, 'is_locked') ?>
    <?php // echo $form->field($model, 'status') ?>
    <?php // echo $form->field($model, 'created_by') ?>
    <?php // echo $form->field($model, 'updated_by') ?>
    <?php // echo $form->field($model, 'created_at') ?>
    <?php // echo $form->field($model, 'updated_at') ?>
    </div>
    <div class="card-footer form-group">
        <?php echo Html::submitButton('Filter', ['class' => 'btn btn-primary']) ?>
        <?php echo Html::resetButton('Reset', ['class' => 'btn btn-secondary']) ?>
        <div class="recent_searches dropdown float-left ml-1 mr-2">
                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-clock"></i> Recent Searches 
                </button>
                <div class="dropdown-menu" id="recentSearches">
                    <a href="null"class="dropdown-item grid-print" data= '<?php echo GuzzleHttp\json_encode(array('grid_name'=>'time-entry-grid', 'hide_col' => '100', 'printType'=>'all', 
                    'sub_title'=>'Time Entries List','logo_image' => Yii::$app->user->organization->id, 'main_title' => Yii::$app->user->organization->title)) ?>' >All</a>
                </div>
            </div>
    </div>

    <?php ActiveForm::end(); ?>
    
</div>
