# cPanel fresh installation (CRM 3.4.1)

This installer is conditional on a reviewed, licensed, clean version 3.4.1 SQL baseline. The repository does not contain that baseline. Never use a live/customer database backup. Do not run against an existing CRM database.

1. Create a new empty MySQL database and dedicated user in cPanel; grant the user access to that database only.
2. Clone the tested branch into an empty document root. Enable HTTPS, PHP 8.2+ and the mysqli, mbstring, openssl and curl extensions. Verify CLI and Apache PHP versions separately.
3. Edit application/config/app-config.php locally: APP_BASE_URL (HTTPS with trailing slash), APP_DB_HOSTNAME, APP_DB_NAME, APP_DB_USERNAME, APP_DB_PASSWORD. Do not commit server credentials. This file is currently tracked; preserve local configuration when pulling code updates.
4. Obtain a clean version 3.4.1 SQL baseline from a fresh licensed installation. It must include core tables, migration version 341, system options, currencies and email templates, but no staff, staff permissions, customer, invoice, lead, project, task, ticket, session or autologin records. Review all other tables and settings for sensitive information and remove any data from other organizations. Use only trusted SQL without database-switching, destructive or administrative commands. The installer is not a SQL sandbox.
5. Save the SQL outside the public document root, normally ~/crm-initial.sql, with restricted permissions. Do not add it to Git.

Run from the application root:

    php bin/crm doctor
    php bin/crm install

If the SQL is at a different private path:

    php bin/crm install /absolute/private/path/clean.sql

Type INSTALL and enter administrator name, email and password. Password input requires an interactive terminal with stty/exec enabled. The script imports the trusted SQL, checks required tables and defaults, creates a per-installation encryption key and seeds role templates and the first admin. Role templates start without capabilities to avoid accidental privilege grants. The admin flag grants full administration access; configure roles and activate needed modules through the CRM UI after login.

The installer refuses a nonempty database. If an import fails, DDL may have partially committed. Do not rerun on that database; inspect the failure privately and use a new empty database for a clean retry. No automatic deletion/reset is implemented. Preserve the generated application/config/crm-install-key.php securely for the lifetime of the installed database. Never regenerate it for an existing installation.

After installation verify web login, permissions, session creation, HTTPS, Apache rewrite rules, denied access to .git/bin/SQL/config files, and writable folders under the web PHP process. Back up database and key privately. Module activation, automated updates/migrations and full runtime tests are not included in this installer. This branch has not been tested on a fresh database or cPanel host.
