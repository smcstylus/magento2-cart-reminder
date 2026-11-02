# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.0] - 2026-11-02

First public release, under the MIT licence. Needs SMCstylus Main Core 1.14.0 or later.

### Added
- Reminder popup for visitors with products in the cart: the first products (picture, name, quantity,
  price), "+ N more products", the subtotal, a button to the checkout and a link that closes it.
- Shown after a set time with products in the cart (counted across pages) and, on computers, when the
  mouse leaves the page; at most once per visit, then not again for 30 minutes to 24 hours unless the
  cart changes. Never in the cart or the checkout, never together with the Newsletter Coupon popup.
- With SMCstylus Newsletter Coupon: its first-order offer at the bottom of the popup for visitors who can
  still get it (private customer-data section `smc-cart-reminder`), subscribing through its own endpoint;
  its popup is then not shown again in the same visit. Works without that module.
- Settings per store view, Help and About pages, translations in English, Romanian, French, German and
  Italian.
