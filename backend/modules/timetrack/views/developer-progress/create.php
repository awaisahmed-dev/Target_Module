<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\DeveloperProgress $model
 */

$this->title = 'Create Developer Progress';
$this->params['breadcrumbs'][] = ['label' => 'Developer Progresses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="developer-progress-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
