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
| `iws/testimonial-slider` | Member stories from **Testimonials** (all, one program, or hand-picked), swipeable with arrows. Each story is a `<figure>` + `<blockquote>`; video stories use Lite Video. Native scroll-snap; the arrows only scroll the list, and are hidden until the script runs. No review schema (see below). |

**Mega Nav** is not a custom block: it's the core Navigation block with the theme's **Mega** style (`theme/assets/css/blocks/navigation-mega.css`). Core already gives accessible dropdown buttons, Escape to close, and the mobile drawer with its focus trap. The style adds the mockup's dropdown panels with a description under each link, a right-hand drawer up to 1160px, and the member links inside the drawer (a submenu with the `iws-nav-member` class). A link to a program's page shows that Program's one-line description unless the menu item has its own (`plugin/inc/navigation.php`).

### Content types

Entered once in wp-admin, reused by blocks. They live in the plugin (`plugin/inc/post-types.php`) so they survive a theme change, and have no public pages of their own.

| Type | Fields | Used by |
|---|---|---|
| Testimonial | Name (title), role or location, quote, result figure, photo (featured image), optional video URL, programs | Testimonial Slider |
| Program | Name (title), one-line description, goal (Make / Keep / Invest / Team), price, program page, order | Mega Nav descriptions; later Link Group Card and Feature Split |
