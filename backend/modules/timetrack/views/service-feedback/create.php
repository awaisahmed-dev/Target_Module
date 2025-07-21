<?php

/**
 * @var yii\web\View $this
 * @var backend\modules\timetrack\models\ServiceFeedback $model
 */

$this->title = 'Create Service Feedback';
$this->params['breadcrumbs'][] = ['label' => 'Service Feedbacks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="service-feedback-create">

    <?php echo $this->render('_form', [
        'model' => $model,
        'providers' => $providers,
        'locations' => $locations,
    ]) ?>

</div>
