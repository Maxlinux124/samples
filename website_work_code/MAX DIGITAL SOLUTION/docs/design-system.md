# Visual foundation

The visual direction is editorial: large serif display type, quiet sans-serif
navigation, fine rules, and a small number of rounded, asymmetrical surfaces.
The default palette uses the supplied logo's vivid blue (`#0046E6`) and violet
(`~#6216D0`) with a light blue-tinted paper and deep navy ink. A header toggle
switches the complete public site to its monochrome palette. The selected theme
is saved in browser local storage and follows the visitor between pages. It uses
system fonts and local assets only; no external font or image service is required.

## Design tokens

The shared CSS tokens live in `public/assets/css/site.css`:

- `--color-ink`, `--color-paper`, and `--color-white` define the shared base.
- `--color-action` and `--color-accent` carry the logo blue and violet accents.
- `--color-muted` and `--color-line` provide secondary text and dividers.
- `html[data-theme="monochrome"]` overrides the brand tokens for the alternate theme.
- `--font-display` and `--font-sans` establish the type hierarchy.
- `--page-gutter` and `--content-width` keep spacing consistent and responsive.

## Shared layout

`resources/views/layouts/main.php` provides document metadata, the skip link,
shared header, main content landmark, footer, and local CSS/JavaScript.
Header navigation is supplied by each route so later pages can use real URLs.
The sticky header pairs the supplied MAX Linux mark with a DIGITAL SOLUTION
wordmark and a subtle translucent blur; the image stays decorative while the
link retains its accessible label. The project CTA precedes the theme toggle,
which sits at the right edge. On mobile, the project CTA becomes an accessible
four-pane icon button; on desktop, its spacing matches the navigation links.
The theme toggle displays only the supplied agency logo, in color for the brand
theme and grayscale for monochrome; its accessible label describes the action.
The shared footer includes keyboard-accessible social icon links for GitHub,
Facebook, Instagram, X and LinkedIn. They currently point to platform homepages
until the agency profile URLs are supplied. It also displays the agency logo,
a short client-facing message and a current-year copyright notice.

The homepage and About page use the same team profile data and reusable profile
component. The homepage presents the eight additional team profiles in a
responsive carousel; the About page keeps its focused Founder and Co-Founder
presentation. Founder portrait assets live in
`public/assets/images/team/`; profiles without an approved photo use a branded
placeholder until an authentic image is provided. The homepage logo slider uses
the supplied MAX Linux mark as a supporting identity and clearly labels the
agency lockup and future logo references as pending rather than implying
unprovided client or partner relationships. The About page keeps its sections
within the shared public-page route template so other page routes retain their
existing content.

## Accessibility and motion

The shared shell includes a keyboard skip link, visible focus states, semantic
landmarks, a button-controlled mobile menu with expanded state, and reduced
motion support. Scroll reveals are progressive enhancements: content remains
visible when JavaScript or Intersection Observer is unavailable. The hero
heading keeps its complete accessible label while its visual letters animate.
Pointer effects are limited to fine-pointer devices, and the pricing, team, and
logo carousels do not autoplay when reduced motion is requested or while they
are offscreen, hidden, hovered, or focused. Keep these behaviors when extending
the layout.

Use the shared `data-motion-reveal` marker for one-time entrance reveals and
`data-motion-stagger` on a container whose direct children should appear in
sequence. Keep movement subtle and use transforms/opacity rather than changing
layout. Avoid adding scroll animation to the admin interface.

Headings marked with `data-motion-text` require a complete `aria-label`; the
script decorates their visual text with hidden letter spans while preserving the
accessible heading name. Team portrait spotlights are limited to fine pointers
and disabled when reduced motion is requested.
