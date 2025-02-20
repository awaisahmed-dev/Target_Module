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
                // 🔹 Check if the same service already exists in the destination organization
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
                    // 🔹 Ensure the `type_id` exists for the destination organization
                    $newTypeId = Yii::$app->db->createCommand('
                        SELECT id FROM service_type WHERE id = :typeId AND organization_id = :destinationOrgId
                    ', [
                        ':typeId' => $service['type_id'],
                        ':destinationOrgId' => $destinationOrganizationId
                    ])->queryScalar();

                    if (!$newTypeId) {
                        // 🔹 Copy the `service_type` from the source to the destination organization
                        $existingType = Yii::$app->db->createCommand('
                            SELECT * FROM service_type WHERE id = :typeId
                        ', [':typeId' => $service['type_id']])->queryOne();

                        if ($existingType) {
                            Yii::$app->db->createCommand()->insert('service_type', [
                                'name' => $existingType['name'],
                                'organization_id' => $destinationOrganizationId,
                                'details' => $existingType['details'], // Copy description if exists
                                'created_by' => $existingType['created_by'],
                                'updated_by' => 1, // Default updated user
                                'created_at' => $timestamp,
                                'updated_at' => $timestamp,
                            ])->execute();

                            $newTypeId = Yii::$app->db->getLastInsertID();
                        }
                    }

                    // 🔹 Ensure the `category_id` exists for the destination organization
                    $newCategoryId = Yii::$app->db->createCommand('
                        SELECT id FROM category WHERE id = :categoryId AND organization_id = :destinationOrgId
                    ', [
                        ':categoryId' => $service['category_id'],
                        ':destinationOrgId' => $destinationOrganizationId
                    ])->queryScalar();

                    if (!$newCategoryId) {
                        // 🔹 Copy the `service_category` from the source to the destination organization
                        $existingCategory = Yii::$app->db->createCommand('
                            SELECT * FROM category WHERE id = :categoryId
                        ', [':categoryId' => $service['category_id']])->queryOne();

                        if ($existingCategory) {
                            Yii::$app->db->createCommand()->insert('category', [
                                'name' => $existingCategory['name'],
                                'organization_id' => $destinationOrganizationId,
                                'details' => $existingCategory['details'], // Copy description if exists
                                'created_by' => $existingCategory['created_by'],
                                'updated_by' => 1, // Default updated user
                                'created_at' => $timestamp,
                                'updated_at' => $timestamp,
                            ])->execute();

                            $newCategoryId = Yii::$app->db->getLastInsertID();
                        }
                    }

                    // 🔹 Insert the service into the destination organization
                    Yii::$app->db->createCommand()
                        ->insert('service', [
                            'organization_id' => $destinationOrganizationId,
                            'name' => $service['name'],
                            'category_id' => $newCategoryId ?: NULL,
                            'type_id' => $newTypeId ?: NULL,
                            'details' => $service['details'],
                            'basic_fee' => $service['basic_fee'],
                            'status' => $service['status'],
                            'created_by' => $service['created_by'],
                            'updated_by' => 1, // Default updated user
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
