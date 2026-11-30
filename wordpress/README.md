# Nikotian — WordPress theme

Branch `wp-theme` only (not deployed to Netlify). The theme ports the approved demo (main branch) to WordPress.
Plan: project doc «Phase 06 — Τεχνικό σχέδιο WordPress».

- `themes/nikotian/` — classic PHP theme. Greek at the root, English under /en/ (one record per page/instrument, English fields).
- Install: zip the `nikotian` folder → WordPress → Appearance → Themes → Upload. Activation creates the pages,
  sets «Αρχική» as front page and /%postname%/ permalinks (safe to run again).

## Versions
- 0.1.0 (30/11/2026) — Stage 1: header, footer, navigation, fonts, base CSS, /en/ routing, business details, page setup.
