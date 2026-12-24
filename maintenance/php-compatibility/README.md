# Optional Zen Cart core patches for PHP compatibility

These maintenance diffs are separate from Merchant Feed Builder. No plugin installation edits Zen Cart, bundled dependencies or payment modules. The plugin works without these patches. Use the PHP range supported by your Zen Cart release for production. Prefer a current Zen Cart release where possible.

The patches address diagnostics actually seen in the test paths on the named releases. They do not certify an entire store for PHP 8.6. No changes were needed on Zen Cart 2.2.3.

- 2.0.0 through 2.0.2 cover SID use from PHP 8.4, is_integer, constructor returns and implicit nullability in core and bundled libraries. Where needed the database session handler methods come from Zen Cart 2.2.3.
- 2.1.0 and 2.1.1 cover constructor returns and, for 2.1.0, session handling.
- 2.2.1 and 2.2.2 cover constructor returns and session handling. Some returns occur in order total, shipping and payment modules. The change retains each early exit and removes its discarded value.

## Applying one patch manually

Back up the files and database. Work in a disposable copy of the exact matching release. Compare every change against installed customizations and overrides. Replace YOUR_ADMIN in the patch paths with the actual admin directory locally. Keep the patch outside the public web root.

From the store root, use the following commands with the matching local patch. Stop on a mismatched hunk. Never force a patch across versions.

```sh
git apply --check /path/to/matching.patch
git apply /path/to/matching.patch
```

Check login, session persistence, product editing, storefront, cart, checkout, shipping, payments and logs on staging before deployment. The feed tests do not exercise gateway transactions or a complete checkout. Vendor updates can replace library changes. Recheck after core upgrades.

To revert on an unchanged tree, use the same file with `git apply --reverse --check` and then `git apply --reverse`. Otherwise restore the backup.
