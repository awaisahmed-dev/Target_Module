<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Expression;
use yii\helpers\Console;

/**
 * Migrates categories from one organization to another
 */
class CategoryMigrationController extends Controller
{
    /**
     * Move categories with status=1 from one organization to another
     * @return int Exit code
     */
    public function actionMove()
    {
        // Ask for the source organization ID
        $fromOrganizationId = $this->prompt(
            "Enter the source organization ID:",
            [
                'required' => true,
                'validator' => function ($input) {
                    return is_numeric($input);
                },
                'error' => 'Organization ID must be a number.'
            ]
        );

        // Ask for the target organization ID
        $toOrganizationId = $this->prompt(
            "Enter the target organization ID:",
            [
                'required' => true,
                'validator' => function ($input) {
                    return is_numeric($input);
                },
                'error' => 'Organization ID must be a number.'
            ]
        );

        // Validate inputs
        if ($fromOrganizationId == $toOrganizationId) {
            $this->stderr("Error: Source and target organization IDs must be different.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        // Start transaction
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Verify source organization exists
            $fromExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $fromOrganizationId])->queryScalar();

            if (!$fromExists) {
                throw new \Exception("Source organization with ID {$fromOrganizationId} does not exist");
            }

            // Verify target organization exists
            $toExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $toOrganizationId])->queryScalar();

            if (!$toExists) {
                throw new \Exception("Target organization with ID {$toOrganizationId} does not exist");
            }

            
            $updated = Yii::$app->db->createCommand()
                ->update('category', [
                    'organization_id' => $toOrganizationId,
                    'updated_at' => new Expression('UNIX_TIMESTAMP()'),
                    'updated_by' => 1  // Set appropriate default user ID
                ], [
                    'status' => 1,
                    'organization_id' => $fromOrganizationId,
                ])
                ->execute();

            $transaction->commit();

            $this->stdout(
                "Successfully moved {$updated} categories from organization ID: {$fromOrganizationId} to organization ID: {$toOrganizationId}\n", 
                Console::FG_GREEN
            );

            return ExitCode::OK;

        } catch (\Exception $e) {
            $transaction->rollBack();
            $this->stderr("Error: " . $e->getMessage() . "\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }
}
