# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.41] - 2026-08-12
### Fixed
- Upgrade scripts restoring the shop context without the shop or shop group ID
- Build checkout payment option module names from the module name

## [1.0.40] - 2026-10-11
### Fixed
- Fix orders stuck in pending state by locking event handling per cart

## [1.0.39] - 2026-30-10
### Fixed
- Prevent duplicate order creation and strengthen race condition locking

## [1.0.38] - 2026-14-10
### Fixed
- Issues regarding multistore
- Showing configuration fields when module is disabled
- Orders created by webhook without status and transaction
- Align PrestaShop module with marketplace standards and validation requirements

## [1.0.37] - 2026-24-09
### Fixed
- Voucher discounts being counted twice in payment validation when combined with quantity-based pricing
### Added
- Enable/Disable save card option

## [1.0.36] - 2026-03-09
### Fixed
- Fix rounding of shopping cart line items sent in the payment request
### Changed
- Group all card payment options under a single payment button on the hosted checkout by default for new installations

## [1.0.35] - 2026-10-08
### Changed
- Regular maintenance updates to enhance the integrity and security of the integration
- Update the Sofinco payment method name on the checkout
### Fixed
- Fix Credit card and hosted checkout labels for non-default languages

## [1.0.34] - 2026-30-07
### Fixed
- Display correct payment method label on capture-confirmation state transition
- Add the module key

## [1.0.33] - 2026-17-07
### Fixed
- Calculate the shipping cost for the free shipping voucher
- Payments with Mealvouchers method when shipping is not free

## [1.0.32] - 2026-25-06
### Added
- Add showResultPage parameter

## [1.0.31] - 2026-15-06
### Fixed
- Fixed: CAWL order panel not displaying on PrestaShop 1.7.5.x

## [1.0.30] - 2026-09-06
### Fixed
- Fixed: CAWL logo

## [1.0.29] - 2026-21-05
### Fixed
- Add compatibility between PrestaShop <=1.7.5.2 and PS Checkout 7.4.4.1 (Remove PS shared decimal library)

## [1.0.28] - 2026-08-05
### Fixed
- Fix CB logo

## [1.0.27] - 2026-27-04
### Fixed
- Fix one-cent payload total drift
- Fix partial capture error

## [1.0.26] - 2026-27-04
### Added
- Added module dependencies and compatibility with PrestaShop Validator

## [1.0.25] - 2026-15-04
### Fixed
- Remove CREATED operations from the operations display on the order details page
### Changed
- Correct display of payment method name for split payment transactions
### Added
- Add a retry mechanism for updating order status to Paid for captured webhooks

## [1.0.24] - 2026-06-04
### Changed
- Separate shipping costs from product line items in the API request
- Update plugin title and description

## [1.0.23] - 2026-31-03
### Added
- Added: Support of Illicado payment method

## [1.0.22] - 2026-26-03
### Fixed
- Order incorrectly set to "Payment error" when delayed payment confirmation webhook arrives for an already created order

## [1.0.21] - 2026-10-03
### Added
- Deleting a consumer’s stored token from their account now also deletes the token on the payment platform

## [1.0.20] - 2026-26-02
### Updated
- Branding of Pledg changed to Sofinco

## [1.0.19] - 2026-26-01
### Fixed
- Fix checkout styling on mobile devices
### Improved
- Improve exemptions capabilities

## [1.0.18] - 2025-26-12
### Fixed
- Fix incorrect tax calculation in webhook order creation

## [1.0.17] - 2025-22-12
### Improved
- Group all identical items in shopping cart details
### Fixed
- Correctly display transaction details in order after a manual capture has been triggered.

## [1.0.16] - 2025-05-12
### Improved
- Data mapping to flag correctly exemptions requests to 3-D Secure.

## [1.0.15] - 2025-01-12
### Added
- Add new payment method : Pledg
### Fixed
- Fix iframe rendering on mobile phones
- Fix order total not being updated when customer adds/removes gift wrapping
- Change tokenizer preproduction URL to production

## [1.0.14] - 2025-14-11
### Fixed
- Fix being able to delete default logo when upgrading from earlier version

## [1.0.13] - 2025-13-11
### Added
- Add reverting to default logo in payment methods settings page

## [1.0.12] - 2025-30-10
### Changed
- Update configuration guidelines
- Fix transaction operations having wrong status
- Fix wrong price being recorded in database when non-default currency is used on checkout
- Fix secret fields not being masked when wrong webhook key is entered
- Fix expected transaction ID format

## [1.0.11] - 2025-10-10
### Added
- Add masking API credential values
- Fix showing Mealvoucher on hosted checkout
- Fix DB transaction caching
- Fix uninstall error

## [1.0.10] - 2025-28-08
### Added
- Add configuration to send webhook url in payloads

## [1.0.9] - 2025-22-08
### Changed
- Fix wrong shipping calculation upon clicking back and changing shipping carrier

## [1.0.8] - 2025-13-08
### Changed
- Add null checking in liability/exemption chain

## [1.0.7] - 2025-11-08
### Changed
- Add missing translations

## [1.0.6] - 2025-24-07
### Changed
- Remove extension validation for template filename
- Implement omit order item details button and logic
- Fix order total webhook issue

## [1.0.5] - 2025-01-07
### Changed
- Implement new payment method : Mealvouchers
- Implement new payment method : Chèque-Vacances Connect (CVCO)

## [1.0.4] - 2025-14-04
### Changed
- Update plugin translations

## [1.0.3] - 2025-31-03
### Added
- Add 3DS exemption types to the plugin

## [1.0.2] - 2025-21-03
### Changed
- Fix issue with submit button not being deactivated when card fields are not added on checkout

## [1.0.1] - 2025-25-02
### Changed
- Update payment gateway API base URL

## [1.0.0] - 2024-11-12
### Added

- First major version of the Cawl plugin
