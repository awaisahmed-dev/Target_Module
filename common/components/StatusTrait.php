<?php
namespace common\components;

trait StatusTrait
{
    

    public static function getStatusOptions(): array
    {
        
        return [
            01 => 'New',
            02 => 'Hold-Future Fix',
            03 => 'Need More Details',
            04 => 'In Progress',
            05 => 'Ready for Testing',
            06 => 'Fixed or Completed',
        ];
    }
}