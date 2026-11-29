# IWS Site

Block theme and custom blocks for **Integrated Wealth Systems**: a clean rebuild with no Elementor, no jQuery and no inherited WordPress bloat.

| Folder | Installs to | What it holds |
|---|---|---|
| `theme/` | `wp-content/themes/iws` | Presentation: `theme.json` brand tokens, templates, template parts, core-block patterns, block style variations, self-hosted Lato |
| `plugin/` | `wp-content/plugins/iws-blocks` | Content features: custom blocks, patterns that use them, (later) post types. Kept out of the theme so pages keep working if the theme ever changes |

Requires WordPress 6.8+ (tested on 7.1) and PHP 8.1+.

## Getting started

```bash
nvm use               # Node 22
npm install
composer install      # PHP coding standards (WPCS)
npm run build         # compile blocks into plugin/build
npm run env:start     # optional: local WordPress via Docker at http://localhost:8888
```

`npm start` watches and rebuilds blocks while you work.

## Deploying

You work on `main`. When you push, GitHub Actions runs the checks and, if they pass, builds the blocks and adds a commit to the **`release`** branch containing only what the server needs (`theme/`, `plugin/` with compiled `build/`, `deploy.sh`). The server needs git only, not Node. Never edit `release` by hand. Each run also attaches `iws.zip` and `iws-blocks.zip` (under the run's *Artifacts*) for a manual upload in wp-admin.

### Server: pull + symlinks (the standard setup)

One time, SSH'd in as the site user:

```bash
# Read-only Deploy key: GitHub → iws-site → Settings → Deploy keys
cat ~/.ssh/id_ed25519.pub

cd ~ && git clone -b release git@github.com:TheWebmasterCo/iws-site.git
ln -s ~/iws-site/theme  ~/webapps/app-iws/wp-content/themes/iws
ln -s ~/iws-site/plugin ~/webapps/app-iws/wp-content/plugins/iws-blocks
wp plugin activate iws-blocks && wp theme activate iws
```

Every deploy:

```bash
cd ~/iws-site && git pull
```

Then purge the page cache / CDN if the change affects cached pages (WPEthos portal → Purge Cache).

### Alternative: `deploy.sh` (copies instead of symlinks)

For hosts that don't allow symlinked plugins. Clone `release` the same way (don't symlink), then run `~/iws-site/deploy.sh`. It fetches `release`, swaps `themes/iws` and `plugins/iws-blocks` into place (staged first, so the live site never sees half-copied files), flushes the object cache and, on WPEthos, purges the page cache and CDN.

| Variable | Default | Purpose |
|---|---|---|
| `IWS_WEBROOT` | `~/webapps/app-iws`, else the only WP under `~/webapps` | WordPress root to deploy into |
| `IWS_ACTIVATE=1` | off | Also activate the theme and plugin |
| `IWS_SKIP_PURGE=1` | off | Skip cache purging |

**`plugin/build/` is not committed on `main`.** It only exists on `release` (or locally after `npm run build`). `deploy.sh` refuses to deploy a branch without it.

## Checks

```bash
npm run lint          # JS (ESLint), CSS (Stylelint), PHP (WPCS + PHP compatibility)
npm run lint:php      # PHP only
```

CI runs the same checks plus a build on every push and pull request.

## Design system

All brand values live in `theme/theme.json` and come from the IWS Brand Sheet:

- **Colors:** Legacy Gold, Bedrock, Catalyst Red, Boardroom Gray, plus the warm tints, exactly as in the brand sheet. Two approved additions (approved by Patrick, 2026-11-28):
  - **Gold Ink `#735E0F`**: the gold for small text on light backgrounds. Legacy Gold on white is only 2.65:1, which fails WCAG AA; Gold Ink passes on white (6.29:1), Cream and Parchment. Use Legacy Gold for text only on Bedrock (4.69:1).
  - **Cream `#F7F2E6`**: a softer warm surface between White and Parchment for alternating sections. Parchment stays the default warm surface.
- **Type:** Lato only (300 / 400 / 400 italic / 700 / 900), self-hosted from `theme/assets/fonts/lato`. Run `npm run fonts` to refresh it.
- **Buttons:** the metallic gold gradient is the default and primary button. **Red** is a button style for secondary actions. Hover always grows by 4%; the fill never changes color.
- **Block styles** (in `theme/styles/blocks/`): section backgrounds *Bedrock (dark)*, *Parchment*, *Cream* and *Card* for groups; *Eyebrow* and *Lead* for paragraphs; *Red* for buttons.
- **Templates:** use **Builder (full width, no title)** for pages assembled from sections; the normal Page template is for text pages.

## Blocks

