# WordPress Kit Blueprint

## Product Shape

WordPress Kit is a reusable block-theme system for small-business websites. It should help a developer or studio assemble a polished website quickly while keeping the result editable in WordPress.

The kit is organized around three reusable layers:

- Base theme: `theme.json`, typography, color tokens, spacing, buttons, surfaces, header/footer parts, and shared CSS.
- Section library: reusable hero sections, carousels, service grids, proof blocks, price previews, FAQs, contact sections, and CTA blocks.
- Vertical packs: optional page recipes and pattern groups for specific business categories.

## What A Vertical Pack Contains

A vertical pack should be a recipe, not a separate one-off product. Each pack should include:

- recommended pages and section order;
- reusable block patterns for home and inner pages;
- copy placeholders that avoid real client data;
- asset direction and image aspect ratios;
- conversion flow: primary CTA, secondary CTA, and form intent;
- plugin assumptions for forms, SEO, bookings, ecommerce, or custom fields;
- QA checklist for responsiveness, editability, contrast, performance, and accessibility.

## Portfolio-Ready Starter Verticals

Good first portfolio packs:

1. Service business.
2. Healthcare and wellness.
3. Real estate.
4. Legal or consulting.
5. Beauty and personal care.
6. Local shop or catalog.
7. Education or courses.

Each vertical should reuse the same theme foundation and add only the patterns, page recipes, and content assumptions that make that vertical useful.

## Shared Section Library

Current shared sections:

- `hero-service`: a general business hero with offer copy and trust/proof points.
- `switch-cards`: three carousel-style layouts for campaigns, service packages, and process stories.
- `services-grid`: compact cards for services, proof, and lead flow.

Future shared sections should prioritize:

- pricing/offer tables;
- testimonials and proof bands;
- contact and form sections;
- FAQ and accordion sections;
- gallery and before/after layouts;
- location/map blocks;
- portfolio/case-study cards;
- reusable headers and footers.

## Quality Bar

Every public demo page should pass these checks before being treated as portfolio-ready:

- no real client content, credentials, private domains, or production data;
- no prompt-like or implementation-explainer copy in public sections;
- consistent color system, spacing, radius, and button hierarchy;
- stable desktop and tablet layouts;
- WordPress editor compatibility;
- local smoke check with loaded assets and no visible broken blocks.
