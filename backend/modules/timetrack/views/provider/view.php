<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Provider $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Providers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="provider-view">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php echo Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this item?',
                    'method' => 'post',
                ],
            ]) ?>

        <?php 
        echo $model->credentials
        ? Html::a( 'Credentials', 
        ['credentials/update', 'id' => $model->credentials[0]->id], ['class' => 'btn btn-success float-right ml-2'])
        :  Html::a( "Add Credentials", 
        ['credentials/create', 'provider_id' => $model->id], ['class' => 'btn btn-success float-right ml-2']) 
        ?>
        <?php echo Html::a('Update Profile', ['/user-management/user-profile/update', 'user_id' => $model->user_id], ['class' => 'btn btn-success float-right']) ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    'user.username',
                    'title',
                    'details:ntext',
                    'per_hour_fee:currency',
                    'per_occurence_initial_fee:currency',
                    'per_occurence_follow_up_fee:currency',
                    'np_supervision_fee:currency',
                    'per_day_fee:currency',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:date',
                    'updated_at:date',
                    
                ],
            ]) ?>
        </div>
        <?php if($model->credentials):?>
        <div class="card-body">
            <h2>Credentails</h2>
            <?php echo DetailView::widget([
                'model' => $model->credentials[0],
                'attributes' => [
                    // 'id',
                    // 'organization_id',
                    ['attribute' => 'provider_id', 'value' => function($model) { return $model->provider->title; }],
                    'medical_license',
                    'medical_license_expiration_date:date',
                    'medical_license_issuance_date:Date',
                    'dea_number',
                    'dea_expiration_date:date',
                    'malpractice_insurance',
                    'malpractice_expiration_date:date',
                    'credentialing',
                    'pave_username',
                    'pave_password',
                    
                ],
            ]) ?>
        </div>
        <?php endif;?>
    </div>
</div>
