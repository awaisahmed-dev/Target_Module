<?php
namespace common\components;

trait StatusTrait
{
    

    public static function getStatusOptions(): array
    {
        
        return [
            // '' =>  'Select Status', 
            01 => 'New',
            03 => 'Need More Details',           
            02 => 'Hold-Future Fix',
            11 => 'Design Review',
            15 => 'POC - Review',
            12 => 'Development Queue',
            04 => 'In Progress',
            105 => 'Developer QA',
            106 => 'Failed QA',
            05 => 'Ready for Testing',
            51 => 'Testing Complete',
            06 => 'Fixed or Completed',
            07 => 'Not Required/Out Of Scope',
        ];
    }
    public static function getContractStatusOptions(): array
    {
        
        return [ 
            0 => 'Inactive',
            1 => 'Active',
           
        ];
    }
    public static function getIssueTypeOptions(): array
    {
        
        return [
            '' =>  'Select Type', 
            0 => 'Issue',
            1 => 'Question',
            2 => 'Enhancement',
            
        ];
    }
}