<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 */

$this->title = 'Update Service Feedback: ' . ' ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Service Feedbacks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="service-feedback-update">

    <?php echo $this->render('_form', [
        'model' => $model,
        'providers' => $providers,
        'locations' => $locations,
    ]) ?>

</div>
