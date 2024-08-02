<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DeveloperProgress $model
 */

$this->title = 'Update Developer Progress: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Developer Progresses', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="developer-progress-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
