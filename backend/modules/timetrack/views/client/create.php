<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Client $model
 */

$this->title = 'Create Clinic/Client';
$this->params['breadcrumbs'][] = ['label' => 'Clinics/Clients', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-create">

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
