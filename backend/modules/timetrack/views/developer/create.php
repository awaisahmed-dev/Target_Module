<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Developer $model
 */

$this->title = 'Create Developer';
$this->params['breadcrumbs'][] = ['label' => 'Developers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="developer-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
