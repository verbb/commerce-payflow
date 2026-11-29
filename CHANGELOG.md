# Changelog

## Unreleased

### Changed
- Payflow payments are now sent in the order's payment currency instead of always the primary currency. Stores that accept more than one currency should check their Payflow account supports each one.
- Payflow captures and refunds now send the currency of the original transaction, and test mode no longer removes the currency.

### Fixed
- Fixed two high-severity payment integrity vulnerabilities.

## 3.0.4 - 2026-11-29

### Added
- Added docs for changing the Comment1 and Comment2 values sent to Payflow. ([#3](https://github.com/verbb/commerce-payflow/issues/3))

### Changed
- Now requires Commerce Omnipay `4.2.0+`.

## 3.0.3 - 2026-10-17

### Fixed
- Fixed a gateway class reference that could fail on case-sensitive filesystems.

## 3.0.2 - 2023-09-19

### Changed
- New plugin icon.

## 3.0.1 - 2022-11-15

### Fixed
- Fix `populateFromPaymentSource()` function definition. (thanks @mmoss128).

## 3.0.0 - 2022-10-14

### Changed
- Now requires PHP `8.0.2+`.
- Now requires Craft `4.0.0+`.
- Now requires Commerce `4.0.0+`.

## 2.1.2 - 2023-03-22

### Fixed
- Fix incorrectly hard-coding `AUD` as payment currency.

## 2.1.1 - 2020-08-05

### Fixed
- Fix fatal error when using an invalid card, and saving as a payment source.

## 2.1.0 - 2020-05-16

### Added
- Add support for Commerce 3.0+

## 2.0.0 - 2019-03-23

### Added
- Gateway settings can be set to environment variables.

### Changed
- PayPal Payflow for Craft Commerce now requires Craft 3.1.5 or later.
- PayPal Payflow for Craft Commerce now uses Omnipay v3.

## 1.0.2 - 2018-11-23

### Added
- Add support for payment sources 

## 1.0.1 - 2018-11-23

### Fixed
- Remove CP sections

## 1.0.0 - 2018-11-23

- Initial release.
