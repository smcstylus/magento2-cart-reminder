<?php
/**
 * SMCstylus_CartReminder – Settings, per store view.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
declare(strict_types=1);

namespace SMCstylus\CartReminder\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const PREFIX = 'smc_cart_reminder/';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::PREFIX . 'general/enabled', ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function delay(?int $storeId = null): int
    {
        return max(0, (int)$this->value('general/delay', $storeId));
    }

    public function exitIntent(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::PREFIX . 'general/exit_intent', ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Minutes the reminder stays away after it was closed.
     */
    public function pause(?int $storeId = null): int
    {
        return max(1, (int)$this->value('general/pause', $storeId));
    }

    public function items(?int $storeId = null): int
    {
        return max(1, min(10, (int)$this->value('general/items', $storeId)));
    }

    /**
     * A text: title, text, button, link. The default texts are translated; typed ones stay as typed.
     */
    public function text(string $field, ?int $storeId = null): string
    {
        $text = trim((string)$this->value('texts/' . $field, $storeId));

        return $text !== '' ? (string)__($text) : '';
    }

    private function value(string $path, ?int $storeId): mixed
    {
        return $this->scopeConfig->getValue(self::PREFIX . $path, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
