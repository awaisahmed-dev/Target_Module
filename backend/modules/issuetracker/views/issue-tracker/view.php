<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\IssueTracker $model
 */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Issue Trackers'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="issue-tracker-view">
    <div class="card">
        <div class="card-header">
            <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                    'method' => 'post',
                ],
            ]) ?>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'logged_by:userlabel',
                    'subject',
                    'details:html',
                    'related_to',
                    'type:issuetypelabel',
                    'priority:prioritylabel',
                    'status:issuestatuslabel',
                    'date_created:date',
                    'date_requested_by:date',
                    'assigned_to',
                    'resolution:ntext',
                    'testing_steps:ntext',
                    'created_by:userlabel',
                    'created_at:date',
                    'updated_by:userlabel',
                    'updated_at:date',

                    [
                        'label' => 'Timeline Events',
                        'format' => 'raw',
                        'value' => function ($model) use ($timelineEvents) {
                            if (empty($timelineEvents)) {
                                return "<span style='color: red;'>No Timeline Events</span>";
                            }

                            $html = "<table class='table table-bordered'>";
                            $html .= "<tr><th>Date</th><th>Event Name</th><th>Title</th><th>Priority</th><th>Status</th><th>Content</th><th>Action</th></tr>";  // Removed 'Description' column

                            foreach ($timelineEvents as $event) {
                                $html .= "<tr>";
                                $html .= "<td>" . Yii::$app->formatter->asDatetime($event->created_at) . "</td>";
                                $html .= "<td>" . Html::encode($event->getFullEventName() ?? 'N/A') . "</td>";  // Event Name
                                $html .= "<td>" . Html::encode($event->data['title'] ?? 'N/A') . "</td>";
                                $html .= "<td>" . Html::encode($event->data['priority'] ?? 'N/A') . "</td>";
                                $html .= "<td>" . Html::encode($event->data['status'] ?? 'N/A') . "</td>";
                                $html .= "<td>" . Html::encode($event->data['content'] ?? 'N/A') . "</td>";
                                $html .= "<td><a href='" . Html::encode($event->data['url'] ?? '#') . "' class='btn btn-info btn-sm'>View</a></td>";
                                $html .= "</tr>";
                            }

                            $html .= "</table>";
                            return $html;
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
