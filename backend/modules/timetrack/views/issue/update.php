<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Issue $model
 */

$this->title = 'Update Issue: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Issues', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="issue-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
