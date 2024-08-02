<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Developer $model
 */

$this->title = 'Update Developer: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Developers', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="developer-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
