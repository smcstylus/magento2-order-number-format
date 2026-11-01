<div align="center">

# Order Number Format

**A Magento 2 module that sets how many digits the counter of order, invoice, shipment and credit memo numbers has, from the admin.**

[![Magento](https://img.shields.io/badge/Magento-2.4.6%20–%202.4.6--p15%20tested-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.4-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)

[What it does](#what-it-does) · [Requirements](#requirements) · [Install](#install) · [Configuration](#configuration)

<a href="media/readme/settings.png"><img src="media/readme/settings.png" alt="The Order Number Format setting: Number of Digits, with its help text" width="900"></a>

<sub>Stores → Configuration → SMCstylus → Order Number Format: one setting, the number of digits.</sub>

</div>

---

## What it does

| | |
| --- | --- |
| **Shorter numbers** | Magento builds every number from a prefix and a 9-digit counter. This module lets you choose 4 to 12 digits; the default is 7. |
| **All document types** | Orders, invoices, shipments and credit memos use the same setting. |
| **Nothing is rewritten** | Only new numbers use the new length. Numbers already issued never change. |

With the store prefix `72` and 7 digits the counter value 969 gives `720000969`; with 9 digits it gives `72000000969`.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.6 or later (tested up to 2.4.6-p15)
- PHP 8.1 – 8.4 (tested on 8.1)
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) 1.19.0 or later
- Magento's sales sequence module, which ships with Magento

## Install

```bash
composer require smcstylus/module-order-number-format
bin/magento module:enable SMCstylus_OrderNumberFormat
bin/magento setup:upgrade
bin/magento setup:di:compile   # production mode
bin/magento cache:flush
```

Update: `composer update smcstylus/module-order-number-format`, then `setup:upgrade`, `setup:di:compile`, `cache:flush`.

## Configuration

**Stores → Configuration → SMCstylus → Order Number Format → Numbering → Number of Digits** (global scope). A whole number from 4 to 12; empty or "Use system value" means 7. Anything else is refused on save.

<a href="media/readme/about.png"><img src="media/readme/about.png" alt="The About page of the module in the admin, with what it does and its technical details" width="900"></a>

<sub>SMCstylus Tools → Order Number Format → About: version, requirements and a link to the setting.</sub>

## Uninstall

```bash
bin/magento module:disable SMCstylus_OrderNumberFormat
bin/magento setup:upgrade
```

Left behind: the setting `smc_ordernumber/general/digits` in `core_config_data`. New numbers go back to Magento's 9 digits; numbers already issued stay as they are.

## Where things are

- **SMCstylus Tools → Order Number Format** — Settings, About
- **Stores → Configuration → SMCstylus → Order Number Format**

## Links

- Repository: <https://github.com/smcstylus/magento2-order-number-format>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-order-number-format/issues>

## License

MIT. See [LICENSE](LICENSE).

© Mihai Calin Simion · [simion.mihai.calin@gmail.com](mailto:simion.mihai.calin@gmail.com) · [smcstylus.com](https://smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
