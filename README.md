# WordPress Freelance Kit

Reusable WordPress block-theme starter for fast small-business websites.

## Purpose

This repository is intended to hold reusable theme source, block patterns, style variations, setup scripts, and documentation for freelance website projects. WordPress core is used only as a local runtime and is not tracked in Git.

## Local Runtime

- WordPress core: `local/wordpress`
- Theme source: `themes/freelance-kit`
- Local URL: `http://localhost:8082`
- Local database: `wp_freelance_kit_local`
- Local MySQL user: `root` with no password, created by Homebrew for local development
- PHP runtime used for WordPress work: `/opt/homebrew/opt/php@8.3/bin/php`
- Local development plugin: `Create Block Theme`

## Commands

```bash
./scripts/start-local-wp.sh
```

Open:

- Site: `http://localhost:8082`
- Admin: `http://localhost:8082/wp-admin`

Local admin account:

- Username: `admin`
- Password: `local-admin-12345`

These credentials are for the local development contour only.

## Repository Shape

```text
themes/freelance-kit/   Custom block theme source
docs/                   Product and implementation documentation
scripts/                Local development helpers
local/                  Untracked WordPress runtime
.codex/                 Untracked agent project memory
```

## Kit Direction

Each business vertical should be represented by a page recipe, reusable block patterns, copy/content placeholders, and optional style variations. The first vertical target is a dental clinic website.

## Current Vertical

The first implemented vertical is a medical clinic toolkit. See `docs/medical-kit.md`.
