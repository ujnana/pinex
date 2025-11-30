# Changelog

All notable changes to `pinex` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 2025-11-30

### Added
- Initial release of Pinex component library
- **Button Component** with multiple variants (primary, secondary, success, danger, warning)
- **Modal Component** with backdrop and escape key support
- **Input Component** with validation and error states
- **Card Component** with header, body, and footer slots
- **Table Component** with shadcn/ui inspired design
  - Table with header, body, and footer support
  - Configurable sizes (sm, md, lg)
  - Bordered and hoverable options
  - Table row, head, and cell sub-components
- Comprehensive documentation in Indonesian
- **Tailwind CSS v4 support** with CSS-based configuration
- Livewire 3 support
- Laravel 11+ and 12 support
- MIT License

### Changed
- Updated all components to use Tailwind v4 slash notation for opacity
- Minimum Laravel version changed to 11.0
- Minimum Tailwind CSS version changed to 4.0
- Modal backdrop now uses `bg-black/50` instead of `bg-black bg-opacity-50`

### Documentation
- Complete README with usage examples
- Detailed component documentation
- Demo files for all components
- Table component detailed documentation (docs/TABLE.md)
- **Tailwind v4 migration guide** (TAILWIND_V4.md)
- Publishing guide for Packagist (PUBLISHING.md)

### Requirements
- PHP 8.1+
- Laravel 11.0+
- Livewire 3.0+
- Tailwind CSS 4.0+

[Unreleased]: https://github.com/ujnana/pinex/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/ujnana/pinex/releases/tag/v1.0.0
