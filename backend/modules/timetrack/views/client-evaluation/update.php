<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ClientEvaluation $model
 */

$this->title = Yii::t('backend', 'Update {modelClass}: ', [
    'modelClass' => 'Client Evaluation',
]) . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Client Evaluations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="client-evaluation-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'clients' => $clients
    ]) ?>

</div>
