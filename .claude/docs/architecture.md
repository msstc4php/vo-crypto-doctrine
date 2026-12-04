# Architecture

Two independent branches, no shared code (`deptrac.yaml`: `Orm` and `Odm` have no rules, so neither may see the other;
`tools/check-autoload-isolation.php` and the CI jobs `orm-without-odm` / `odm-without-orm` prove it).

- `Orm\<Prefix><Class>Type` extends `vo-base-doctrine`'s `AbstractStringVoType`: `NAME`, `valueObjectClass()`,
  `columnLength()` (the value object's `MAX_LENGTH`). The `Odm` twin has no `columnLength()`.
- `Orm\TypeRegistrar` / `Odm\TypeRegistrar`: `registerAll()` (idempotent) and `types()`; same 10 keys, same order.
