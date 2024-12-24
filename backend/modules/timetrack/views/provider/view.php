<?php

use yii\helpers\Html;
use backend\modules\UserManagement\models\UserProfile;
use yii\widgets\DetailView;
use yii\bootstrap4\Tabs;
use app\models\State;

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

        
        <div class="btn-group float-right ml-2">
            <button type="button" class="btn btn-primary dropdown-toggle float-right" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Credentials
            </button>
            <div class="dropdown-menu">
                <?php if(is_array($model->credentials)):
                    foreach($model->credentials as $credential):
                    ?>
                <?php echo Html::a( $credential->state ."/". $credential->medical_license, 
                ['credentials/view', 'id' => $credential->id], ['class' => 'dropdown-item']) ?>
                    
                <?php endforeach; endif;?>    
                <div class="dropdown-divider"></div>
               <?php echo Html::a( "<i class='fas fa-plus'></i> Credentials", 
        ['credentials/create', 'provider_id' => $model->id], ['class' => 'btn btn-success  ml-2']) ; ?>
            </div>
        </div>
        <?php echo Html::a('Update Profile', ['/user-management/user-profile/update', 'user_id' => $model->user_id], ['class' => 'btn btn-primary float-right']) ?>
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
                    [
                        'attribute' => 'supervisor.title',
                        'label' => 'Supervised By',  // Custom label
                        
                    ],
                    [
                        'label' => 'Subordinates',
                        'value' => function($model) {
                            return implode(', ', $model->getSubordinateLinks());
                        },
                        'format' => 'raw',
                    ],
                    'per_hour_fee:currency',
                    'per_occurence_initial_fee:currency',
                    'per_occurence_follow_up_fee:currency',
                    'np_supervision_fee:currency',
                    'student_supervision_wk:currency',
                    'per_day_fee:currency',
                    
                    'in_person:currency',
                    
                    [
                        'attribute' => 'state_id',
                        'label' => 'State',
                        'value' => function($model) {
                            return $model->state ? $model->state->state_name : 'Unknown State';
                        },
                    ],
                    ['attribute'=> 'user.profile.cell_number', 'label'=>'Cell Number'],
                    ['attribute'=> 'user.profile.address', 'label'=>'Address'],
                    
                    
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
            <?php $tabItems= []; ?>
            <?php foreach($model->credentials as $index=> $credential):
                
               $tabItems[$index] = [
                  'label' => (isset(State::getStateList()[$credential->state]) ? State::getStateList()[$credential->state] : 'Unknown State') . "/" . $credential->medical_license,

                    'content' =>  DetailView::widget([
                        'model' => $credential,
                        'attributes' => [
                            // 'id',
                            // 'organization_id',
                            ['attribute' => 'state', 
    'value' => function($model) use ($credential) { 
        // Get the list of states
        $stateList = State::getStateList(); 
        // Return the state name based on the state_id
        return isset($stateList[$model->state]) ? 
            $stateList[$model->state] . Html::a("<i class='fas fa-pencil'></i> Update Credential", 
            ['credentials/update', 'id' => $credential->id], ['class' => 'btn btn-primary float-right ml-2']) 
            : 'Unknown State'; 
    }, 
    'format' => 'raw'
],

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
                            'status:statuslabel',
                            
                        ],
                    ]),
                    'options' => ['id' => "cred-".$credential->id],
                    // 'active' => true
                ];

                endforeach;
            ?>
            <?php echo Html::a( "<i class='fas fa-plus'></i> Credentials", 
        ['credentials/create', 'provider_id' => $model->id], ['class' => 'btn btn-success float-right ml-2']) ; ?>
        <?php    echo Tabs::widget(['items' => $tabItems])  ?>
            </div>

            <?php endif;?>
</div>
