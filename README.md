<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Cart Reminder

**A cart reminder popup for Magento 2: visitors who left products in the cart see them again, with a button to finish the order and, with SMCstylus Newsletter Coupon, its first-order discount offer.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15%20tested-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.4-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Configuration](#configuration)

<br>

<a href="media/readme/popup-offer.png"><img src="media/readme/popup-offer.png" alt="The reminder popup: three products from the cart with picture, quantity and price, two more counted, the subtotal, a Finish the order button and the newsletter offer for a first order (demo data)" width="516"></a>

<sub>The reminder with the cart and the first-order offer of Newsletter Coupon (demo data).</sub>

</div>

---

## What it does

| | |
| --- | --- |
| 🛒 **Shows the cart** | The first products with picture, name, quantity and price, "+ N more products", the subtotal, **Finish the order** (checkout) and **Continue shopping** (closes). |
| ⏱️ **At the right moment** | After a set time with products in the cart, counted across pages, or on computers when the mouse leaves the page. Never in the cart or the checkout. |
| 🔁 **Not too often** | At most once per visit; after closing, not again for 30 minutes to 24 hours, unless the cart changes. |
| 🎟️ **Newsletter offer** | With [SMCstylus Newsletter Coupon](https://github.com/smcstylus/magento2-newsletter-coupon): its first-order discount and subscribe form, only for visitors who can still get it. |
| ⚡ **Page cache safe** | The popup is part of the cached page; the cart and the right to the offer come from Magento's customer data. |
| ♿ **Accessible** | A real dialog: focus moves to it, Esc closes it, focus returns; phone friendly. |

**After subscribing**

<a href="media/readme/popup-subscribed.png"><img src="media/readme/popup-subscribed.png" alt="The reminder after the visitor subscribed: the offer box shows the confirmation message (demo data)" width="516"></a>

<sub>The offer box turns into Newsletter Coupon's confirmation message; the code comes after the visitor confirms the subscription.</sub>

**Without the offer**

<a href="media/readme/popup-cart.png"><img src="media/readme/popup-cart.png" alt="The reminder with only the cart part (demo data)" width="516"></a>

<sub>Without Newsletter Coupon, or for a customer who already ordered, only the cart is shown.</sub>

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 or later (tested up to 2.4.6-p15)
- PHP 8.1 – 8.4 (tested on 8.1)
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.14.0 or later
- Optional: [SMCstylus Newsletter Coupon](https://github.com/smcstylus/magento2-newsletter-coupon) for the offer

## Install

```bash
composer require smcstylus/module-cart-reminder
bin/magento module:enable SMCstylus_CartReminder
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento setup:static-content:deploy   # production mode
bin/magento cache:flush
```

**First run:** the module is off after installation. Turn it on in **Stores → Configuration → SMCstylus →
Cart Reminder**, for the whole shop or one store view.

**Update:** `composer update smcstylus/module-cart-reminder`, then `bin/magento setup:upgrade`,
`setup:di:compile` and `setup:static-content:deploy` (production mode) and `cache:flush`.

## Configuration

**Stores → Configuration → SMCstylus → Cart Reminder** (every setting per store view)

<a href="media/readme/settings.png"><img src="media/readme/settings.png" alt="The Cart Reminder settings: Enabled, Show after, Also When Leaving the Page, Do Not Show Again after Closing for, Products Shown and the four texts" width="900"></a>

<sub>Timing, frequency and the popup's texts.</sub>

| Setting | Default |
| --- | --- |
| Enabled | No |
| Show after (seconds) | 60 (time with products in the cart, across pages) |
| Also When Leaving the Page | Yes (computers only) |
| Do Not Show Again after Closing for | 24 hours (30 minutes, 1, 2, 3, 6, 12 or 24 hours) |
| Products Shown | 3 (1 to 10) |
| Title, Text, Button, Link | English texts, translated into the store's language; typed texts are shown as typed |

### The newsletter offer

The offer box appears only when Newsletter Coupon is installed and enabled for the store view, with a
rule chosen and its popup switched on, the rule is active on the store's website today, and the visitor
can still get the discount (a customer with no order on their account or address and not subscribed; a
guest who has not subscribed from the popup in that browser). Its title, text, button and small print
are Newsletter Coupon's, the conditions line is the rule's label for the store view, and the address is
sent to Newsletter Coupon's own subscribe address. Nothing is configured twice. When the reminder showed
the offer, the Newsletter Coupon popup is not shown again in the same visit.

### Theme

The popup looks like the Newsletter Coupon popup and uses the theme's buttons. Colours are CSS custom
properties on `.smc-cr`: `--smc-cr-bg`, `--smc-cr-text`, `--smc-cr-muted`, `--smc-cr-line`,
`--smc-cr-offer-bg`, `--smc-cr-offer-border`, `--smc-cr-done-bg`, `--smc-cr-done-border`,
`--smc-cr-done-text`, `--smc-cr-error`, `--smc-cr-thumb-bg`.

<a href="media/readme/popup-mobile.png"><img src="media/readme/popup-mobile.png" alt="The reminder on a 360 pixel wide phone screen (demo data)" width="360"></a>

<sub>On a phone: 16 px from the edges, nothing scrolls sideways.</sub>

**Help**

<a href="media/readme/help.png"><img src="media/readme/help.png" alt="The Help page in the admin: what the module does, every setting, when it is shown, the newsletter offer, page cache and theme" width="900"></a>

<sub>The full guide is in the admin: SMCstylus Tools → Cart Reminder → Help.</sub>

## Uninstall

```bash
bin/magento module:disable SMCstylus_CartReminder
composer remove smcstylus/module-cart-reminder
bin/magento setup:upgrade
```

Left behind: the settings under `smc_cart_reminder/*`. The module has no tables. Visitors' browsers keep
the small `smcCartReminder` entry in local storage until it expires.

## Where things are

- **SMCstylus Tools → Cart Reminder** — Configuration, Help, About
- **Stores → Configuration → SMCstylus → Cart Reminder**
- Customer-data section: `smc-cart-reminder`

## Links

- Repository: <https://github.com/smcstylus/magento2-cart-reminder>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-cart-reminder/issues>

## License

MIT. See [LICENSE](LICENSE).

© Mihai Calin Simion · [simion.mihai.calin@gmail.com](mailto:simion.mihai.calin@gmail.com) · [smcstylus.com](https://smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
