<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\target\models\Target $model
 */

$this->title = 'Create Target';
$this->params['breadcrumbs'][] = ['label' => 'Targets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="target-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
