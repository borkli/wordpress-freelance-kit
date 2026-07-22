# WordPress Kit

A reusable WordPress block-theme kit for building polished small-business websites. The project is designed as a portfolio and production starter: shared section patterns, Full Site Editing templates, style tokens, and local development tooling live in one place.

## Purpose

WordPress Kit is not a client website and not a static HTML prototype. It is a WordPress-native toolkit for assembling demo pages and adapting them into real projects:

- reusable homepage and landing-page sections;
- offer carousels, service grids, proof blocks, CTA sections, and page recipes;
- industry-oriented template packs;
- style tokens for typography, color, spacing, surfaces, and buttons;
- a local WordPress runtime for visual QA and editor checks.

The repository is public as a portfolio artifact. It intentionally contains source code, demo copy, and placeholder assets only. Real client content, credentials, production data, and private configuration must stay out of the repository.

## Repository Layout

```text
themes/wordpress-kit/   WordPress block theme source
docs/                   Architecture and kit planning notes
scripts/                Local development helpers
local/                  Ignored local WordPress runtime
.codex/                 Ignored local agent notes
```

The theme source, text domain, asset handles, and pattern namespace use `wordpress-kit`. The public theme name is `WordPress Kit`.

## Local Runtime

The clean local demo contour runs from `local/wordpress-kit` and uses the theme source from `themes/wordpress-kit`.

```bash
./scripts/start-wordpress-kit.sh
```

Open:

- Site: `http://localhost:8084`
- WordPress admin: `http://localhost:8084/wp-admin`

Local credentials are intentionally not documented in this public repository. Create or reset a local administrator with WP-CLI when needed:

```bash
wp --path=local/wordpress-kit user create USERNAME EMAIL --role=administrator --prompt=user_pass
```

## Development Notes

- Keep WordPress core, uploads, local databases, and generated runtime files untracked.
- Make durable theme changes in `themes/wordpress-kit`.
- Use WordPress block markup and `theme.json` before adding custom JavaScript.
- Treat public-facing text and demo assets as portfolio material: no real client data, private prices, staff names, domains, or credentials.
- Verify visible changes in the local WordPress runtime and the Site Editor when relevant.

## Current Demo Surface

The current home page demonstrates a general business website kit:

- a portfolio-ready hero section;
- three carousel-style offer sections;
- a compact services/proof/lead-flow grid;
- a blue/cyan visual system with light glass surfaces.

Additional vertical packs can be added as separate page recipes without turning this repository into a one-off client site.

## Theme Identity

- Public theme name: `WordPress Kit`
- Author: `Ilia Borisov`
- Author link: `https://t.me/bork_li`
- Current theme version: `0.2.0`
