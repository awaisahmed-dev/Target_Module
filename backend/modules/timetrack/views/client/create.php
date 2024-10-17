<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Clinic Group $model
 */

$this->title = 'Create Clinic Group/Clients';
$this->params['breadcrumbs'][] = ['label' => 'Clinic Group/Clients', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
