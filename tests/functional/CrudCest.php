<?php

use \FunctionalTester;

class CrudCest
{
    public function _before(FunctionalTester $I, \Page\Login $loginPage)
    {
        $loginPage->login('admin@timetrack', 'admin123456');
    }

    public function _after(FunctionalTester $I)
    {
    }

    /**
     * @dataProvider crudPagesProvider
     */
    public function testCrudOperations(FunctionalTester $I, \Codeception\Example $example)
    {
        // Create Operation
        $I->amOnPage($example['url'] . '/create');
        $I->see($example['singularName'], 'h1');
        $I->seeElement('form');

        // Fill form with test data
        foreach ($example['formData'] as $field => $value) {
            $I->fillField(['name' => $field], $value);
        }
        
        // Click the Create button
        $I->click('Create');
        
        // After creation, we should be redirected to the view page
        $I->seeInCurrentUrl('/view');
        $I->see($example['formData'][$example['identifierField']]);

        // Read Operation - Go to index page
        $I->amOnPage($example['url']);
        $I->see($example['formData'][$example['identifierField']]);

        // Update Operation
        $I->click('View', '//tr[contains(.,\'' . $example['formData'][$example['identifierField']] . '\')]');
        $I->seeInCurrentUrl('/view');
        $I->click('Update');
        
        $I->seeElement('form');

        foreach ($example['updateData'] as $field => $value) {
            $I->fillField(['name' => $field], $value);
        }
        
        // Click the Update button
        $I->click('Update');
        

        $I->seeInCurrentUrl('/view');
        $I->see($example['updateData'][$example['identifierField']]);

        // Delete Operation
        // $I->click('Delete');
        // $I->acceptPopup();  // Ensure the popup is accepted

        // // Check we are redirected to the index page after delete
        // $I->amOnPage($example['url']);
        // $I->seeElement('.grid-view'); // Ensure the grid view is visible after redirect
        // $I->dontSee($example['updateData'][$example['identifierField']]); // Ensure the deleted item is not visible
    }

    /**
     * @return array
     */
    protected function crudPagesProvider()
    {
        return [
            [
                'url' => '/time-track/client',
                'singularName' => 'Clinic Group/Clients',
                'formData' => [
                    'Client[title]' => 'Test Client',
                    'Client[phone]' => '1234567890'
                ],
                'updateData' => [
                    'Client[title]' => 'Updated Test Client'
                ],
                'identifierField' => 'Client[title]'
            ],
        ];
    }
}
