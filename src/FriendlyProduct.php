<?php

namespace Atwx\Friendly;

use Atwx\SilverstripeFrontdeskKit\View\FrontdeskAppSwitcher;
use SilverStripe\Core\Config\Configurable;
use SilverStripe\Core\Injector\Injectable;
use SilverStripe\Core\Manifest\ModuleResourceLoader;
use SilverStripe\i18n\i18n;
use SilverStripe\Model\ArrayData;
use SilverStripe\Model\List\ArrayList;
use SilverStripe\View\TemplateGlobalProvider;

/**
 * The friendly app this is: name, colour and marks for the shared landing and
 * login pages (templates/Security.ss, Includes/FriendlyHeader etc.).
 *
 *   Atwx\Friendly\FriendlyProduct:
 *     accent: '#5f30aa'
 *     badge: 'Private Beta'
 *     logo: '/favicon.svg'
 *
 * The name defaults to the title of the current app in the app switcher
 * (FrontdeskAppSwitcher.current). Available in templates as $FriendlyProduct.
 */
class FriendlyProduct implements TemplateGlobalProvider
{
    use Configurable;
    use Injectable;

    /** The product's name; empty = the current app's title in the app switcher. */
    private static string $name = '';

    /** Accent colour of headings, links and buttons on the landing and login pages. */
    private static string $accent = '#5f30aa';

    /** A pill next to the name in the header, e.g. 'Private Beta'; empty = none. */
    private static string $badge = '';

    /** The logo next to the name in the header (module resource, path below the web root or URL). */
    private static string $logo = '/favicon.svg';

    /** The large mark in the illustration; empty = the logo. */
    private static string $mark = '';

    /**
     * Stylesheets of the app's Vite build for these pages (paths as for $Vite):
     * one that imports client/src/friendly.css, and the app's Tailwind build for the forms.
     *
     * @var array<int, string>
     */
    private static array $stylesheets = [
        'app/client/src/css/friendly.css',
        'app/client/src/css/tailwind.css',
    ];

    /**
     * Whether the login page names the current tenant (title and below the heading), for apps that
     * resolve the tenant from the host; off where it would only be the default tenant.
     */
    private static bool $show_tenant = false;

    /** The line in the footer before the links; empty = the translated text CREDIT in lang/. */
    private static string $credit = '';

    /**
     * Label => URL, the credit's link first. A label is translated by the key LINK_<LABEL>
     * in lang/ (e.g. LINK_IMPRESSUM); without one it is shown as it is.
     *
     * @var array<string, string>
     */
    private static array $footer_links = [
        'adiwidjaja.com' => 'https://www.adiwidjaja.com',
        'Impressum' => 'https://www.adiwidjaja.com/impressum',
        'Datenschutz' => 'https://www.adiwidjaja.com/datenschutz',
    ];

    /**
     * URL => URL of its English version, linked in every interface language but German.
     *
     * @var array<string, string>
     */
    private static array $international_urls = [
        'https://www.adiwidjaja.com' => 'https://www.adiwidjaja.com/en',
        'https://www.adiwidjaja.com/impressum' => 'https://www.adiwidjaja.com/en/imprint',
        'https://www.adiwidjaja.com/datenschutz' => 'https://www.adiwidjaja.com/en/privacy',
    ];

    public static function get_template_global_variables(): array
    {
        return ['FriendlyProduct' => 'forTemplate'];
    }

    public static function forTemplate(): ArrayData
    {
        $config = static::config();
        $logo = static::resourceURL((string) $config->get('logo'));
        $mark = (string) $config->get('mark');
        $credit = (string) $config->get('credit');
        $links = ArrayList::create();
        foreach ((array) $config->get('footer_links') as $title => $url) {
            $links->push(ArrayData::create([
                'Title' => static::linkTitle((string) $title),
                'URL' => static::localizedURL((string) $url),
            ]));
        }
        $stylesheets = ArrayList::create();
        foreach ((array) $config->get('stylesheets') as $path) {
            if ($path) {
                $stylesheets->push(ArrayData::create(['Path' => (string) $path]));
            }
        }
        return ArrayData::create([
            'Name' => static::name(),
            'Accent' => (string) $config->get('accent'),
            'Badge' => (string) $config->get('badge'),
            'Logo' => $logo,
            'Mark' => $mark !== '' ? static::resourceURL($mark) : $logo,
            'Stylesheets' => $stylesheets,
            'ShowTenant' => (bool) $config->get('show_tenant'),
            'Credit' => $credit !== '' ? $credit : _t(self::class . '.CREDIT', 'A product by Adiwidjaja Teamworks'),
            'CreditLink' => $links->first(),
            'FooterLinks' => $links->count() > 1 ? $links->limit(PHP_INT_MAX, 1) : ArrayList::create(),
            'Ray1' => static::resourceURL('atwx/silverstripe-friendly:client/art/ray-1.svg'),
            'Ray2' => static::resourceURL('atwx/silverstripe-friendly:client/art/ray-2.svg'),
            'Ray3' => static::resourceURL('atwx/silverstripe-friendly:client/art/ray-3.svg'),
        ]);
    }

    /** The label in the interface language; labels without a translation stay as they are. */
    protected static function linkTitle(string $title): string
    {
        $key = 'LINK_' . strtoupper(trim((string) preg_replace('/[^a-z0-9]+/i', '_', $title), '_'));
        return (string) _t(self::class . '.' . $key, $title);
    }

    protected static function localizedURL(string $url): string
    {
        if (str_starts_with(strtolower(i18n::get_locale()), 'de')) {
            return $url;
        }
        $urls = (array) static::config()->get('international_urls');
        return (string) ($urls[$url] ?? $url);
    }

    public static function name(): string
    {
        $name = (string) static::config()->get('name');
        if ($name !== '') {
            return $name;
        }
        $switcher = FrontdeskAppSwitcher::config();
        $current = (string) $switcher->get('current');
        $apps = (array) $switcher->get('apps');
        return (string) ($apps[$current]['title'] ?? $current);
    }

    /** A URL or a path below the web root stays; anything else is a module resource. */
    public static function resourceURL(string $resource): string
    {
        if ($resource === '' || str_starts_with($resource, '/') || preg_match('#^[a-z][a-z0-9+.-]*://#i', $resource)) {
            return $resource;
        }
        return (string) ModuleResourceLoader::resourceURL($resource);
    }
}
