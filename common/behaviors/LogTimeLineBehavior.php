<?php

namespace common\behaviors;

use yii\db\ActiveRecord;
use yii\base\Behavior;
use Yii;

class LogTimeLineBehavior extends Behavior
{
    public $subject, $priority, $id, $status ;
    public $category, $event;
    public $titleAttribute;
    public function events()
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT  => 'afterSave',
            ActiveRecord::EVENT_AFTER_UPDATE  => 'afterSave',
        ];
    }

    public function afterSave($event)
    {  
        if ($event->name === ActiveRecord::EVENT_AFTER_INSERT) {
            $this->event = 'ticket-created';
        }    
        $flashMessage = $this->owner->{$this->titleAttribute} 
        ." in priority: ". $this->owner->priority ." by:".Yii::$app->user->username;
            $addToTimelineCommand = new \common\commands\AddToTimelineCommand([
                'category' => $this->category, 
                'parent_id' => Yii::$app->user->organization->id, 
                'event' => $this->event, 
                'data' => ['id'=>$this->owner->id, 'title'=>$this->owner->{$this->titleAttribute},
                'priority'=> $this->owner->priority, 'status'=> $this->owner->status,
                'content' =>$flashMessage, 'url'=>"/issuetracker/issue-tracker/view?id=".$this->owner->id]
            ]);
        Yii::$app->commandBus->handle($addToTimelineCommand);
        //  return parent::afterSave($event);
    }
}
?>