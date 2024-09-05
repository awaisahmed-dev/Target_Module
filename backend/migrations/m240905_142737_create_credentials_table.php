<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%credentials}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%organization}}`
 * - `{{%provider}}`
 */
class m240905_142737_create_credentials_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%credentials}}', [
            'id' => $this->primaryKey(),
            'organization_id' => $this->integer()->notNull(),
            'provider_id' => $this->integer()->notNull(),
            'medical_license' => $this->string(),
            'medical_license_expiration_date' => $this->date(),
            'medical_license_issuance_date' => $this->date(),
            'dea_number' => $this->string(),
            'dea_expiration_date' => $this->date(),
            'malpractice_insurance' => $this->string(),
            'malpractice_expiration_date' => $this->date(),
            'credentialing' => $this->string(),
            'pave_username' => $this->string(),
            'pave_password' => $this->string(),
        ]);

        // creates index for column `organization_id`
        $this->createIndex(
            '{{%idx-credentials-organization_id}}',
            '{{%credentials}}',
            'organization_id'
        );

        // add foreign key for table `{{%organization}}`
        $this->addForeignKey(
            '{{%fk-credentials-organization_id}}',
            '{{%credentials}}',
            'organization_id',
            '{{%organization}}',
            'id',
            'CASCADE'
        );

        // creates index for column `provider_id`
        $this->createIndex(
            '{{%idx-credentials-provider_id}}',
            '{{%credentials}}',
            'provider_id'
        );

        // add foreign key for table `{{%provider}}`
        $this->addForeignKey(
            '{{%fk-credentials-provider_id}}',
            '{{%credentials}}',
            'provider_id',
            '{{%provider}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%organization}}`
        $this->dropForeignKey(
            '{{%fk-credentials-organization_id}}',
            '{{%credentials}}'
        );

        // drops index for column `organization_id`
        $this->dropIndex(
            '{{%idx-credentials-organization_id}}',
            '{{%credentials}}'
        );

        // drops foreign key for table `{{%provider}}`
        $this->dropForeignKey(
            '{{%fk-credentials-provider_id}}',
            '{{%credentials}}'
        );

        // drops index for column `provider_id`
        $this->dropIndex(
            '{{%idx-credentials-provider_id}}',
            '{{%credentials}}'
        );

        $this->dropTable('{{%credentials}}');
    }
}
