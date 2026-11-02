<?php
/**
 * SMCstylus_CartReminder – How long the reminder stays away after closing.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-cart-reminder
 */
declare(strict_types=1);

namespace SMCstylus\CartReminder\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Pause implements OptionSourceInterface
{
    /**
     * Values in minutes.
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 30, 'label' => __('30 minutes')],
            ['value' => 60, 'label' => __('1 hour')],
            ['value' => 120, 'label' => __('%1 hours', 2)],
            ['value' => 180, 'label' => __('%1 hours', 3)],
            ['value' => 360, 'label' => __('%1 hours', 6)],
            ['value' => 720, 'label' => __('%1 hours', 12)],
            ['value' => 1440, 'label' => __('%1 hours', 24)],
        ];
    }
}
