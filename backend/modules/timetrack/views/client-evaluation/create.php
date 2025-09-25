<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ClientEvaluation $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', [
    'modelClass' => 'Client Evaluation',
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Client Evaluations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="client-evaluation-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'clients' => $clients
    ]) ?>

</div>
