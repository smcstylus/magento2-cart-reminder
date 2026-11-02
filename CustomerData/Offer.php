<?php
/**
 * SMCstylus_CartReminder – Private customer-data section "smc-cart-reminder".
 *
 * Whether this visitor may see the first-order offer. It depends on who is logged in, so it is
 * never part of the cached page: the browser loads it like the cart.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
declare(strict_types=1);

namespace SMCstylus\CartReminder\CustomerData;

use Magento\Customer\CustomerData\SectionSourceInterface;
use Magento\Customer\Model\Session;
use Magento\Store\Model\StoreManagerInterface;
use SMCstylus\CartReminder\Model\Config;
use SMCstylus\CartReminder\Model\Offer as OfferModel;

class Offer implements SectionSourceInterface
{
    public function __construct(
        private readonly Session $customerSession,
        private readonly StoreManagerInterface $storeManager,
        private readonly Config $config,
        private readonly OfferModel $offer
    ) {
    }

    /**
     * @return array{offer: bool}
     */
    public function getSectionData(): array
    {
        $storeId = (int)$this->storeManager->getStore()->getId();
        if (!$this->config->isEnabled($storeId)) {
            return ['offer' => false];
        }
        $customerId = (int)$this->customerSession->getCustomerId();
        $email = $customerId > 0 ? (string)$this->customerSession->getCustomer()->getEmail() : '';

        return ['offer' => $this->offer->isEligible($storeId, $customerId, $email)];
    }
}
