<?php

use yii\helpers\Html;
use yii\grid\GridView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\ClientSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Clinic Group/Clients';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Clinic Group/Clients', ['create'], ['class' => 'btn btn-success']) ?>
        </div>

        <div class="card-body p-0">
            <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    
            <?php echo GridView::widget([
                'layout' => "{items}\n{pager}",
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'id',
                    'title',
                    'phone',
                    'fax',
                    'city',
                    'postal_code',
                    'county',
                    'status:statuslabel',
                    'created_by:userlabel',
                    'created_at:date',
                    // 'per_hour_charge:currency',
                    // 'monthly_charge:currency',
                    // 'fix_charge:currency',
                    // 'per_pt:currency',
                    // 'website',
                    // 'address:ntext',
                    //'state',
                    // 'type',
                    // 'dmh_level',
                    // 'clinic_license',
                    // 'dea_status',
                    // 'schedule_II_IV',
                    // 'emr',
                    // 'emr_staff_id',
                    // 'camera_ext',
                    // 'polycom_ip_address',
                    // 'ma_user_id',
                    // 'client_user_id',
                     
                    
                    // 'updated_by',
                    
                    // 'updated_at',
                    // 'user_id',
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
