<?php
/**
 * SMCstylus_CartReminder – The first-order offer of SMCstylus Newsletter Coupon, when that module is there.
 *
 * A soft dependency: Newsletter Coupon's classes are only named as strings and fetched from the
 * object manager after the module was found enabled, so this module compiles and runs without it.
 * Its settings, texts and discount are read from it, never copied.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
declare(strict_types=1);

namespace SMCstylus\CartReminder\Model;

use Magento\Framework\Module\Manager as ModuleManager;
use Magento\Framework\ObjectManagerInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\StoreManagerInterface;

class Offer
{
    public const MODULE = 'SMCstylus_NewsletterCoupon';
    private const CONFIG = 'SMCstylus\NewsletterCoupon\Model\Config';
    private const DISCOUNT = 'SMCstylus\NewsletterCoupon\Model\Discount';
    private const CODES = 'SMCstylus\NewsletterCoupon\Model\ResourceModel\Code';
    private const RULE_FACTORY = 'Magento\SalesRule\Model\RuleFactory';
    private const SUBSCRIBER_FACTORY = 'Magento\Newsletter\Model\SubscriberFactory';

    /** @var array<int, bool> By store id, for this request */
    private array $available = [];

    public function __construct(
        private readonly ModuleManager $moduleManager,
        private readonly ObjectManagerInterface $objectManager,
        private readonly StoreManagerInterface $storeManager,
        private readonly TimezoneInterface $timezone
    ) {
    }

    /**
     * Newsletter Coupon is installed and enabled, its popup is on for the store view and its
     * cart price rule is active on the store's website today.
     */
    public function isAvailable(int $storeId): bool
    {
        if (isset($this->available[$storeId])) {
            return $this->available[$storeId];
        }
        if (!$this->moduleManager->isEnabled(self::MODULE) || !class_exists(self::CONFIG)) {
            return $this->available[$storeId] = false;
        }
        $config = $this->objectManager->get(self::CONFIG);
        // the popup's switch too: its subscribe endpoint refuses requests while the popup is off
        if (!$config->isPopupEnabled($storeId)) {
            return $this->available[$storeId] = false;
        }
        $ruleId = (int)$config->getRuleId($storeId);
        $websiteId = (int)$this->storeManager->getStore($storeId)->getWebsiteId();
        if (!$this->objectManager->get(self::DISCOUNT)->canGenerate($ruleId, $websiteId)) {
            return $this->available[$storeId] = false;
        }
        $rule = $this->objectManager->get(self::RULE_FACTORY)->create()->load($ruleId);
        $today = $this->timezone->scopeDate($storeId)->format('Y-m-d');

        return $this->available[$storeId] = (!$rule->getFromDate() || $rule->getFromDate() <= $today)
            && (!$rule->getToDate() || $rule->getToDate() >= $today);
    }

    /**
     * Seconds after which Newsletter Coupon's own popup opens on a page of the store view; null when
     * that popup is not on the page (module missing or disabled, popup switched off).
     */
    public function newsletterPopupDelay(int $storeId): ?int
    {
        if (!$this->moduleManager->isEnabled(self::MODULE) || !class_exists(self::CONFIG)) {
            return null;
        }
        $config = $this->objectManager->get(self::CONFIG);

        return $config->isPopupEnabled($storeId) ? max(0, (int)$config->getPopup('delay', $storeId)) : null;
    }

    /**
     * Whether a known customer may still get the first-order discount: no order on their
     * account or address, and not subscribed yet. Guests are unknown, so they may.
     */
    public function isEligible(int $storeId, int $customerId = 0, string $email = ''): bool
    {
        if (!$this->isAvailable($storeId)) {
            return false;
        }
        if ($customerId <= 0) {
            return true;
        }
        if ($this->objectManager->get(self::CODES)->hasOrders($email, $customerId)) {
            return false;
        }
        $websiteId = (int)$this->storeManager->getStore($storeId)->getWebsiteId();

        return !$this->objectManager->get(self::SUBSCRIBER_FACTORY)->create()
            ->loadByCustomer($customerId, $websiteId)->isSubscribed();
    }

    /**
     * What the offer box shows, as Newsletter Coupon's popup words it: title, text, button and small
     * print with {{discount}} filled in, the rule's label for the store view (its conditions), the
     * subscribe address and the popup's pause in days.
     *
     * @return array<string, mixed>
     */
    public function getContent(int $storeId): array
    {
        if (!$this->isAvailable($storeId)) {
            return [];
        }
        $config = $this->objectManager->get(self::CONFIG);
        $discount = $this->objectManager->get(self::DISCOUNT);
        $ruleId = (int)$config->getRuleId($storeId);
        $content = [];
        foreach (['title', 'text', 'button', 'note'] as $field) {
            // same as Newsletter Coupon's popup: default texts translated, typed ones as typed
            $text = (string)$config->getPopup($field, $storeId);
            $content[$field] = $discount->fill($text !== '' ? (string)__($text) : '', $ruleId, $storeId);
        }
        $rule = $this->objectManager->get(self::RULE_FACTORY)->create();
        $content['rules'] = trim((string)$rule->getResource()->getStoreLabel($ruleId, $storeId));
        $content['repeatDays'] = max(0, (int)$config->getPopup('repeat_days', $storeId));

        return $content;
    }
}
