<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DeveloperProgress $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Developer Progresses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="developer-progress-view">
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
        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'developer_id',
                    'issue_id',
                    'date',
                    'type',
                    'above_beyond_coding',
                    'superb_documentation',
                    'fail_to_communicate_understanding',
                    'fail_to_test_work',
                    'poor_error_handling',
                    'fail_to_update_status',
                    'delayed_rebase',
                    'excessive_time_spent',
                    'missing_work_log',
                    'grammatical_errors',
                    'total_score',
                    'status',
                    'privacy_level',
                    'created_at',
                    'import_key',
                    
                ],
            ]) ?>
        </div>
    </div>
</div>
