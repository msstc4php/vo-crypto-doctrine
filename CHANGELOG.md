# Changelog

## [0.1.0] - 2026-12-04

### Added

- 10 ORM and 10 ODM types, one per value object of `msstc4php/vo-crypto` ^0.1 (nine address classes and
  `Xrp\DestinationTag`), named `crypto_<network>_<name>`. ORM columns are `VARCHAR(MAX_LENGTH)` of the value object; the
  canonical value is stored.
- `Orm\TypeRegistrar` and `Odm\TypeRegistrar` (`registerAll()`, `types()`).
- A contract test that fails when a public value object of vo-crypto has no type.
