<?php
/**
 * SMCstylus_CartReminder – The reminder popup.
 *
 * Cached with the page: it holds only the store view's settings. The cart comes from the
 * "cart" customer-data section and the right to the offer from "smc-cart-reminder", in the browser.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
declare(strict_types=1);

namespace SMCstylus\CartReminder\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use SMCstylus\CartReminder\Model\Config;
use SMCstylus\CartReminder\Model\Offer;

class Reminder extends Template
{
    /** @var array<string, mixed>|null */
    private ?array $offerContent = null;

    public function __construct(
        Context $context,
        private readonly Config $config,
        private readonly Offer $offer,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * A text of the popup: title, text, button, link.
     */
    public function getText(string $field): string
    {
        return $this->config->text($field, $this->storeId());
    }

    /**
     * The offer box's texts; empty when Newsletter Coupon's offer is not available on this store view.
     *
     * @return array<string, mixed>
     */
    public function getOffer(): array
    {
        return $this->offerContent ??= $this->offer->getContent($this->storeId());
    }

    public function getCheckoutUrl(): string
    {
        return $this->getUrl('checkout');
    }

    public function getSubscribeUrl(): string
    {
        return $this->getUrl('smcnewslettercoupon/subscribe/index');
    }

    /**
     * Settings for the popup's script.
     *
     * @return array<string, mixed>
     */
    public function getWidgetConfig(): array
    {
        $storeId = $this->storeId();
        $offer = $this->getOffer();

        return [
            'delay' => $this->config->delay($storeId),
            'exitIntent' => $this->config->exitIntent($storeId),
            'pauseMinutes' => $this->config->pause($storeId),
            'items' => $this->config->items($storeId),
            'offer' => $offer !== [],
            'offerUrl' => $offer !== [] ? $this->getSubscribeUrl() : '',
            'offerRepeatDays' => (int)($offer['repeatDays'] ?? 0),
            'newsletterDelay' => $this->offer->newsletterPopupDelay($storeId),
            'qtyText' => (string)__('Qty: %1'),
            'moreOne' => (string)__('+ 1 more product'),
            'moreMany' => (string)__('+ %1 more products'),
            'errorText' => (string)__('Something went wrong with the subscription.'),
        ];
    }

    /**
     * @inheritdoc
     */
    protected function _toHtml()
    {
        return $this->config->isEnabled($this->storeId()) ? parent::_toHtml() : '';
    }

    private function storeId(): int
    {
        return (int)$this->_storeManager->getStore()->getId();
    }
}
