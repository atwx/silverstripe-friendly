# silverstripe-friendly

What the friendly apps (friendlydesk, friendlychat, friendlymail, friendlyboard,
friendlymaps, friendlybase, friendlyplay, friendlyhub, friendlycheck) share on top of
[`atwx/silverstripe-frontdesk-kit`](https://github.com/atwx/silverstripe-frontdesk-kit).
The kit stays neutral (customer projects use it too); everything that is the
friendly product family lives here.

- **App switcher of the suite:** the list of the friendly apps with logos
  (`_config/friendly.yml`, `client/suite/`), switched on. The app names itself.
- **Landing and login pages** like friendlydesk.eu: `templates/Security.ss`
  (replaces the kit's; log in, lost password, MFA, tenant name; no
  Silvergate button in the friendly apps) and the includes `Atwx\Friendly\Includes\FriendlyHead`,
  `FriendlyHeader`, `FriendlyArt`, `FriendlyFooter` for the app's own landing page.

Not here: anything only one app needs.

## Installation

```bash
composer require atwx/silverstripe-friendly:^0.1
yarn add @fontsource-variable/kantumruy-pro @fontsource-variable/inter
```

Projects require a release, never `dev-main` (same rules as the kit).

`app/_config/friendly.yml`:

```yaml
Atwx\SilverstripeFrontdeskKit\View\FrontdeskAppSwitcher:
  current: friendlydesk
Atwx\Friendly\FriendlyProduct:
  accent: '#5f30aa'              # headings, links, buttons
  badge: 'Private Beta'          # pill in the header, optional
  logo: '/favicon.svg'           # next to the name
  mark: 'app/client/public/landing/mark.svg'   # the large mark, optional (default: logo)
  show_tenant: true              # name the tenant on the login page (tenant from the host)
  # stylesheets: [...]           # default: app/client/src/css/friendly.css + tailwind.css
```

`app/client/src/css/friendly.css` (an entry of the Vite build, see
`vite.config.js` → `build.rollupOptions.input`):

```css
@import "../../../../vendor/atwx/silverstripe-friendly/client/src/friendly.css";
```

Favicons: `/favicon.svg`, `/favicon.ico` and `/apple-touch-icon.png` by default.
An app with other paths (or a web app manifest) overrides the include with its
own `app/templates/Atwx/Friendly/Includes/FriendlyIcons.ss`.

The name defaults to the current app's title in the switcher. Footer: `credit`
and `footer_links` (label => URL; the first one is the credit's link). The default
texts follow the interface language (`lang/`: en, de, nl, da); `international_urls`
names the English pages linked in every language but German.

## A landing page of its own

```html
<head><% include Atwx\Friendly\Includes\FriendlyHead %><title>…</title></head>
<body class="fl" style="--fl-accent: $FriendlyProduct.Accent.ATT">
<% include Atwx\Friendly\Includes\FriendlyHeader %>
<main class="fl-main"><div class="fl-hero">
    <% include Atwx\Friendly\Includes\FriendlyArt %>
    <div class="fl-hero__text">…</div>
</div></main>
<% include Atwx\Friendly\Includes\FriendlyFooter %>
</body>
```

## Template priority

`_config/modules.yml` puts this module before the other modules, so its
`Security.ss` wins over the kit's. An app's own `app/templates/Security.ss`
still wins over both; remove it when switching to this module.
