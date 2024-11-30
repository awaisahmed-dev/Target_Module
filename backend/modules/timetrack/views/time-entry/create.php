<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\TimeEntry $model
 */

$this->title = 'Create Time Entry';
$this->params['breadcrumbs'][] = ['label' => 'Time Entries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="time-entry-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'contracts' => $contracts,
        'locations' => $locations,
    ]) ?>

</div>
