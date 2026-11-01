<?php
/**
 * SMCstylus_OrderNumberFormat – configuration reader.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-order-number-format
 */

declare(strict_types=1);

namespace SMCstylus\OrderNumberFormat\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;

class Config
{
    public const MIN = 4;
    public const MAX = 12;
    public const DEFAULT = 7;
    public const PATH = 'smc_ordernumber/general/digits';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    /**
     * @return int digits of the counter, always within MIN..MAX
     */
    public function digits(): int
    {
        $v = (string)$this->scopeConfig->getValue(self::PATH);

        return ctype_digit($v) ? max(self::MIN, min(self::MAX, (int)$v)) : self::DEFAULT;
    }

    /**
     * @return string sprintf pattern for prefix, counter, suffix
     */
    public function pattern(): string
    {
        return "%s%'." . str_pad((string)$this->digits(), 2, '0', STR_PAD_LEFT) . 'd%s';
    }
}
