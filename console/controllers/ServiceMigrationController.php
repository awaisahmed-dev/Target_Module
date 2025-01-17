<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\Expression;
use yii\helpers\Console;

/**
 * Migrates services to a specified organization
 */
class ServiceMigrationController extends Controller
{
    /**
     * Move services with status=1 to specified organization
     * @param int $organizationId Target organization ID
     * @return int Exit code
     */
    public function actionMove($organizationId)
    {
        if (!$organizationId) {
            $this->stderr("Error: Organization ID is required.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        // Start transaction
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Verify organization exists
            $organizationExists = Yii::$app->db->createCommand('
                SELECT COUNT(*) FROM organization WHERE id = :id
            ', [':id' => $organizationId])->queryScalar();

            if (!$organizationExists) {
                throw new \Exception("Organization with ID {$organizationId} does not exist");
            }

            // Update services
            $updated = Yii::$app->db->createCommand()
                ->update('service', [
                    'organization_id' => $organizationId,
                    'updated_at' => new Expression('UNIX_TIMESTAMP()'),
                    'updated_by' => 1, // Set appropriate default user ID
                ], 'status = 1')
                ->execute();

            $transaction->commit();

            $this->stdout(
                "Successfully moved {$updated} services to organization ID: {$organizationId}\n",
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
//php yii service-migration/move <organization_id>