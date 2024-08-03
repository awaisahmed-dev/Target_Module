<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Organization $model
 */

$this->title = 'Update Organization: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Organizations', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="organization-update">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
