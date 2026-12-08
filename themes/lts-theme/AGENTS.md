# AGENTS.md — lts-theme

Child theme of Blocksy for Luolouat Tariq Schools (lts.edu.jo).

## Stack
- Parent: Blocksy (free, CreativeThemes). Do not modify the parent.
- Child: this repo. All custom work goes here.
- CSS layers: tokens.css → base.css → components.css → blocksy.css → rtl.css (enqueued in that order). Parent Blocksy CSS loads first.
- Fonts: self-hosted WOFF2 in assets/fonts/ (Fraunces, Inter, Noto Kufi Arabic, IBM Plex Sans Arabic). Blocksy "Local Google Fonts" is Pro-only; we self-host.
- Patterns: PHP files in /patterns, registered under the "LTS" category.

## Rules
- Never edit the parent theme.
- Never save Gutenberg block markup with custom classes that duplicate CSS — use the lts-* classes.
- Cedar & Brass palette only. Brass is accent; deep brass (#8A6A3A) for text on light backgrounds.
- Arabic: letter-spacing 0, line-height 1.75, Noto Kufi for headings, IBM Plex for body. Phone numbers stay LTR with tabular nums.
- unslop polishes assets/css/*.css only. It must not touch parent markup or saved block markup.
- theme.json locks the editor palette; do not add new colours there without updating tokens.css too.

## Deploy
- Push to main → Dokploy rebuilds the theme volume → wp-content/themes/lts-theme.
- Run unslop audit pass before any merge to main.
