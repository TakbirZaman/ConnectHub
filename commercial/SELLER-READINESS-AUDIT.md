# Commercial readiness audit

Audit date: 2026-12-03  
Scope: README, database connection configuration and security helper. No PHP runtime or database tests were run.

## Product summary
Legacy plain-PHP/MySQL MVC social application with admin, user and moderator roles, posts, friends, feed and marketplace modules.

## Release blockers and risks
- Database credentials are hard-coded as local defaults in `config.php`. Move configuration to environment variables, fail safely when missing, and ensure secrets are never committed.
- Connection failure currently terminates with the raw database error. Log details privately and return a generic production error.
- The security helper implements CSRF and session-based brute-force tracking, but verify it is invoked on every state-changing route and that login/session setup uses secure cookie flags, strict mode and ID regeneration after authentication.
- Session-based brute-force counters can be bypassed across devices/IPs and may not provide durable centralized rate limiting. Add server-side throttling for production.
- Audit SQL queries for prepared statements, authorization for object IDs, output escaping, upload validation and password hashing.
- Add automated tests for CSRF rejection, session fixation, role boundaries, SQL injection resistance and cross-user object access.
- Provide a reproducible schema/seed process; README currently relies on importing SQL files manually.

## Commercial packaging
This is a legacy implementation. Position it as a learning/demo codebase or modernization project unless the security and maintenance baseline is brought up to date. Include exact PHP/MySQL versions and a clean install script.

## Status
**Not production-ready for customer data.** Configuration and security coverage need a full pass before a paid self-hosted release.
