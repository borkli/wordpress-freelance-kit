# WordPress Kit Architecture

## Purpose

WordPress Kit is a reusable block-theme starter for small-business websites. The repository should stay WordPress-native: Full Site Editing templates, template parts, `theme.json`, style variations, reusable block patterns, and lightweight progressive enhancement.

It is not a client website, a static HTML landing generator, or a place for private project data.

## Product Layers

1. Base theme system: `theme.json`, global style tokens, typography, spacing scale, shared CSS, editor styles, header/footer template parts, and common page templates.
2. Shared section library: reusable sections that work across industries, such as heroes, offer carousels, service cards, pricing tables, contact blocks, FAQs, reviews, galleries, banners, and CTA sections.
3. Vertical packs: optional industry-specific page recipes and pattern variants.
4. Style variations: alternative palettes and typography sets for different visual directions without duplicating every pattern.
5. Client adaptations: content, photos, exact contacts, maps, legal text, tracking, and deployment-specific settings. Client adaptations must not be committed to this public kit.

## Theme Identity

The public display name is `WordPress Kit`.

The theme folder, text domain, asset handles, and registered pattern namespace use `wordpress-kit`.

## Pattern Direction

Durable sections should be editable WordPress patterns:

- Pattern files live in `themes/wordpress-kit/patterns/`.
- Templates and page recipes live in `themes/wordpress-kit/templates/`.
- Header and footer variants live in `themes/wordpress-kit/parts/`.
- Pattern output should use serialized core block markup where possible.
- Raw HTML is acceptable only for controls that Gutenberg does not express cleanly. Prefer core block markup first, then progressive enhancement only when a real UX requirement cannot be solved by patterns, CSS, or core blocks.

The current `switch-cards` pattern ships three carousel-style variants:

1. Hero campaign: large image-led offer slides.
2. Offer cards: compact scrollable offer cards.
3. Story/process: scrollable step-by-step slides.

A future custom Gutenberg block may be added only when the pattern approach becomes too limited, for example if editors need repeatable slide controls, per-slide settings, or richer editor-side management.

## Public Repository Safety

The repository may be public if it contains only reusable source and demo material.

Do not commit:

- local admin passwords;
- `.env` files or database credentials;
- WordPress uploads from real projects;
- private client copy, domains, staff, prices, maps, licenses, or production assets;
- exported database dumps;
- generated local runtime files.

Use `local/wordpress-kit` only as an ignored local runtime.

## Development Workflow

Preferred workflow:

1. Check whether Site Editor database overrides exist before assuming file templates are active.
2. Make durable changes in theme files.
3. Use the editor/Create Block Theme workflow only when exported changes are brought back into the theme source.
4. Verify with WP-CLI, PHP lint, frontend smoke checks, and a browser screenshot for visible changes.

## References

- WordPress Community Themes: production-oriented examples of block themes built for the WordPress theme directory.
- WordPress Block Theme Examples: focused examples for block theme features.
- Create Block Theme: useful for exporting editor changes, assets, style variations, and export-ready block markup.
- Template kit marketplaces: useful product references for packaging page templates and reusable section groups.
