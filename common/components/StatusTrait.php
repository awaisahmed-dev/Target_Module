<?php
namespace common\components;

trait StatusTrait
{
    

    public static function getStatusOptions(): array
    {
        
        return [
            'New' => 'New',
            'Hold-Future Fix' => 'Hold-Future Fix',
            'Need More Details' => 'Need More Details',
            'In Progress' => 'In Progress',
            'Ready for Testing' => 'Ready for Testing',
            'Fixed or Completed' => 'Fixed or Completed',
        ];
    }
}