<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Credentials $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Credentials'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Providers', 'url' => ['/time-track/provider/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="credentials-view">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php echo Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                    'method' => 'post',
                ],
            ]) ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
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
                    [
                        'attribute' => 'state_id',
                        'label' => 'State',
                        'value' => function($model) {
                            return $model->state ? $model->state->state_name : 'Unknown State';
                        },
                    ],
                    'status:statuslabel',
                    'created_by:userlabel',
                    'updated_by:userlabel',
                    'created_at:date',
                    'updated_at:date',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
