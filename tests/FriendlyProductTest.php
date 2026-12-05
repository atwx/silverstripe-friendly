<?php

namespace Atwx\Friendly\Tests;

use Atwx\Friendly\FriendlyProduct;
use Atwx\SilverstripeFrontdeskKit\View\FrontdeskAppSwitcher;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\SapphireTest;

class FriendlyProductTest extends SapphireTest
{
    public function testTheSuiteListsTheFriendlyApps(): void
    {
        Config::modify()->set(FrontdeskAppSwitcher::class, 'current', 'friendlydesk');
        $switcher = FrontdeskAppSwitcher::forTemplate();

        $this->assertSame('friendlysuite', $switcher->Title);
        $keys = $switcher->Apps->column('Key');
        foreach (['friendlyteam', 'friendlydesk', 'friendlychat', 'friendlymail'] as $app) {
            $this->assertContains($app, $keys);
        }
        $this->assertStringContainsString('silverstripe-friendly/client/suite/friendlydesk.svg', $switcher->Apps->find('Key', 'friendlydesk')->Logo);
    }

    public function testTheNameIsTheCurrentAppUnlessConfigured(): void
    {
        Config::modify()->set(FrontdeskAppSwitcher::class, 'current', 'friendlymail');
        Config::modify()->set(FriendlyProduct::class, 'name', '');
        $this->assertSame('friendlymail', FriendlyProduct::forTemplate()->Name);

        Config::modify()->set(FriendlyProduct::class, 'name', 'friendlydesk');
        $this->assertSame('friendlydesk', FriendlyProduct::forTemplate()->Name);
    }

    public function testTheMarkFallsBackToTheLogoAndTheFooterSplitsItsLinks(): void
    {
        Config::modify()->set(FriendlyProduct::class, 'logo', '/favicon.svg');
        Config::modify()->set(FriendlyProduct::class, 'mark', '');
        $product = FriendlyProduct::forTemplate();

        $this->assertSame('/favicon.svg', $product->Mark);
        $this->assertSame('adiwidjaja.com', $product->CreditLink->Title);
        $this->assertSame(['Impressum', 'Datenschutz'], $product->FooterLinks->column('Title'));
    }
}
