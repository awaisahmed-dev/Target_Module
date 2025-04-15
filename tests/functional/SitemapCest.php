<?php
use \FunctionalTester;

class SitemapCest
{
    public function _before(FunctionalTester $I, \Page\Login $loginPage)
    {
        $loginPage->login('admin@timetrack', 'admin123456');
        
    }

    public function _after(FunctionalTester $I)
    {
    }
/**
    * @dataprovider pageProvider
    */

    public function siteModules(AcceptanceTester $I, \Codeception\Example $example)
    {
        //$example = $this->example;
        $I->amOnPage($example['url']);
        $I->see($example['title'], 'h1');
        $I->seeInTitle($example['title']);
    }
    
    /**
     * @return array
     */
    protected function pageProvider()

    { // vendor\bin\codecept run functional SitemapCest
        return [
            ['url'=>"/", 'title'=>"Time tracking Panel Timeline"],
            ['url'=>"/dashboard", 'title'=>"Time Tracking Application Dashboard"],

            ['url'=>"/time-track/contract", 'title'=>"Assigned Contracts"],
            ['url'=>"/time-track/time-entry", 'title'=>"Time Entries"],
            ['url'=>"/time-track/schedule", 'title'=>"Schedules"],
            ['url'=>"/time-track/time-off", 'title'=>"Time Offs"],
            ['url'=>"/time-track/service-feedback", 'title'=>"Service Feedbacks"],
            ['url'=>"/time-track/invoice", 'title'=>"Invoices"],
            ['url'=>"/time-track/due-payments", 'title'=>"Due Payments"],
            ['url'=>"/expense-log/expense", 'title'=>"Expenses"],
            ['url'=>"/issuetracker/issue-tracker", 'title'=>"Issue Trackers"],
            ['url'=>"/user-management/user", 'title'=>"Users"],
            ['url'=>"/general-options/category", 'title'=>"Categories"],
            ['url'=>"/general-options/service-type", 'title'=>"Service Types"],
            ['url'=>"/general-options/service", 'title'=>"Services"],
            ['url'=>"/time-track/client", 'title'=>"Clinic Group/Clients"],
            ['url'=>"/general-options/location", 'title'=>"Sites/Locations"],
            ['url'=>"/time-track/provider", 'title'=>"Providers"],








        ];

    }
}
