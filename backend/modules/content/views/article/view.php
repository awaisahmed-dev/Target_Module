<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use webvimark\modules\UserManagement\components\GhostHtml;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeOff $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' =>  Yii::t('backend', 'Articles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="time-off-view">
    <div class="card">
        <div class="card-header">
        <?php if (Yii::$app->user->role != "client"): ?>
            <?php echo GhostHtml::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    // 'id',
                    // 'organization_id',
                   [ 'attribute'=> 'category_id', 'value' => function($model) { return $model->category->title; }],
                    'title',
                    'body:html',
                    'published_at:date',
                    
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
