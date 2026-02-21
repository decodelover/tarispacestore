# Contributing Guide

Thanks for contributing to Tari Space Store.

## Repository

Primary repository:
- `https://github.com/decodelover/tarispacestore`

## Workflow

1. Fork repository
2. Create branch from `main`
3. Make focused changes
4. Run local checks
5. Commit with clear message
6. Open pull request

## Branch Naming

Examples:
- `feature/product-badges`
- `fix/user-delete-csrf`
- `docs/readme-update`

## Commit Style

Use concise prefixes:
- `feat:`
- `fix:`
- `docs:`
- `refactor:`
- `chore:`

Examples:
- `feat: add admin edit-user page`
- `fix: enforce csrf on user actions`
- `docs: refresh installation and quick start guides`

## Code Rules

- Keep changes minimal and scoped
- Prefer prepared SQL statements
- Validate and sanitize input
- Use CSRF checks for state-changing POST actions
- Preserve separate admin/customer auth architecture

## Local Validation Before PR

- PHP lint check:

```bash
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

- Manual smoke test:
  - storefront home and products
  - admin login
  - product CRUD
  - user edit/suspend/delete flow

## Database Changes

If schema/data changes:
- Update `database.sql`
- Document change in `CHANGELOG.md`
- Mention migration impact in PR description

## Documentation Updates

When behavior changes, update related docs:
- `README.md`
- `INSTALLATION.md`
- `QUICK_START_GUIDE.md`
- `FEATURES_GUIDE.md`
- `UPGRADE_SUMMARY.md`

## Security Notes

Do not commit:
- real SMTP passwords
- secret keys
- local machine-specific private config

## Pull Request Checklist

- [ ] Scope is clear
- [ ] Lint passes
- [ ] No debug leftovers
- [ ] Docs updated where needed
- [ ] Changelog updated for user-visible behavior
