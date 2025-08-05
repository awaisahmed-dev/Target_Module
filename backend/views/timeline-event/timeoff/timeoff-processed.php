<?php
/**
 * @author Eugene Terentev <eugene@terentev.net>
 * @var $model common\models\TimelineEvent
 */

 $thisData = $model->data; //json_decode($model->data)
?>
<div class="timeline-item">
    <span class="time text-white">
        <i class="fa fa-clock-o "></i>
        <?php echo Yii::$app->formatter->asRelativeTime($model->created_at) ?>
    </span>
    <h3 class="timeline-header bg-primary"><i class="fa fa-bell-slash"></i>
        <?php echo Yii::t('backend', 'You have '). $model->event ." in ". ucfirst($model->category) 
        .'#'.$thisData['id'].' with '. ($thisData['approved'] ==1 ? "Approved": "Pending"). " "
        .' and status '. Yii::$app->formatter->asStatuslabel(($thisData['status']))
        ?>
    </h3>

    <div class="timeline-body">
        <dl>
            <!-- <dt><?php echo Yii::t('backend', 'Application') ?>:</dt>
            <dd><?php echo $model->application ?></dd> 

            <dt><?php echo Yii::t('backend', 'Category') ?>:</dt>
            <dd><?php echo ucfirst($model->category) ?></dd>-->

            <dt><?php echo Yii::t('backend', 'Event') ?>:</dt>
            <dd><?php echo ucfirst($model->event) ?></dd>
            
            <dt><?php echo Yii::t('backend', 'Content') ?>:</dt>
            <dd><?php echo ucfirst($thisData['content']) ?> <a href="<?php echo $thisData['url']?>" class="btn btn-primary btn-sm">Check Now</a></dd>

            <dt><?php echo Yii::t('backend', 'Date') ?>:</dt>
            <dd><?php echo Yii::$app->formatter->asDatetime($model->created_at) ?></dd>
        </dl>
    </div>
</div>