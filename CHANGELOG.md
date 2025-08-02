# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- ERP data synchronization improvements with customer filtering and sales representative options
- User activity tracking with online presence indicators and last activity timestamps
- Order refund logic in OrderObserver with observed behavior pattern
- Sales representative filter to dashboard quotations and turnover calculations
- Bulk file download functionality with error handling, authorization checks, and automatic cleanup of old zip files
- Bulk file selection mode in file management UI
- Sales department field to ERPCustomer model and related resources
- Order cancellation feature with updated UI icons
- Filter for open quotations
- Command for thumbnail generation
- Tests for OrderObserver

### Changed
- Dashboard now pre-filters customers on backend instead of client-side
- Forum thread publishing now allows both ADMIN and STAFF roles
- Upgraded to Laravel 12

### Fixed
- ERP scheduled orders sync now uses correct DOCNUM field instead of document_number
- Corrected wording in order confirmation message for clarity (#575)
- Various test fixes

## [Previous Releases]

_Previous changelog entries will be added as historical releases are documented._