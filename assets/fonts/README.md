# Fonts

The theme self-hosts its two typefaces. **The font files are included** — no
download step, and no request ever leaves the site at runtime.

| File | Family | Weights covered | Size |
|------|--------|-----------------|------|
| `inter-variable.woff2` | Inter | 100–900 (design uses 400, 500, 600, 800) | 48 KB |
| `jetbrains-mono-variable.woff2` | JetBrains Mono | 100–800 (design uses 400, 600) | 31 KB |

Both are **variable** fonts, so one file per family serves every weight. A
static build of the same six faces would need six requests and roughly four
times the bytes.

Subset: `latin` (U+0000–00FF plus common punctuation and symbols). Text outside
that range falls back per-glyph to `system-ui` / `ui-monospace`, which is the
correct behaviour rather than a missing-glyph box.

## How they are wired up

`@font-face` rules live in `src/tailwind.css` and are compiled into
`assets/css/theme.css`. A second pair in `assets/css/editor.css` gives the
classic editor the same typography.

Both files are preloaded from `wp_head` by `blackgold_preload_fonts()` in
`inc/enqueue.php`, which skips any file that is not present — so removing a
font degrades gracefully instead of emitting a dead `<link>`.

Weight ranges are declared as `font-weight: 100 900` and `100 800`. The browser
interpolates the exact weight each utility class asks for.

## Verifying

Load any page and check the Network tab:

- `inter-variable.woff2` and `jetbrains-mono-variable.woff2` requested with
  high priority
- **no** request to `fonts.googleapis.com` or `fonts.gstatic.com`

## Replacing them

Drop in a different `.woff2` under the same filename and reload — no rebuild is
needed, since the `@font-face` rules reference the path, not the contents. If
you change the *filenames*, update `src/tailwind.css`, `assets/css/editor.css`
and the preload list in `inc/enqueue.php`, then run `npm run build`.

To go back to static per-weight files, replace the two rules in
`src/tailwind.css` with one `@font-face` per weight and rebuild.

## Licensing

Both families are licensed under the **SIL Open Font License 1.1**, which
permits bundling and redistribution with the theme. The full texts are here:

- [`OFL-Inter.txt`](OFL-Inter.txt) — Copyright © 2016 The Inter Project Authors
- [`OFL-JetBrainsMono.txt`](OFL-JetBrainsMono.txt) — Copyright © 2020 The JetBrains Mono Project Authors

Keep both files with the fonts if you redistribute the theme. The OFL also
forbids selling the fonts on their own and requires that any modified version
be renamed.
