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
            <?php if (Yii::$app->user->role != "office-admin-scheduler" && Yii::$app->user->role != "operation-assistant-data-entry"  && Yii::$app->user->role != "finance-manager"  && Yii::$app->user->role != "provider"  && Yii::$app->user->role != "client" ): ?>
            <?= Html::a(Yii::t('backend', 'Delete'), ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                    'method' => 'post',
                ],
            ]) ?>
             <?php endif; ?>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    ['attribute' => 'organization.title',
                     'label' => 'Organization',
                     'format' => 'limittext',
                     'visible' => Yii::$app->user->organization->id == 15,

                    ],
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
                            $html .= "<tr><th>Date</th><th>Event Name</th><th>Priority</th><th>Status</th><th>Content</th><th>Action Performed By</th></tr>";
                    
                            foreach ($timelineEvents as $event) {
                                $data = $event->data; // Extract data for easy reference
                        
                                $html .= "<tr>";
                                $html .= "<td>" . Yii::$app->formatter->asDatetime($event->created_at) . "</td>";
                                $html .= "<td>" . Html::encode($event->getFullEventName() ?? 'N/A') . "</td>";
                                // Removed Title Column
                                $html .= "<td>" . Yii::$app->formatter->asPrioritylabel($data['priority'] ?? 'N/A') . "</td>";
                                $html .= "<td>" . Yii::$app->formatter->asIssuestatuslabel($data['status'] ?? 'N/A') . "</td>";
                                $html .= "<td>" . Html::encode($data['content'] ?? 'N/A') . "</td>";
                    
                                // Getting the action performed by user
                                $createdBy = $data['created_by'] ?? ($data['updated_by'] ?? null);
                    
                                if (!$createdBy && isset($data['content'])) {
                                    preg_match('/by:([\w@.]+)/', $data['content'], $matches);
                                    $createdBy = $matches[1] ?? 'N/A';
                                }
                    
                                $html .= "<td>" . Html::encode($createdBy) . "</td>";
                                $html .= "</tr>";
                            }
                    
                            $html .= "</table>";
                            return $html;
                        },
                        'visible' => Yii::$app->user->organization->id == 15
                    ],
                    
                ],
            ]) ?>
        </div>
    </div>
</div>