<?php
/**
 * SMCstylus_OrderNumberFormat – validates the number of digits on save.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-order-number-format
 */

declare(strict_types=1);

namespace SMCstylus\OrderNumberFormat\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\LocalizedException;
use SMCstylus\OrderNumberFormat\Model\Config;

class Digits extends Value
{
    /**
     * @inheritdoc
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $v = trim((string)$this->getValue());
        if (!ctype_digit($v) || (int)$v < Config::MIN || (int)$v > Config::MAX) {
            throw new LocalizedException(
                __('Number of digits must be a whole number from %1 to %2.', Config::MIN, Config::MAX)
            );
        }
        $this->setValue($v);

        return parent::beforeSave();
    }
}
