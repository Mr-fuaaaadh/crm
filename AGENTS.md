# AI Agent Instructions

These instructions apply to the entire repository.

## Project

- Perfex CRM / CodeIgniter PHP application.
- Local Docker URL: http://localhost:8080/
- Customer login: /authentication/login
- Admin login: /admin/authentication
- Runtime: PHP 8.2 with Apache and MariaDB 10.11.
- Brand source of truth: https://truefoxaiinc.com/

## Change rules

1. Inspect the relevant controller, model, view, helper, hook, and asset before editing.
2. Preserve authentication, authorization, CSRF, escaping, validation, hooks, and translations.
3. Prefer changes in application/, modules/, assets/css/custom.css, or a custom module.
4. Do not edit application/vendor/, modules/*/vendor/, or system/ unless explicitly required and no supported extension point exists.
5. Do not overwrite uploads, backups, production credentials, or unrelated local changes.
6. Never commit .env, SQL dumps, API keys, passwords, tokens, customer data, or logs.
7. Before schema/data migrations, create a database backup and make migrations reversible where practical.
8. Keep brand copy consistent with Truefox AI Inc.; verify current public claims against the company website when web access is available.
9. Use environment variables for machine/container-specific configuration. Keep safe local fallbacks working.
10. Make the smallest complete change and document manual deployment steps.

## Required verification

- Run php -l on every edited PHP file.
- Run docker compose config after changing Docker files.
- For UI work, verify desktop/mobile behavior and preserve form submission.
- Verify public changes at /authentication/login.
- Verify admin changes at /admin/authentication.
- Test database changes against a disposable or backed-up database.
- Report changed files, tests, and remaining risk.

## Docker workflow

1. Copy .env.example to .env.
2. Run docker compose up -d --build.
3. Run docker compose ps.
4. Use docker compose logs -f app for logs.

Before docker compose down -v, explicitly confirm that the disposable Docker database can be deleted.
