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
            105 => 'Developer Q/A',
            106 => 'Failed Q/A',
            05 => 'Ready for Testing',
            06 => 'Fixed or Completed',
            07 => 'Not Required/Out Of Scope',
        ];
    }
    public static function getIssueTypeOptions(): array
    {
        
        return [
            0 => 'Issue',
            1 => 'Question',
            2 => 'Enhancement',
            
        ];
    }
}