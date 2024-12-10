<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\State;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Client $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Clinic Group/Clients', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-view">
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

            <?php echo Html::a('Add Location', ['/general-options/location/create'], ['class' => 'btn btn-success float-right']) ?>
        </div>
        <div class="card-body">
        


            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    // 'organization_id',
                    'title',
                    'details:ntext',
                    'per_hour_charge:currency',
                    'monthly_charge:currency',
                    'fix_charge:currency',
                    'per_pt:currency',
                    'phone',
                    'fax',
                    'address:ntext',
                    'city',
                    [
                        'attribute' => 'state_id',
                        'label' => 'State',
                        'value' => function($model) {
                            // Direct database query as a fallback
                            if ($model->state_id) {
                                $state = State::findOne($model->state_id);
                                return $state ? $state->state_name : 'Not Found';
                            }
                            return 'No State Selected';
                        },
                    ],
                    'postal_code',
                    'county',
                    'website:url',
                    

                    
                    'type',
                    'dmh_level',
                    'clinic_license',
                    'dea_status',
                    'schedule_II_IV',
                    'emr',
                    'emr_staff_id',
                    'camera_ext',
                    'polycom_ip_address',
                    'ma_user_id:userlabel',
                    'client_user_id:userlabel',
                    // 'user_id',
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
