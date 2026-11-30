# Meros Foundations

Lean WordPress application boot and runtime services built on Illuminate
components, replacing `roots/acorn` without requiring Laravel Framework.

## Documentation

- [Foundations: boot, services, storage and WP-CLI](https://github.com/mirror-and-mountain/meros-docs/blob/main/foundations/README.md)
- [Shared testing and reusable test cases](https://github.com/mirror-and-mountain/meros-docs/blob/main/framework/testing/README.md)

Detailed documentation is maintained in [meros-docs](https://github.com/mirror-and-mountain/meros-docs).

## Testing before a pull request or release

From a source checkout with development dependencies, run `composer test` and
`composer test:integration` for core Illuminate service and WordPress boot coverage.
From a consuming theme, the equivalent commands are:

```sh
wp meros:test run meros-foundations
wp meros:test run meros-foundations --suite=integration
```

Integration runs require the dedicated WordPress test database, not the site's
database. Framework supplies reusable `settings`, `postTypes` and `integrations`
checks; see the [testing workflow](https://github.com/mirror-and-mountain/meros-docs/blob/main/framework/testing/README.md).
