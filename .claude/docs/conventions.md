# Conventions

- Type names `crypto_<network>_<name>`; classes are flat and prefixed by network where the value-object name is
  generic (`BitcoinAddressType`, `XrpDestinationTagType`, `BitcoinCashCashAddressType`).
- Tests carry the literal column length per type, so a changed `MAX_LENGTH` fails the type test.
- `Samples::strings()` rows: `[name, canonical sample, literal length, BAD_STORED, value at the longest form]`; the
  length test checks `mb_strlen` of the longest form against the literal and `MAX_LENGTH`.
- The integration entity (`Support/{Orm,Odm}/Wallet`) maps Bitcoin, CashAddr, EVM, TON and destination tag columns.
- `EveryCryptoClassHasATypeTest` discovers value objects under vo-crypto's `src` (skipping `Internal\`, abstract
  classes, enums, interfaces) and expects exactly 10.
