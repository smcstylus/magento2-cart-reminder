<?php
/**
 * SMCstylus_CartReminder – Help block.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
declare(strict_types=1);

namespace SMCstylus\CartReminder\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_CartReminder';
    }

    public function getIconClass(): string
    {
        return 'ri-shopping-cart-2-line';
    }

    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'smc_cart_reminder']);
    }

    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smccartreminder/about/index');
    }

    public function getDocSections(): array
    {
        return [
            [
                'id' => 'overview',
                'title' => (string)__('1. What it does'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('A visitor who has products in the cart and has not finished the order sees a popup: the first products of the cart with their picture, quantity and price, the subtotal, a button that opens the checkout and a link that closes the popup.')],
                    ['type' => 'p', 'text' => (string)__('With SMCstylus Newsletter Coupon, a visitor who can still get its first-order discount also sees its offer at the bottom of the popup and can subscribe from there.')],
                ],
            ],
            [
                'id' => 'settings',
                'title' => (string)__('2. Settings'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Stores > Configuration > SMCstylus > Cart Reminder. Every setting can be changed per store view. The module is off after installation.')],
                    ['type' => 'table', 'head' => [(string)__('Setting'), (string)__('What it does')], 'rows' => [
                        [(string)__('Enabled'), (string)__('Shows the popup on this store view. Default: No.')],
                        [(string)__('Show after (seconds)'), (string)__('Time spent on the site with products in the cart, counted across pages. Default: 60.')],
                        [(string)__('Also When Leaving the Page'), (string)__('Computers only: shown earlier when the mouse leaves the page towards the tabs or the address bar. Default: Yes.')],
                        [(string)__('Do Not Show Again after Closing for'), (string)__('30 minutes to 24 hours, default 24 hours. Counted from closing the popup or pressing its button.')],
                        [(string)__('Products Shown'), (string)__('1 to 10, default 3. The others are counted as "+ N more products".')],
                        [(string)__('Title, Text, Button, Link'), (string)__('The popup\'s texts. The default texts are translated into the store\'s language. A text typed here is shown as typed, so type it in the store view\'s language.')],
                    ]],
                ],
            ],
            [
                'id' => 'when',
                'title' => (string)__('3. When it is shown'),
                'blocks' => [
                    ['type' => 'ul', 'items' => [
                        (string)__('Only with products in the cart, and never in the cart or the checkout.'),
                        (string)__('At most once per visit. After it is closed, it stays away for the time set; it comes back sooner when the cart changes.'),
                        (string)__('Never on top of the Newsletter Coupon popup: it waits until that one is closed.'),
                        (string)__('What was shown is remembered in the visitor\'s browser only; nothing is stored on the server.'),
                    ]],
                ],
            ],
            [
                'id' => 'offer',
                'title' => (string)__('4. The newsletter offer'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The offer box is added only when all of these are true:')],
                    ['type' => 'ul', 'items' => [
                        (string)__('SMCstylus Newsletter Coupon is installed and enabled for the store view, with a cart price rule chosen and its popup switched on.'),
                        (string)__('The rule is active, assigned to the store\'s website and valid today.'),
                        (string)__('The visitor can still get the discount: a logged-in customer with no order on their account or email address and not subscribed yet; a guest who has not subscribed from the popup in this browser.'),
                    ]],
                    ['type' => 'p', 'text' => (string)__('Its title, text, button and small print are the Newsletter Coupon popup\'s, with {{discount}} filled in, and its conditions are the rule\'s label for the store view. Change them in the Newsletter Coupon settings and in the rule; nothing is copied here.')],
                    ['type' => 'p', 'text' => (string)__('The e-mail address goes to Newsletter Coupon, exactly as from its own popup: the visitor gets the confirmation e-mail, and the code after confirming.')],
                    ['type' => 'note', 'text' => (string)__('When the reminder showed the offer, the Newsletter Coupon popup is not shown in the same visit. Without Newsletter Coupon the reminder shows only the cart.')],
                ],
            ],
            [
                'id' => 'cache',
                'title' => (string)__('5. Page cache and theme'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The popup is part of the cached page. The cart and whether the visitor may see the offer are loaded by the browser with Magento\'s customer data, so the full page cache and Varnish keep working.')],
                    ['type' => 'p', 'text' => (string)__('The look follows the Newsletter Coupon popup. A theme can change the colours with CSS custom properties on .smc-cr, for example:')],
                    ['type' => 'code', 'text' => '.smc-cr { --smc-cr-offer-bg: #f5f5f5; --smc-cr-offer-border: #ccc; }'],
                ],
            ],
        ];
    }
}
