<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\target\models\Target $model
 */

$this->title = 'Update Target: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Targets', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="target-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
