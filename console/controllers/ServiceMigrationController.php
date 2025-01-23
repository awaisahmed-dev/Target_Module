<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Expression;
use yii\helpers\Console;

/**
 * Copies new services from a source organization to a destination organization.
 */
class ServiceMigrationController extends Controller
{
    /**
     * Copy services with status=1 from the source organization to the destination organization.
     * 
     * @return int Exit code
     */
    public function actionCopy()
    {
        // Prompt for source organization ID
        $sourceOrganizationId = $this->prompt(
            "Enter the source organization ID:",
            [
                'required' => true,
                'validator' => function ($input) {
                    return is_numeric($input);
                },
                'error' => 'Organization ID must be a number.'
            ]
        );

        // Prompt for destination organization ID
        $destinationOrganizationId = $this->prompt(
            "Enter the destination organization ID:",
            [
                'required' => true,
                'validator' => function ($input) {
                    return is_numeric($input);
                },
                'error' => 'Organization ID must be a number.'
            ]
        );

        if ($sourceOrganizationId == $destinationOrganizationId) {
            $this->stderr("Error: Source and destination organization IDs must be different.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        // Start transaction
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Verify source organization exists
            $sourceExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $sourceOrganizationId])->queryScalar();

            if (!$sourceExists) {
                throw new \Exception("Source organization with ID {$sourceOrganizationId} does not exist");
            }

            // Verify destination organization exists
            $destinationExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $destinationOrganizationId])->queryScalar();

            if (!$destinationExists) {
                throw new \Exception("Destination organization with ID {$destinationOrganizationId} does not exist");
            }

            // Fetch active services from the source organization
            $services = Yii::$app->db->createCommand('
                SELECT * FROM service WHERE organization_id = :sourceId AND status = 1
            ', [':sourceId' => $sourceOrganizationId])->queryAll();

            if (empty($services)) {
                throw new \Exception("No active services found in source organization ID: {$sourceOrganizationId}");
            }

            $insertedCount = 0;
            $timestamp = new Expression('UNIX_TIMESTAMP()');

            foreach ($services as $service) {
                // Check if the service already exists in the destination organization
                $exists = Yii::$app->db->createCommand('
                    SELECT COUNT(*) FROM service 
                    WHERE organization_id = :destinationId 
                    AND name = :name 
                    
                    AND status = 1
                ', [
                    ':destinationId' => $destinationOrganizationId,
                    ':name' => $service['name'],
                    
                ])->queryScalar();

                if (!$exists) {
                    // Insert the service if it doesn't already exist in the destination organization
                    Yii::$app->db->createCommand()
                        ->insert('service', [
                            'organization_id' => $destinationOrganizationId,
                            'name' => $service['name'],
                            'category_id' => $service['category_id'],
                            'type_id' => $service['type_id'],
                            'details' => $service['details'], // Add details field
                            'basic_fee' => $service['basic_fee'], // Add basic fee
                            'status' => $service['status'],
                            'created_by' => $service['created_by'],
                            'updated_by' => 1, // Default user ID for update
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ])
                        ->execute();

                    $insertedCount++;
                }
            }

            $transaction->commit();

            $this->stdout(
                "Successfully copied {$insertedCount} new services from organization ID: {$sourceOrganizationId} to organization ID: {$destinationOrganizationId}\n",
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
