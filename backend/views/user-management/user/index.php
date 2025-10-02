<?php

use webvimark\modules\UserManagement\components\GhostHtml;
use webvimark\modules\UserManagement\models\rbacDB\Role;
use webvimark\modules\UserManagement\models\User;
use backend\modules\UserManagement\models\UserProfile;
use webvimark\modules\UserManagement\UserManagementModule;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\widgets\Pjax;
use webvimark\extensions\GridBulkActions\GridBulkActions;
use webvimark\extensions\GridPageSize\GridPageSize;
use yii\grid\GridView;




/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var webvimark\modules\UserManagement\models\search\UserSearch $searchModel
 */

$this->title = UserManagementModule::t('back', 'Users');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">
    <div class="card">
        <div class="card-header">
            <div class="row">
				<div class="col-sm-6">
					<p>
						<?= GhostHtml::a(
							'<span class="glyphicon glyphicon-plus-sign"></span> ' . UserManagementModule::t('back', 'Create'),
							['/user-management/user/create'],
							['class' => 'btn btn-success']
						) ?>
					</p>
				</div>

				<div class="col-sm-6 text-right">
					<?= GridPageSize::widget(['pjaxId'=>'user-grid-pjax']) ?>
				</div>
			</div>
        </div>
		<?php Pjax::begin([
				'id'=>'user-grid-pjax',
			]) ?>

        <div class="card-body p-0">
            <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
							
            <?php echo GridView::widget([
                
                'options' => [
                    'class' => ['gridview', 'table-responsive'],
                ],
                'tableOptions' => [
                    'class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0'],
                ],
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
				'layout'=>'{items}<div class="row"><div class="col-sm-8">{pager}{summary}</div><div class="col-sm-4 text-right">'.GridBulkActions::widget([
						'gridId'=>'user-grid',
						'actions'=>[
							Url::to(['bulk-activate', 'attribute'=>'status'])=>GridBulkActions::t('app', 'Activate'),
							Url::to(['bulk-deactivate', 'attribute'=>'status'])=>GridBulkActions::t('app', 'Deactivate'),
							'----'=>[
								Url::to(['bulk-delete'])=>GridBulkActions::t('app', 'Delete'),
							],
						],
					]).'</div></div>',
                'columns' => [
					['class' => 'yii\grid\SerialColumn', 'options'=>['style'=>'width:10px'] ],

					[
						'class'=>'webvimark\components\StatusColumn',
						'attribute'=>'superadmin',
						'visible'=>Yii::$app->user->isSuperadmin,
					],

					[
						'attribute'=>'user_profile.full_name',
						'filter'=>Html::activeInput('text', $searchModel, 'profile_full_name', ['class'=>'form-control']),
						'label'=>UserManagementModule::t('back', 'Full Name'),
						'value'=>function(User $model){
								return Html::a(UserProfile::findOne($model->id)->full_name,['view', 'id'=>$model->id],['data-pjax'=>0]);
							},
						'format'=>'raw',
					],
					[
						'attribute'=>'username',
						'value'=>function(User $model){
								return Html::a($model->username,['view', 'id'=>$model->id],['data-pjax'=>0]);
							},
						'format'=>'raw',
					],
					// [
					// 	'attribute'=>'email',
					// 	'format'=>'raw',
					// 	'visible'=>User::hasPermission('viewUserEmail'),
					// 	'contentOptions'=>['style'=>'width:20px;'],
					// ],
					// [
					// 	'class'=>'webvimark\components\StatusColumn',
					// 	'attribute'=>'email_confirmed',
					// 	'visible'=>User::hasPermission('viewUserEmail'),
					// ],
					[
						'attribute'=>'gridRoleSearch',
						'filter'=>ArrayHelper::map(Role::getAvailableRoles(Yii::$app->user->isSuperAdmin or Yii::$app->user->role =='trackAdmin'),'name', 'description'),
						'value'=>function(User $model){
								return implode(', ', ArrayHelper::map($model->roles, 'name', 'description'));
							},
						'format'=>'raw',
						'visible'=>User::hasPermission('viewUserRoles'),
					],
					[
						'attribute'=>'registration_ip',
						'value'=>function(User $model){
								return Html::a($model->registration_ip, "http://ipinfo.io/" . $model->registration_ip, ["target"=>"_blank"]);
							},
						'format'=>'raw',
						'visible'=>User::hasPermission('viewRegistrationIp'),
					],
					// [
					// 	'value'=>function(User $model){
					// 			return GhostHtml::a(
					// 				UserManagementModule::t('back', 'Roles and permissions'),
					// 				['/user-management/user-permission/set', 'id'=>$model->id],
					// 				['class'=>'btn btn-sm btn-primary', 'data-pjax'=>0]);
					// 		},
					// 	'format'=>'raw',
					// 	'visible'=>User::canRoute('/user-management/user-permission/set'),
					// 	'options'=>[
					// 		'width'=>'10px',
					// 	],
					// ],
					[
						'value'=>function(User $model){
								return GhostHtml::a(
									UserManagementModule::t('back', 'Profile'),
									['/user-management/user-profile/load', 'userid'=>$model->id],
									['class'=>'btn btn-sm btn-default', 'data-pjax'=>0]);
							},
						'format'=>'raw',
						'options'=>[
							'width'=>'10px',
						],
					],                        
					[
						'value'=>function(User $model){
								return GhostHtml::a(
									UserManagementModule::t('back', 'Change password'),
									['change-password', 'id'=>$model->id],
									['class'=>'btn btn-sm btn-default', 'data-pjax'=>0]);
							},
						'format'=>'raw',
						'options'=>[
							'width'=>'10px',
						],
					],
					[
						'class'=>'webvimark\components\StatusColumn',
						'attribute'=>'status',
						'optionsArray'=>[
							[User::STATUS_ACTIVE, UserManagementModule::t('back', 'Active'), 'success'],
							[User::STATUS_INACTIVE, UserManagementModule::t('back', 'Inactive'), 'warning'],
							[User::STATUS_BANNED, UserManagementModule::t('back', 'Banned'), 'danger'],
						],
					],
					['class' => 'yii\grid\CheckboxColumn', 'options'=>['style'=>'width:10px'] ],
					[	'format'=>'raw',
						'visible'=>Yii::$app->user->isSuperadmin or Yii::$app->user->role =='trackAdmin'  or Yii::$app->user->can('change-2-user'),
						'value'=>function($model){
						return $model->roles[0]->name == 'trackAdmin' ? '' : Html::a('<span class="fa fa-user"></span>', '/user-management/user/change-to-user?uuid='.$model->id, ['class'=>'btn btn-default btn-xs', 'title'=>UserManagementModule::t('back', 'Login as user'), 'data-pjax'=>0]);
					}],
					// 'updated_at:date',
					['attribute'=>'updated_at', 'value' => function(User $model){return Yii::$app->formatter->asDate($model->updated_at);}, 'format' => 'raw', 'options'=>['style'=>' text-align:center;']],
					[
						'class' => 'yii\grid\ActionColumn',
						'contentOptions'=>['style'=>'width:70px; text-align:center;'],
					],
				],
            ]); ?>
			
    
        </div><?php Pjax::end() ?>
        
    </div>

</div>
