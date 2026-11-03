# Changelog

All notable changes to this project are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.1] - 2026-11-03

### Fixed

- The digits setting never applied: Magento creates its number sequences through the concrete `Magento\SalesSequence\Model\Sequence` class, not through the interface the module replaced, so new orders, invoices, shipments and credit memos still got 9 digits. The module now replaces the concrete class too. Numbers already issued do not change.

## [1.0.0] - 2026-11-01

First public release, under the MIT licence. Needs SMCstylus Main Core 1.19.0 or later.

### Added

- Admin setting "Number of Digits" (4 to 12, default 7) for the counter in order, invoice, shipment and credit memo numbers, validated in the browser and on save. 9 digits is Magento's own length.
- Menu section under SMCstylus Tools with Settings and About, ACL entries.
- Translations: en, ro, fr, de, it.
