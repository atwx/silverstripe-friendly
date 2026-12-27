# Changelog

## 0.1.12 – 2026-12-27

- friendlycheck in the app switcher (https://friendlycheck.eu).

## 0.1.11 – 2026-12-26

- The footer of the landing and login pages follows the interface language (en, de, nl, da):
  credit, labels and, outside German, links to the English imprint and privacy pages.
  Own `credit` texts and labels stay as configured.

## 0.1.10 – 2026-12-16

- friendlyhub in the app switcher is now https://friendlyhub.eu (was friendlyhub.atw.cx,
  which no longer answers).

## 0.1.9 – 2026-12-16

- Allows atwx/silverstripe-frontdesk-kit 0.9.
- friendlyteam is now friendlyhub in the app switcher (key, title, description, logo,
  https://friendlyhub.atw.cx). Apps that configured `friendlyteam` need to use `friendlyhub`.

## 0.1.8 – 2026-12-11

- Works with atwx/silverstripe-frontdesk-kit 0.8 too.

## 0.1.7 – 2026-12-10

- Works with atwx/silverstripe-frontdesk-kit 0.7 too.

## 0.1.6 – 2026-12-08

- Works with atwx/silverstripe-frontdesk-kit 0.6 too.

## 0.1.5 – 2026-12-08

- Works with atwx/silverstripe-frontdesk-kit 0.5 too.

## 0.1.4 – 2026-12-05

- friendlymail links to friendlymails.eu (friendlymail.eu belongs to someone else).

## 0.1.3 – 2026-12-05

- No "Log in via Silvergate" button in the friendly apps (also not below Google and other login options): `FrontdeskSecurityExtension.silvergate_login_url` is empty.

## 0.1.2 – 2026-12-05

- Logout and other pages with a session message: the message no longer shows a second box inside the alert.
- Notices (warning, info) on the login pages in the soft yellow of the messages.

## 0.1.1 – 2026-12-05

- Favicons of the landing and login pages in their own include
  `Atwx\Friendly\Includes\FriendlyIcons`, so an app can use other paths or add
  its web app manifest.

## 0.1.0 – 2026-12-05

- The friendly apps in the frontdesk kit's app switcher (moved from the kit 0.4).
- Landing and login pages of friendlydesk.eu for every friendly app:
  `Security.ss`, includes `FriendlyHead`, `FriendlyHeader`, `FriendlyArt`,
  `FriendlyFooter`, `client/src/friendly.css`, product config `FriendlyProduct`.
