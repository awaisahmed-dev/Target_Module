<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 */

$this->title = 'Update Time Entry: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Time Entries', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="time-entry-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'contracts' => $contracts
    ]) ?>

</div>
