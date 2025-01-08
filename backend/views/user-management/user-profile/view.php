<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ListView;
use yii\jui\Accordion;
use yii\bootstrap\Tabs;
use webvimark\modules\UserManagement\models\UserProgress;
use yii\data\ActiveDataProvider;
use webvimark\modules\UserManagement\components\GhostHtml;
use webvimark\modules\UserManagement\UserManagementModule;

/* @var $this yii\web\View */
/* @var $model app\models\UserProfile */

$this->title = $model->full_name."'s Profile view";
$this->params['breadcrumbs'][] = ['label' => 'User Profiles',
    'url' => ['/user-management/user/index']];//'index'
$this->params['breadcrumbs'][] = $this->title;

 $userRole = $model->user->roles[0]->name;
?>
<div class="user-profile-view">

    <!-- <h1> <?= Html::encode($this->title) ?>'s Profile view</h1> -->
    
    <p>
    <?= GhostHtml::a(UserManagementModule::t('back', 'Update Profile'), ['/user-management/user-profile/update', 'user_id' => $model->user_id], ['class' => 'btn btn-sm btn-primary pull-right']) ?>
          <?php
              Html::a('Delete', ['delete', 'user_id' => $model->user_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]);  ?>
    </p>
    <!-- <div class=""> 
        <img src="<?= $model->avatar_base_url."/".$model->avatar_path;?>" width="250px">
    </div> -->
    <?php
   $detailView =  
    DetailView::widget([
        'model' => $model,
        'attributes' => [

//            'user_id',
//            'created_at',
//            'updated_at',
            'full_name',
            'user.username',
            'user.email',
            'phone',
            'cell_number',
            'fax',
            'work_at',
            [
                'attribute' => 'date_of_birth',
                'value' => $model->date_of_birth ? date('m/d/Y', strtotime($model->date_of_birth)) : null,
            ],
            
            'address:ntext',
            [
                'attribute' => 'state_id',
                'label' => 'State',
                'value' => function($model) {
                    return $model->state ? $model->state->state_name : 'Unknown State';
                },
            ],
            'emergency_contact:ntext',
            'email_alternate:email',
            'information:ntext',
            // 'updated_at:date',          
        ],
    ]);
   if($userRole != 'Instructor'){
       echo $detailView;
   }else{
//    print $model->user->id;
       $instProgress = UserProgress::findAll(['user_id'=>$model->user->id]);
       $dataProvider = new ActiveDataProvider([
            'query' => UserProgress::find()->where(['user_id'=>$model->user->id])->orderBy('type'),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
       
       
       echo Tabs::widget([
    'items' => [
        [
            'label' => 'Profile',
            'content' => $detailView,
            'active' => true
        ],
        [
            'label' => 'Progress',
            'content' => ListView::widget([
                'dataProvider' => $dataProvider,
                'options' => [
                    'tag' => 'div',
                    'class' => 'list-wrapper',
                    'id' => 'list-wrapper',
                ],
                'itemView' => '_list_item',    
//                'layout' => "{pager}\n{items}\n{summary}",
                'layout' => "{items}",
                ]),
//            'headerOptions' => [...], 
            'options' => ['id' => 'myveryownID'],
        ],
        
        [
            'label' => 'Dropdown',
            'visible'=>FALSE,
            'items' => [
                 [
                     'label' => 'DropdownA',
                     'content' => 'DropdownA, Anim pariatur cliche...',
                 ],
                 [
                     'label' => 'DropdownB',
                     'content' => 'DropdownB, Anim pariatur cliche...',
                 ],
                 [
                     'label' => 'External Link',
                     'url' => 'http://www.example.com',
                     'content' => 'DropdownA, Anim pariatur cliche...',
                 ],
            ],
        ],
        
        ],
    ]);
   }
?>

</div>
