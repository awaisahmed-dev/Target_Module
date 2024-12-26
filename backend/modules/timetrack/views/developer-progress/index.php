<?php

use yii\helpers\Html;
use yii\grid\GridView;

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\search\DeveloperProgressSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 */

$this->title = 'Developer Progresses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="developer-progress-index">
    <div class="card">
        <div class="card-header">
            <?php echo Html::a('Create Developer Progress', ['create'], ['class' => 'btn btn-success']) ?>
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
                    'developer_id',
                    'issue_id',
                    'date',
                    'type',
                    // 'above_beyond_coding',
                    // 'superb_documentation',
                    // 'fail_to_communicate_understanding',
                    // 'fail_to_test_work',
                    // 'poor_error_handling',
                    // 'fail_to_update_status',
                    // 'delayed_rebase',
                    // 'excessive_time_spent',
                    // 'missing_work_log',
                    // 'grammatical_errors',
                    // 'total_score',
                    // 'status',
                    // 'privacy_level',
                    // 'created_at',
                    // 'import_key',
                    
                    ['class' => \common\widgets\ActionColumn::class],
                ],
            ]); ?>
    
        </div>
        <div class="card-footer">
            <?php echo getDataProviderSummary($dataProvider) ?>
        </div>
    </div>

</div>
