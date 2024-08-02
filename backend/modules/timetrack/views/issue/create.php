<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Issue $model
 */

$this->title = 'Create Issue';
$this->params['breadcrumbs'][] = ['label' => 'Issues', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="issue-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
