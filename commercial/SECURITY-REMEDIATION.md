# Security remediation record

Audit date: 2026-12-03

## Implemented on this branch
- Database connection settings now read from hosting environment variables: `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME`.
- Local development retains the previous localhost/root/empty-password defaults.
- Production mode (`APP_ENV=production`) fails closed when any database setting is missing.
- Database connection failures are written to server-side logs; the HTTP response no longer exposes raw MySQL connection details.
- The connection still sets `utf8mb4` and loads the existing security helper after a successful connection.

## Production environment
Configure all five variables in the hosting platform's environment settings. Do not commit actual credentials. Use a dedicated least-privilege database user; do not deploy with the local root account.

## Remaining release work
- Run PHP lint and integration tests against a disposable MySQL database.
- Verify every route uses authentication and role/ownership authorization.
- Verify CSRF validation is applied to all state-changing requests and secure session cookie settings are configured before session startup.
- Review SQL queries, upload handling, password hashing and output escaping.
- Confirm supported PHP/MySQL versions and create a reproducible schema/seed setup.

## Verification boundary
The source update is committed on `commercial/security-hardening`. PHP lint, MySQL integration and browser tests have not been run.
