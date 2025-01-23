<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Expression;
use yii\helpers\Console;

/**
 * Copies new categories from one organization to another without redundancy.
 */
class CategoryMigrationController extends Controller
{
    /**
     * Copies new categories from source organization to target organization.
     *
     * @return int Exit code
     */
    public function actionCopy()
    {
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

        if ($fromOrganizationId == $toOrganizationId) {
            $this->stderr("Error: Source and target organization IDs must be different.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Check if source organization exists
            $fromExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $fromOrganizationId])->queryScalar();

            if (!$fromExists) {
                throw new \Exception("Source organization with ID {$fromOrganizationId} does not exist");
            }

            // Check if target organization exists
            $toExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $toOrganizationId])->queryScalar();

            if (!$toExists) {
                throw new \Exception("Target organization with ID {$toOrganizationId} does not exist");
            }

            // Fetch all active categories from source organization
            $categories = Yii::$app->db->createCommand('
                SELECT * FROM category WHERE organization_id = :id AND status = 1
            ', [':id' => $fromOrganizationId])->queryAll();

            if (empty($categories)) {
                throw new \Exception("No active categories found for source organization ID: {$fromOrganizationId}");
            }

            $insertedCount = 0;
            $timestamp = new Expression('UNIX_TIMESTAMP()');

            foreach ($categories as $category) {
                // Check if the category already exists in the target organization
                $exists = Yii::$app->db->createCommand('
                    SELECT COUNT(*) FROM category 
                    WHERE organization_id = :organizationId 
                    AND name = :name 
                    AND status = 1
                ', [
                    ':organizationId' => $toOrganizationId,
                    ':name' => $category['name']
                ])->queryScalar();

                if (!$exists) {
                    // Insert the category if it doesn't already exist
                    Yii::$app->db->createCommand()
                        ->insert('category', [
                            'organization_id' => $toOrganizationId,
                            'name' => $category['name'],
                            'description' => $category['description'], // Adjust for actual columns
                            'status' => $category['status'],
                            'created_at' => $timestamp,
                            'created_by' => 1,
                            'updated_at' => $timestamp,
                            'updated_by' => 1
                        ])
                        ->execute();

                    $insertedCount++;
                }
            }

            $transaction->commit();

            $this->stdout(
                "Successfully copied {$insertedCount} new categories from organization ID: {$fromOrganizationId} to organization ID: {$toOrganizationId}\n",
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
