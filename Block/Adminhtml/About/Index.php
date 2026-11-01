<?php
/**
 * SMCstylus_OrderNumberFormat – About page block.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-order-number-format
 */

declare(strict_types=1);

namespace SMCstylus\OrderNumberFormat\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_OrderNumberFormat';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-hashtag';
    }

    /**
     * @inheritdoc
     */
    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'smc_ordernumber']);
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        return [
            [
                'label' => (string)__('What it does'),
                'items' => [
                    ['icon' => 'ri-hashtag', 'title' => (string)__('Shorter order numbers'), 'text' => (string)__('Sets how many digits the counter of order, invoice, shipment and credit memo numbers has (Magento uses 9).')],
                    ['icon' => 'ri-shield-check-line', 'title' => (string)__('Existing numbers stay'), 'text' => (string)__('Only new numbers use the new length; numbers already issued do not change.')],
                ],
            ],
        ];
    }
}
