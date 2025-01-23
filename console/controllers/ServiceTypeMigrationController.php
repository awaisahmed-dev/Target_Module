<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Expression;
use yii\helpers\Console;

/**
 * Copies new service types from a source organization to a destination organization.
 */
class ServiceTypeMigrationController extends Controller
{
    /**
     * Copy service types with status=1 from the source organization to the target organization.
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

            // Fetch active service types from the source organization
            $serviceTypes = Yii::$app->db->createCommand('
                SELECT * FROM service_type WHERE organization_id = :sourceId AND status = 1
            ', [':sourceId' => $sourceOrganizationId])->queryAll();

            if (empty($serviceTypes)) {
                throw new \Exception("No active service types found in source organization ID: {$sourceOrganizationId}");
            }

            $insertedCount = 0;
            $timestamp = new Expression('UNIX_TIMESTAMP()');

            foreach ($serviceTypes as $serviceType) {
                // Check if the service type already exists in the destination organization
                $exists = Yii::$app->db->createCommand('
                    SELECT COUNT(*) FROM service_type 
                    WHERE organization_id = :destinationId 
                    AND name = :name 
                    AND status = 1
                ', [
                    ':destinationId' => $destinationOrganizationId,
                    ':name' => $serviceType['name']
                ])->queryScalar();

                if (!$exists) {
                    // Insert the service type if it doesn't already exist in the destination organization
                    Yii::$app->db->createCommand()
                        ->insert('service_type', [
                            'organization_id' => $destinationOrganizationId,
                            'name' => $serviceType['name'],
                            'details' => $serviceType['details'], // Add details field
                            'status' => $serviceType['status'],
                            'created_by' => $serviceType['created_by'],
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
                "Successfully copied {$insertedCount} new service types from organization ID: {$sourceOrganizationId} to organization ID: {$destinationOrganizationId}\n",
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
