<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Contract $model
 */

$this->title = 'Update Contract: ' . ' ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Contracts', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="contract-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'services' => $services,
        'clients' => $clients,
        'providers' => $providers,
        'rateCards' => $rateCards,
        'types' => $types, 
        'currencies' => $currencies
    ]) ?>

</div>
