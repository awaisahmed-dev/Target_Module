<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\IssueTracker $model
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Issue Tracker',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Issue Trackers'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="issue-tracker-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
