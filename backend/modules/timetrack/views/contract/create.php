<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\Contract $model
 */

$this->title = 'Create Contract';
$this->params['breadcrumbs'][] = ['label' => 'Contracts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contract-create">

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
