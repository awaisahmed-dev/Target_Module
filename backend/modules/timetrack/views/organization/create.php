<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Organization $model
 */

$this->title = 'Create Organization';
$this->params['breadcrumbs'][] = ['label' => 'Organizations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="organization-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
