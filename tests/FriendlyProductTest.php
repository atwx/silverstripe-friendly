<?php

namespace Atwx\Friendly\Tests;

use Atwx\Friendly\FriendlyProduct;
use Atwx\SilverstripeFrontdeskKit\View\FrontdeskAppSwitcher;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\SapphireTest;
use SilverStripe\i18n\i18n;

class FriendlyProductTest extends SapphireTest
{
    public function testTheSuiteListsTheFriendlyApps(): void
    {
        Config::modify()->set(FrontdeskAppSwitcher::class, 'current', 'friendlydesk');
        $switcher = FrontdeskAppSwitcher::forTemplate();

        $this->assertSame('friendlysuite', $switcher->Title);
        $keys = $switcher->Apps->column('Key');
        foreach (['friendlyhub', 'friendlydesk', 'friendlychat', 'friendlymail'] as $app) {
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
        i18n::set_locale('de_DE');
        $product = FriendlyProduct::forTemplate();

        $this->assertSame('/favicon.svg', $product->Mark);
        $this->assertSame('adiwidjaja.com', $product->CreditLink->Title);
        $this->assertSame(['Impressum', 'Datenschutz'], $product->FooterLinks->column('Title'));
    }

    public function testTheFooterFollowsTheInterfaceLanguage(): void
    {
        i18n::set_locale('de_DE');
        $german = FriendlyProduct::forTemplate();
        $this->assertSame('Ein Produkt von Adiwidjaja Teamworks', $german->Credit);
        $this->assertSame('https://www.adiwidjaja.com/impressum', $german->FooterLinks->first()->URL);

        i18n::set_locale('en_US');
        $english = FriendlyProduct::forTemplate();
        $this->assertSame('A product by Adiwidjaja Teamworks', $english->Credit);
        $this->assertSame('adiwidjaja.com', $english->CreditLink->Title);
        $this->assertSame(['Imprint', 'Privacy'], $english->FooterLinks->column('Title'));
        $this->assertSame([
            'https://www.adiwidjaja.com/en/imprint',
            'https://www.adiwidjaja.com/en/privacy',
        ], $english->FooterLinks->column('URL'));
    }

    public function testConfiguredTextsStayAsTheyAre(): void
    {
        i18n::set_locale('en_US');
        Config::modify()->set(FriendlyProduct::class, 'credit', 'Made by us');
        Config::modify()->merge(FriendlyProduct::class, 'footer_links', ['Status page' => 'https://status.example.org']);
        $product = FriendlyProduct::forTemplate();

        $this->assertSame('Made by us', $product->Credit);
        $this->assertSame('Status page', $product->FooterLinks->last()->Title);
        $this->assertSame('https://status.example.org', $product->FooterLinks->last()->URL);
    }
}
