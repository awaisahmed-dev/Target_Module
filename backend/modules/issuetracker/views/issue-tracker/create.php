<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\issuetracker\models\IssueTracker $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Issue Tracker',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Issue Trackers'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="issue-tracker-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
