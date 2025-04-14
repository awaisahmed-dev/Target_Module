<?php
use \FunctionalTester;

class OrgFilterCest
{
    public function _before(FunctionalTester $I, \Page\Login $loginPage)
    {
        // Log in as admin before running the tests
        $loginPage->login('admin@troubletrack', 'admin123456');
    }

    public function _after(FunctionalTester $I)
    {
        // No cleanup required for this test
    }

    /**
     * @dataprovider pageProvider
     */
    public function siteModules(FunctionalTester $I, \Codeception\Example $example)
    {
        // Navigate to the page
        $I->amOnPage($example['url']);
        
        // Check if the page's H1 title matches the expected title
        $I->see($example['title'], 'h1');
        
        // Check if the browser tab title matches the expected title
        $I->seeInTitle($example['title']);

        // Check if "No results found." is displayed on the page
        $I->see("No results found.");
    }

    /**
     * Data provider for testing site modules
     *
     * @return array
     */
    protected function pageProvider()
    {
        return [
           
            ['url' => "/time-track/contract", 'title' => "Assigned Contracts"],
            ['url' => "/time-track/time-entry", 'title' => "Time Entries"],
            ['url' => "/time-track/schedule", 'title' => "Schedules"],
            ['url' => "/time-track/time-off", 'title' => "Time Offs"],
            ['url' => "/time-track/service-feedback", 'title' => "Service Feedbacks"],
            ['url' => "/time-track/invoice", 'title' => "Invoices"],
            ['url' => "/time-track/due-payments", 'title' => "Due Payments"],
            // ['url' => "/expense-log/expense", 'title' => "Expenses"],
            ['url' => "/issuetracker/issue-tracker", 'title' => "Issue Trackers"],
            // ['url' => "/user-management/user", 'title' => "Users"],
            ['url' => "/general-options/category", 'title' => "Categories"],
            ['url' => "/general-options/service-type", 'title' => "Service Types"],
            ['url' => "/general-options/service", 'title' => "Services"],
            ['url' => "/time-track/client", 'title' => "Clinic Group/Clients"],
            ['url' => "/general-options/location", 'title' => "Sites/Locations"],
            ['url' => "/time-track/provider", 'title' => "Providers"],
            ["url"=> "/time-track/contract", "title"=> "Assigned Contracts"],
        ];
    }
}
