# AI-Maintained CRM Guide

This repository is prepared for future maintenance with an AI coding agent. AGENTS.md contains binding working rules; this document explains the workflow for humans.

## Ask the AI with clear scope

Include the page/module, desired result or reference, whether database changes are allowed, whether the change affects customers/admin/both, and acceptance criteria.

Example request:

Update the customer login page to match the Truefox AI website. Keep authentication unchanged, support mobile, run PHP syntax checks, and verify through Docker.

## Expected AI workflow

1. Read AGENTS.md and inspect the implementation.
2. State the intended change and assumptions.
3. Modify only files in scope.
4. Preserve security controls and extension hooks.
5. Run syntax, container, and targeted runtime checks.
6. Summarize changes and verification.

## Environment

1. Copy .env.example to .env.
2. Put an optional SQL seed at docker/mysql/init/001-crm.sql for a fresh database.
3. Run docker compose up -d --build.
4. Open http://localhost:8080/.

SQL seeds and .env are ignored because they can contain credentials and customer data.

## Safe customization areas

- Views: application/views/
- Theme: application/views/themes/perfex/
- Controllers, models, helpers: application/
- Custom styling: assets/css/custom.css
- Feature modules: modules/
- Runtime configuration: environment variables and application/config/app-config.php

Avoid framework changes in system/ and dependency changes in vendor folders.

## Production note

The Compose setup is development-oriented. Production needs managed secrets, TLS through a reverse proxy, external backups, restricted database networking, monitoring, and an immutable deployment image.
