# Known issues

- Release order: vo-crypto `v0.1.0` must be pushed and tagged first; until then CI cannot resolve `^0.1`.
- `composer-local.json` and lock files are gitignored; never commit them.
- Infection stays below its threshold while the registrars are empty (nothing to mutate or cover).