| Block | Notes |
|---|---|
| `iws/hero` | Copy column holds normal blocks (eyebrow, H1, lead, buttons). Portrait loads eagerly with high fetch priority because it is the page's largest image. Optional nameplate and background texture. |
| `iws/stat` | A number plus a label. Styles: Tile, Underline, Chip (on dark). |
| `iws/lite-video` | YouTube or Vimeo. Shows a poster and loads the player only on click (~220 bytes of JS, Interactivity API). Optional gold offset frame and corner chip. |
| `iws/review-badge` | Google stars, rating and review count, linked to the reviews. Styles: Inline, Chip. Reads the daily-cached value (see below); falls back to the block's own values until Google is connected. |
| `iws/logo-strip` | "As seen on" row. Logos are recolored to one tone; styles On light / On dark. |
| `iws/tagged-callout` | Short statement with a label tag. Styles: Gold rule, Dark. Body is normal paragraph/list blocks. |
| `iws/numbered-card` | "01 · Label" + title + text. Numbers itself on insert. Styles: Card, Plain. |
| `iws/pill-rail` | Row of tags (e.g. asset classes). Styles: On light, On dark; follows text alignment. |
| `iws/cta-card` | Boxed call to action (label, heading, text, stat chips, one button) in an `<aside>`. Styles: Bedrock, White, Champagne. Optional "stay in view while scrolling" (off on phones). |
| `iws/link-group-card` | A group name (real heading, level selectable) and its links with one-line descriptions. Styles: Card, Plain. |
| `iws/feature-split` | Program spotlight in an `<article>`: copy blocks + a price/"stamp" panel, either side. Styles: Bedrock, Champagne. Optional Course schema. |
| `iws/team-diagram` | Specialists around one shared plan: a `<figure>` with a real list (3–6 items); lines are decorative SVG. Stacks into a grid on phones. Styles: On light, On dark. |
| `iws/countdown-ticket` | Deadline ticket with days left; recalculates on load (so cached pages stay right) and switches to the closed text by itself. Details are a `<dl>`, the date a `<time>`. Optional Event schema. |

### Schema and semantics

Every block and template is written for search engines and AI tools as much as for people:

- **Semantic HTML:** landmarks (`header`, labeled `nav`, `main`, `article`, `aside`, `footer`), one `h1`, ordered headings, real lists, `<time>` for dates. Single posts are an `<article>` with a visible author and date.
- **Rank Math owns the site graph:** Organization, WebSite, WebPage, Article, BreadcrumbList and Person come from Rank Math. The theme and plugin never print a competing graph.
- **Blocks add their own entities into that graph:** `plugin/inc/schema.php` reads the page's blocks before `<head>` is printed and asks each block's handler for schema.org nodes. With Rank Math active they join its graph (`rank_math/json_ld`) and point at its WebPage node; without it the plugin prints one JSON-LD script with the same nodes.
- **Required properties or nothing:** a node is emitted only when it's complete, and the block's sidebar says what's missing.

| Block | Schema it adds | Needs |
|---|---|---|
| Lite Video | `VideoObject` | Title and upload date (description and length recommended). Important: the player loads on click, so schema is the only way crawlers see the video |
| Feature Split | `Course` + `Offer` (when set to "A course") | Name and description; price optional ("Free" at 0). Provider = Rank Math's Organization |
| Countdown Ticket | `Event` (when set to "An event") | Name, start time (the deadline), and an online link or a venue |
| FAQ, Episode Player, Book Card (later phases) | `FAQPage`, `PodcastEpisode`, `Book` | Added as each block is built |

Review Badge deliberately adds no rating markup: Google treats ratings a business shows about itself as self-serving and ignores them for rich results. It does carry the required "Google Maps" text attribution, set in Roboto per Google's guidance (the one intentional exception to Lato-only).

Google review lists and sliders come from the RichPlugins **Business Reviews Bundle** plugin (Business Profile connection, include/exclude curation). Its front end is jQuery-free and outputs no schema; turn on its "Load assets on demand" setting so its files load only on pages that use it.

To add schema to a new block, add a handler to `iws_blocks_schema_handlers()` (or via the `iws_blocks_schema_handlers` filter) that takes the block's attributes and returns nodes.

### Google reviews

**Settings → IWS Reviews** takes a Google Cloud API key (with *Places API (New)* enabled, restricted to it) and the business's Place ID. The rating and count are fetched on save and then once a day by WP-Cron, and stored in an option. Pages only read the stored value, so Google is never called during a page view. If a refresh fails, the last good value stays and the error shows on the settings page.

### Adding a block

1. Create `plugin/src/<name>/` with `block.json`, `index.js`, `edit.js`, `render.php`, `style.scss` (and `view.js` if it needs front-end behavior).
2. Use `"apiVersion": 3`, `"category": "iws"`, `"textdomain": "iws-blocks"` and `"render": "file:./render.php"`.
3. Make it **dynamic**: `save` returns `null`, or `<InnerBlocks.Content />` when the block holds other blocks. That way, changing markup later never triggers "block contains unexpected content" errors on existing pages.
4. Front-end behavior uses the **Interactivity API** (`viewScriptModule` + `"supports": { "interactivity": true }`). No jQuery, no libraries.
5. Read brand values through CSS custom properties with fallbacks, e.g. `var(--wp--preset--color--gold, #bc9c22)`.
6. If it's worth offering as a ready-made section, add a pattern in `plugin/patterns/` and register it in `iws-blocks.php`.
7. `npm run build && npm run lint`.

New blocks are picked up automatically through the generated `build/blocks-manifest.php`.

## Content migration (planned)

Start from a **clean install** and import only content from the legacy staging copy:

- posts, the podcast post type, categories and tags, authors
- the media those posts actually use
- Yoast titles and meta descriptions (the 305 rewritten in October 2026)
- the same permalinks, so no URLs change

Pages are rebuilt from these blocks, not imported. Elementor and shortcode markup is stripped while converting posts to core blocks. The scripts will live in `bin/migrate/`.
