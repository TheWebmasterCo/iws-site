# Working in this repo

- WordPress block theme (`theme/`) + blocks plugin (`plugin/`). Read README.md for layout and conventions.
- Every custom block is dynamic (`render.php`), apiVersion 3, category `iws`, text domain `iws-blocks`. Theme text domain is `iws`.
- Front-end JS: Interactivity API only. Never add jQuery or a slider/animation library.
- PHP prefixes: `iws_theme_` (theme), `iws_blocks_` (plugin), `$iws_` for local variables in render.php.
- Match the IWS Brand Sheet 100% wherever it specifies a value (colors, button CSS, padding, tracking, weights). Never approximate; any value the sheet doesn't define must be flagged for approval, not invented silently.
- Approved additions to the brand sheet (approved by Patrick, 2026-11-28): Gold Ink `#735E0F` (small gold text on light backgrounds) and Cream `#F7F2E6` (alternating section background). These count as brand values. Also approved by Patrick (2026-12-16): pill buttons (radius 999px, 20px × 32px padding) on every button, gold and red; wide size 1400px with side padding clamp(20px, 4vw, 72px); Body 18px, Lead up to 23px, Heading 2 up to 46px, menu links 18px (raised from 17.5px, 2026-12-17).
- Brand rules come from the IWS Brand Sheet: Lato only; gold primary button, red secondary; Gold Ink (#735E0F) for small gold text on light backgrounds; no words like transform, skyrocket, empower, unlock, journey, abundance in UI copy.
- Author for the theme, plugin and package metadata: **The Webmaster Company**, https://webmaster.company.
- Schema and semantics are a requirement on every block, template and pattern, not an afterthought:
  - Semantic HTML first: landmarks (`header`, `nav` with `aria-label`, `main`, `article`, `aside`, `footer`), one `h1` per page, headings in order, lists as `ul/ol`, dates in `<time datetime>`, figures in `<figure>`, real `<button>`s and links. Content must make sense with CSS off.
  - Rank Math owns the site-wide JSON-LD graph (Organization, WebSite, WebPage, Article, BreadcrumbList, Person). Never print a competing graph or duplicate those types.
  - A block that represents a schema.org entity (VideoObject, FAQPage, PodcastEpisode, Book, Event, Course, Review…) registers a handler in `plugin/inc/schema.php` (`iws_blocks_schema_handlers`). Its nodes join Rank Math's graph via `rank_math/json_ld` (linked with `isPartOf` to the WebPage) and print on their own when Rank Math is off. Collect from block attributes, never from rendered HTML.
  - Emit a node only when its required properties exist (e.g. VideoObject needs name, thumbnailUrl, uploadDate); the editor must tell editors what's missing.
  - No markup for content that isn't visible on the page, and no self-serving review/rating markup (Google ignores it and can penalize it).
  - Content hidden behind interaction (click-to-load video, collapsed FAQ answers) must still be in the HTML or described in schema, so crawlers and AI tools can read it.
- Before finishing a change: `npm run build && npm run lint` must pass.
