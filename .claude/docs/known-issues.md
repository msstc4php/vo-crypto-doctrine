# Known issues

- Release order: vo-crypto `v0.1.0` must be pushed and tagged first; until then CI cannot resolve `^0.1`.
- `composer-local.json` and lock files are gitignored; never commit them.
- PHPStan 2.4.0 breaks Rector 2.9.2 on any file that touches DBAL classes ("array_values(): Argument #1 must be of type
  array, null given" in `PhpDocNodeResolver`). Locally pinned to 2.3.7 with `composer update phpstan/phpstan --with
  phpstan/phpstan:2.3.7`; a CI that resolves the newest tools hits the error until PHPStan or Rector ships a fix.
- `Evm\Address` stores `0x` plus the EIP-55 form; the all-lower vector `0xde709f...` is already its own EIP-55 form,
  so it is stored unchanged. Use an all-caps or prefix-less input (`0X5AAEB...`) to see the case rewrite.
- `Ton\Address::equals()` compares stored forms; raw and user-friendly forms of one account are different rows.
- ODM round trips (`OdmRoundTripTest`) skip without MongoDB; CI runs them against `mongo:7`.
