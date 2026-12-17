# IWS Site

Block theme and custom blocks for **Integrated Wealth Systems**: a clean rebuild with no Elementor, no jQuery and no inherited WordPress bloat.

| Folder | Installs to | What it holds |
|---|---|---|
| `theme/` | `wp-content/themes/iws` | Presentation: `theme.json` brand tokens, templates, template parts, core-block patterns, block style variations, self-hosted Lato |
| `plugin/` | `wp-content/plugins/iws-blocks` | Content features: custom blocks, patterns that use them, post types (Podcast, Testimonial, Program). Kept out of the theme so pages keep working if the theme ever changes |
| `sync/` | `wp-content/plugins/iws-sync` | **Temporary.** IWS Content Sync: copies posts and podcasts from the current live site and keeps them in step until launch. Remove from both sites after launch |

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
- **Buttons:** the metallic gold gradient is the default and primary button. **Red** is a button style for secondary actions. Hover always grows by 4%; the fill never changes color. All buttons are pills (radius 999px, 20px × 32px padding; approved by Patrick, 2026-12-16, in place of the sheet's ~3px).
- **Block styles** (picked in the block's Styles panel; no class names to remember):
  - Groups: section backgrounds *Bedrock (dark)*, *Parchment*, *Cream* and *Card*; *Stays in view* (sticks beside long copy on desktop, such as Meet Loral's portrait; its column must not be top-aligned).
  - Paragraphs: *Eyebrow* (also for headings: a section whose visible title is a small label, such as Meet Loral, still gets its H2), *Lead*, *Pull* (gold rule, bold), *Signature*, *Badge* (gold label such as "Free · Start here"), *Highlight* (a soft box for one key line; tinted on dark sections and cards).
  - Groups, textures: *Texture: Blueprint* (grid fading in from the top right), *Ledger* (ruled lines), *Contour* (soft waves rising from the bottom), *Network* (dots and lines at the sides, echoing the logo). The pattern is drawn in the section's own text colour at low strength, so set the background and text colour in the Color panel (for example Cream with Bedrock text, or Bedrock with Text on Dark) and the same texture works on light and dark. Tiles are in `theme/assets/textures/`. Use one or two per page.
  - Buttons: *Red*. Post Template (inside a Query Loop): *Media cards* (image, label paragraph, title).
  - Variations live in `theme/styles/blocks/`; the two that need more than a variation can express (Stays in view, Media cards) are registered in `functions.php` with their CSS in `theme.css`.
- **Font sizes:** the presets include **Reading (19px)** for the mockup's larger body copy; like the small sizes it stays fixed on phones. Signature (26px) and the latest-content row headings (22px) are set in `theme.css`, because WordPress makes custom block font sizes fluid and would shrink them.
- **Patterns:** every section is in one inserter group, **IWS Sections** (theme and plugin patterns together); whole pages, such as the homepage, are in **IWS Pages**.
- **Header:** sticky. On any page whose content opens with the **Hero** block, the utility bar and header sit see-through over the hero and turn solid Bedrock with the gold rule as you scroll; the logo starts at 280px and settles to 210px. Nothing to switch on: start a page with the Hero to get it. Browsers without scroll-driven animations (currently Firefox) keep the solid header.
- **Templates:** use **Builder (full width, no title)** for pages assembled from sections; the normal Page template is for text pages.

## Blocks

| Block | Notes |
|---|---|
| `iws/hero` | Copy column holds normal blocks (eyebrow, H1, lead, buttons). Portrait loads eagerly with high fetch priority because it is the page's largest image. Optional nameplate and background texture. |
| `iws/stat` | A number plus a label. Styles: Tile, Underline, Chip (on dark). |
| `iws/lite-video` | YouTube or Vimeo. Shows a poster and loads the player only on click (~220 bytes of JS, Interactivity API). Optional gold offset frame and corner chip. |
| `iws/review-badge` | Google stars, rating and review count, linked to the reviews. Styles: Inline, Chip, Tile (matches Stat tiles, for the stats row). Reads the daily-cached value (see below); falls back to the block's own values until Google is connected. |
| `iws/logo-strip` | "As seen on" row. Logos are recolored to one tone; styles On light / On dark. |
| `iws/tagged-callout` | Short statement with a label tag. Styles: Gold rule, Dark. Body is normal paragraph/list blocks. |
| `iws/numbered-card` | "01 · Label" + title + text. Numbers itself on insert. Styles: Card, Plain. |
| `iws/pillars` + `iws/pillar` | Pillar Sequence: one full-width band per pillar, alternating White and Cream. Number label defaults to 01, 02… when left empty. Options on the sequence: "Step strip in each band" (links to the other pillars, built from the sequence so it follows reordering) and "Alternate emblem side"; both off by default. Give each pillar an HTML anchor so the menu can link to it; a paragraph styled Pull becomes its large Gold Ink closing line. Emblems live in `inc/pillars.php` and `src/pillar/icons.js` (keep both in step). |
| `iws/case-spotlight` + `iws/case-story` | Case Study Spotlight: client names in a list beside one large video; choosing a name plays that story (the video that was playing stops). On phones each story opens under its name. Each story has a name, an optional "who they are" label, a one-line summary, one Lite Video and a "Read the full case study" link; the spotlight ends with a "See more case studies" link (both links in the sidebar). Style **Video with thumbnails below** (reel) puts the active video on top and every story as a poster thumbnail underneath (two per row on phones); a story's panel can also hold a paragraph, such as a pull quote. Every story is in the HTML, and without JavaScript all of them show. |
| `iws/program-mark` | A program's mark from the shared list in `plugin/inc/program-marks.php`: the icon tile alone, the lockup (tile, thin rule, stacked name with the gold bar) or a small chip for lists and calendars. On light or on dark. Add or change programs with the `iws_blocks_program_marks` filter. Link Group Card links take a `mark` key to show a program's tile. |
| `iws/upcoming-events` | The next events from the calendar as cards (date, program tile, time, online or place), or one line with a program's next date ("Next live: Thu, Jan 14 · 10 AM–3 PM PT"). Reads The Events Calendar on this site when it's installed; otherwise a TEC REST feed set under Settings → IWS Events (default: the current live site), fetched hourly with the last good copy kept, so pages never wait on another site. Titles are tidied ("Fash Cash" → "Fast Cash"), matched to a program, and members-only events (The Big Table, or "members only" in the text) stay out of public lists. Adds an Event node per listed event that has a place or is online. `wp iws events` refreshes now; `--file=events.json` loads a saved feed response. The Feature Split's "Show the next date for" setting uses the same data for its stamp. |
| `iws/reach-stats` | Audience figures (email, Facebook, Instagram, TikTok, X, Big Table) that count up when scrolled into view. The figures are entered once under Settings → IWS Reach and are shared by every copy of the block; an email reminder goes out when they are 90 days old. Empty figures are left out. |
| `iws/reviews-feed` | Holder for the Business Reviews Bundle plugin. Paste the plugin's shortcode in the sidebar; until it outputs something, the inner Quote blocks (style Review) show instead. Turn the plugin's own schema option off, since Rank Math owns the graph and self-serving review markup is not allowed. Add the class `is-compact` for a single column of tighter cards beside other content (as in the Proof section). |
| `iws/pill-rail` | Row of tags (e.g. asset classes). Styles: On light, On dark; follows text alignment. |
| `iws/cta-card` | Boxed call to action (label, heading, text, stat chips, one button) in an `<aside>`. Styles: Bedrock, White, Champagne. Optional "stay in view while scrolling" (off on phones). |
| `iws/link-group-card` | A group name (real heading, level selectable) and its links with one-line descriptions. Links are typed in, or come from **Programs** with a chosen goal (each with a published program page, in their set order). Styles: Card (each link in a Cream box), Plain. |
| `iws/feature-split` | Program spotlight in an `<article>`: copy blocks + a price/"stamp" panel, either side (Bedrock style: large gold price). Styles: Bedrock, Champagne. Optional Course schema. |
| `iws/team-diagram` | Specialists around one shared plan: a `<figure>` with a real list (3–8 items); lines are decorative SVG. Stacks into a grid on phones. Styles: On light, On dark. Light motion: the dashed lines drift in toward the hub and its ring breathes (off with reduced motion). |
| `iws/countdown-ticket` | Deadline ticket with days left; recalculates on load (so cached pages stay right) and switches to the closed text by itself. Details are a `<dl>`, the date a `<time>`. Optional "more details" link at the bottom. Styles: Bedrock (the homepage design: notched, gold amount), Light with stub. The notches take the color of the section behind them (`--iws-ticket-notch`; set for Champagne Glow). Optional Event schema. |
| `iws/testimonial-slider` | Member stories from **Testimonials** (all, one program, or hand-picked), swipeable with arrows. Each story is a `<figure>` + `<blockquote>`; video stories use Lite Video. Native scroll-snap; the arrows only scroll the list, and are hidden until the script runs. No review schema (see below). |

### Mega Nav (the main menu)

The header's main menu is the **Mega Nav** block (`iws/mega-nav`), built in the approved mega menu mix (canvas: "IWS mega menu concepts"): light panels for How It Works and Programs, The Big Table dark, small dropdowns for Results and Learn. Its content is the `iws-blocks/site-nav` pattern, which `theme/parts/header.html` loads; edit it in the Site Editor (Patterns → Template Parts → Header).

| Block | Notes |
|---|---|
| `iws/mega-nav` | The `<nav>`. Holds Mega Nav Items and one Mobile Menu Extras. |
| `iws/mega-item` | One top item: label, link, **Panel** (Wide panel / Small dropdown), **Panel color** (Light / Dark), Highlight (Champagne label). Blocks inside it fill its panel (Columns, Menu Links, Groups as cards, Buttons, an image); no blocks = a plain link. |
| `iws/menu-link` | A link with an optional one-line description. Styles: Link, Tile (label as a small gold heading, on Cream). Usable anywhere. |
| `iws/mega-nav-extras` | Shown only in the full-page phone menu, after the items: the quiz button (pinned to the bottom of the screen), member links, phone number. |

How it behaves:

- **Desktop (over 1160px):** a top item opens on click, or on hover with a mouse. One panel at a time; Escape (focus goes back to the item), a click outside, or following a link closes it. Wide panels span the header and dim the page below; small dropdowns sit under their item.
- **Phones and tablets (up to 1160px):** a **Menu** button (icon only under 480px) opens a full-page menu: the items become an accordion with large tap targets, dark panels stay dark, blocks with the class `iws-mnav-desktop-only` are left out (the Big Table video still, intro lines), and the quiz button stays in view. Focus stays inside the menu and the page behind it doesn't scroll.
- **Without JavaScript:** the top items are plain links to their pages, and desktop panels still open on hover and keyboard focus. Panel content is always in the HTML.
- Interactivity API only (`plugin/src/mega-nav/view.js`). No schema: menus aren't an entity.

The utility bar's **Member Login** dropdown is still a core Navigation block. The theme's old core-Navigation **Mega** style (`theme/assets/css/blocks/navigation-mega.css`) is still registered for other menus. A link (core Navigation Link or Menu Link) to a program's page shows that Program's one-line description unless it has its own (`plugin/inc/navigation.php`).

### Content types

Entered once in wp-admin, reused by blocks. They live in the plugin (`plugin/inc/post-types.php`) so they survive a theme change, and have no public pages of their own.

| Type | Fields | Used by |
|---|---|---|
| Testimonial | Name (title), role or location, quote, result figure, photo (featured image), optional video URL, programs | Testimonial Slider |
| Program | Name (title), one-line description, goal (Make / Keep / Invest / Team), price, program page, order | Mega Nav descriptions, Link Group Card (Programs mode); later Feature Split |

## Homepage

The homepage is built from section patterns, in the approved mockup's order (October 2026 mockup, `integratedwealthsystems.com/externals/iws/design/`). Each section is also its own pattern, so it can go on other pages.

The copy is the final homepage copy Loral approved ("You're Not Broke - Final", December 2026). It keeps "transformation" in How it works ("I want transformation, not just information"): Loral approved that line, so it is an approved exception to the banned-words rule. Use the rule everywhere else.

| Section | Pattern | Anchor |
|---|---|---|
| Hero (quiz button, Google rating chip, portrait) | `iws-blocks/hero-home` | |
| As seen on (press logos on Bedrock Deep) | `iws-blocks/seen-band` | `#seen` |
| Client proof: Case Study Spotlight (reel) with Alex Ford's video and line on top and three more client videos as thumbnails, beside the Google rating and compact reviews (initials stand in for photos until the reviews plugin is connected), "See all stories" and "Read all reviews" | `iws-blocks/proof` | `#proof` |
| Why making more isn't enough: headline in three beats, the four traps as Numbered tiles (list style), then the quiz as a full-width Bedrock band | `iws-blocks/quiz-architecture` | `#quiz` (band) |
| How it works: centred intro, large Team Diagram (7 specialists), body copy; Corporate Life on Bedrock with the domino line as a Pull quote; Pillar Sequence; quiz band | `iws-blocks/how-it-works` | `#how`, `#corporate-life`, `#pillars` |
| Programs: Millionaire Intensive Feature Split (Ticket style, program tile, "Next live" date in the stub), Income Acceleration note, three Link Group Cards with program tiles | `iws-blocks/programs` | `#programs` |
| Upcoming events: the next four public events, "See the full calendar" | `iws-blocks/upcoming-events` | `#events` |
| The Big Table: headline, community copy, Lite Video, apply button | `iws-blocks/video-band` | `#bigtable` |
| Meet Loral: sticky portrait and video beside her letter | `iws-blocks/meet-loral` | `#loral` |
| Reach: audience figures on Bedrock | `iws-blocks/reach` | `#reach` |
| Scholarship with the Countdown Ticket | `iws-blocks/scholarship` | `#scholarship` |
| Latest podcast episodes and articles (Query Loops) | `iws/latest-content` (theme) | |
| Final CTA | `iws/final-cta` (theme) | |
| Disclaimer fine print | `iws-blocks/disclaimer` | `#disclaimer` |

Also available: `iws-blocks/reviews` (the reviews band on its own), `iws-blocks/four-pillars` (heading + the four numbered cards, for program pages), `iws-blocks/stats-row`, and the theme's `iws/section-heading`.

The menu's links (`/#how`, `/#programs`, `/#proof`, `/#seen`, `/#loral`) point at these anchors.

**Build it on a site** (run as the site user, from the WordPress folder):

```bash
wp iws media                       # starter images into the Media Library (once)
wp iws homepage --status=draft     # or without --status to publish it as the front page
```

- `wp iws media` imports the homepage's images: Loral's portrait, the Big Table video poster and the site logo from the live site, and the press logos and hero texture that ship in `plugin/assets/seed/`. It sets the site logo if there is none. Running it again keeps what's already imported (`--force` imports fresh copies). The patterns fill their image slots from these imports, so sections inserted in the editor come with images too. The list is in `plugin/inc/seed-media.php`.
- `wp iws homepage` creates a "Home" page from the `iws-blocks/homepage` pattern on the Builder template. It uses the existing front page if there is one, otherwise the page with the slug `home`, and only replaces a page that already has content with `--force` (the old content stays in revisions). A published page becomes the front page; a draft doesn't, so visitors never get an empty front page: the command prints its preview link and the one-line command to make it the front page once it's published. `--dry-run` prints the markup instead.
- Images imported after the page was built: run `wp iws homepage --force` to rebuild it with them (it replaces edits made to the page since).
- In wp-admin the same layout is offered as **Homepage (full page)** when you create a page.

**After building it, add in the editor:** the Meet Loral video URL, and the three client case study videos. The case studies hold a placeholder Vimeo link until the new videos are ready: select each one and set its URL, title and poster in the sidebar. The Testimonial Slider is no longer on the homepage, but stays available for other pages (wp-admin → Testimonials). Sections whose content isn't there yet show nothing on the site rather than placeholders. The podcast row shows a link to the podcast page until the `podcast` post type exists (it comes with the content import).


## Content sync from the live site (temporary)

`sync/` is a small plugin installed on **both** sites until launch.

1. **Live site:** upload `iws-sync.zip` (Plugins → Add New → Upload), activate, then Settings → IWS Content Sync → **Turn sharing on** and copy the key. Sharing is read-only; it adds no front-end code.
2. **New site:** Settings → IWS Content Sync, paste the key, **Test connection**, then **Sync new and changed**. Or on the server: `wp iws-sync connect --key=…` then `wp iws-sync run`.
3. **Resync any time:** the same button (or `wp iws-sync run`) pulls only what was added or changed on the live site since the last run. Automatic hourly/daily pulls can be turned on in the settings.

What it does:

- Live `post` → `post`, live `podcasts` → `podcast` (registered by IWS Blocks, archive at `/podcast/`). Editable under "What goes where".
- Title, content, excerpt, slug, status (drafts, private and scheduled too), dates, author (matched by login), categories and tags (created if missing), featured image and images in the content (copied into the Media Library once), custom fields. Yoast titles/descriptions become Rank Math fields.
- **No builder code comes over.** Block-editor content is kept as blocks (only its Classic chunks are cleaned). Anything else, including Elementor/Thrive/OptimizePress pages, is cleaned down to plain headings, paragraphs, lists, links, images, tables and embeds: no classes, inline styles, scripts, forms or builder shortcodes. Builder data fields (`_elementor_data`, `tve_*` …) are never copied.
- The podcast player (the Captivate embed in the live "Podcast Codes" field) is saved as `iws_podcast_player` and shown above the episode text on `/podcast/<slug>/`.
- Each copy remembers its source, so a resync updates it in place. A post edited on the new site after its last sync is **kept** unless you tick "Overwrite posts edited here" (`--force`).
- `wp iws-sync prune [--trash]` lists (or trashes) copies whose live post was deleted.
- `wp iws-sync redirects` prints old → new URLs (e.g. `/podcasts/x/` → `/podcast/x/`) for the redirect plugin at launch.

At launch: run a last sync, export redirects, turn sharing off on the old site, and deactivate/delete the plugin on both.
