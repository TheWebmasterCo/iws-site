# Working in this repo

- WordPress block theme (`theme/`) + blocks plugin (`plugin/`). Read README.md for layout and conventions.
- Every custom block is dynamic (`render.php`), apiVersion 3, category `iws`, text domain `iws-blocks`. Theme text domain is `iws`.
- Front-end JS: Interactivity API only. Never add jQuery or a slider/animation library.
- PHP prefixes: `iws_theme_` (theme), `iws_blocks_` (plugin), `$iws_` for local variables in render.php.
- Match the IWS Brand Sheet 100% wherever it specifies a value (colors, button CSS, padding, tracking, weights). Never approximate; any value the sheet doesn't define must be flagged for approval, not invented silently.
- Approved additions to the brand sheet (approved by Patrick, 2026-11-28): Gold Ink `#735E0F` (small gold text on light backgrounds) and Cream `#F7F2E6` (alternating section background). These count as brand values.
- Brand rules come from the IWS Brand Sheet: Lato only; gold primary button, red secondary; Gold Ink (#735E0F) for small gold text on light backgrounds; no words like transform, skyrocket, empower, unlock, journey, abundance in UI copy.
- Before finishing a change: `npm run build && npm run lint` must pass.
