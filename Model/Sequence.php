<?php
/**
 * SMCstylus_OrderNumberFormat – sequence with a configurable number of digits.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-order-number-format
 */

declare(strict_types=1);

namespace SMCstylus\OrderNumberFormat\Model;

use Magento\Framework\App\ResourceConnection as AppResource;
use Magento\SalesSequence\Model\Meta;
use Magento\SalesSequence\Model\Sequence as MagentoSequence;

/**
 * Magento's sequence, only the zero padding comes from the configuration instead of the fixed 9 digits.
 */
class Sequence extends MagentoSequence
{
    public function __construct(Meta $meta, AppResource $resource, Config $config)
    {
        parent::__construct($meta, $resource, $config->pattern());
    }
}
