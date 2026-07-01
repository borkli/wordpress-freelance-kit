# Kit Blueprint

## What A Vertical Kit Contains

A vertical kit is a reusable package for one business category. It should include:

- Page recipe: recommended pages, section order, and which pages deserve dedicated templates.
- Block patterns: ready-to-insert page sections for the home page and inner pages.
- Design system: color tokens, typography, spacing, radii, shadows, gradients, focus states, and motion.
- Client brand adapter: how to turn one client brand color into a full usable palette.
- Content model: entities that may need structured editing, such as services, doctors, properties, products, prices, or testimonials.
- Interactive components: menu, filters, cards, buttons, accordions, forms, and mobile states.
- Asset guide: image direction, aspect ratios, icon style, and photo rules.
- Conversion flow: primary CTA, secondary CTA, form fields, and thank-you behavior.
- SEO basics: title patterns, common service pages, FAQ topics, and local-business schema notes.
- Plugin assumptions: forms, SEO, custom fields, ecommerce, or booking plugins when needed.
- QA checklist: responsive checks, form checks, admin-editability checks, performance, and accessibility.

## First Five Portfolio Verticals

1. Dental clinic.
2. Real estate agency.
3. Legal or consulting firm.
4. Beauty salon.
5. Small shop or catalog.

## Dental Clinic Starter Recipe

Recommended pages:

- Home.
- Services.
- Service detail.
- Doctors.
- Prices.
- Reviews.
- Contacts.

Recommended home sections:

- Header with phone and appointment CTA.
- Hero with trust signal and booking CTA.
- Service categories.
- Doctor cards.
- Before/after or treatment outcomes.
- Pricing preview.
- Reviews.
- FAQ.
- Contact and map section.

## Medical Clinic Starter Recipe

See `docs/medical-kit.md` for the first healthcare vertical. It is designed to cover dentistry, diagnostics, private clinics, cosmetic medicine, and specialist practices from one reusable block-theme base.

## Reusable Screens

- `switch-cards`: three reusable medical carousel variants for promotions, hero offers, and treatment-program highlights. The pattern includes image-led slides, dot navigation, hover/focus arrows, autoplay, and lightweight vanilla JavaScript through `data-fk-switcher` without a carousel dependency.
