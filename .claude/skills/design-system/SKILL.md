---
name: design-system
description: Rookology's visual design system, "Mineral (Minimal)". Use when building or changing any page, layout, component, colour, typography, spacing, icon, logo, form, feedback state or user-facing copy, including shadcn-vue components and Tailwind theme tokens.
---

# Design system: Mineral (Minimal)

Calm, precise, Scandinavian. A serious learning tool, not a chess club or an esports site.
Tagline: "The science of better chess."

## Principles

- White first, about 80%. Deep Teal is the only accent, for actions and meaningful progress.
- Borders over shadows. Only menus, dialogs and popovers get elevation.
- No gradients, glass, glow, decorative badges or filler headings.
- One clear next action per screen, rather than a grid of cards.

## Tokens

Define these in `resources/css/app.css` and expose them to Tailwind with `@theme inline`.
Never write a hex value in a component.

```css
:root {
  color-scheme: light;
  --background: #FFFFFF;    --foreground: #192522;
  --card: #FFFFFF;          --card-foreground: #192522;
  --popover: #FFFFFF;       --popover-foreground: #192522;
  --primary: #1B6B5C;       --primary-foreground: #FFFFFF;     --primary-hover: #14574A;
  --secondary: #F6F8F7;     --secondary-foreground: #192522;
  --muted: #F6F8F7;         --muted-foreground: #66736E;
  --accent: #E8F3EF;        --accent-foreground: #1B6B5C;
  --border: #E3E8E5;        --input: #84918C;                  --ring: #1B6B5C;
  --success: #2E7D32;       --success-foreground: #FFFFFF;     --success-background: #EAF5EA;
  --destructive: #A23A3A;   --destructive-foreground: #FFFFFF; --destructive-background: #FCEEEE;
  --warning: #80531F;       --warning-background: #FFF4E0;
  --board-light: #EAF1ED;   --board-dark: #89A89C;             --board-highlight: #C8E5B5;
  --annotation-yellow: #EFB701; --annotation-orange: #F46120;
  --annotation-blue: #3D96F2;   --annotation-engine: #484848;
  --radius: 0.5rem;
  --font-sans: "Geist", system-ui, -apple-system, "Segoe UI", sans-serif;
}
```

- `success` means correct or completed. `primary` means action or progress. Don't swap them.
- `annotation-*` colours are only for arrows and square highlights on the board. They stay the same
  in every board theme.
- On `accent` backgrounds, use `foreground` for text, not `muted-foreground` (4.36:1, below AA).
  Teal `accent-foreground` is fine for active items.
- `border` is decorative. Form controls use `input` so their edge is visible.
- Light mode only for now. Don't add `dark:` variants unless asked.

## Type

Geist only, self-hosted with its OFL licence, `font-display: swap`.

| Use | Size in px (desktop / mobile) | Weight |
|---|---|---|
| Landing display | 48–56 / 32–36 | 600–700 |
| Page title | 28–32 / 24–28 | 600 |
| Section heading | 20–24 | 600 |
| Card heading | 16–18 | 600 |
| Body | 16, line height about 1.6 | 400 |
| Secondary | 14 | 400–500 |
| Caption | 12–13 | 400–500 |
| Statistic | 24–32 | 600 |

Sentence case. Tabular numerals for scores, ranks, streaks and progress. Lines of 60–75 characters.

## Layout

- Spacing: 4, 8, 12, 16, 20, 24, 32, 40, 48, 64.
- Content up to 1280px. Page padding 16 / 24 / 32 (mobile / tablet / desktop).
- Radius: 8 standard, 6 for small controls, 12 maximum.
- Buttons and inputs are 40–44px tall. Lucide icons, 18–20px.

## Components

Use shadcn-vue components styled with these tokens before writing your own.

| Component | Rule |
|---|---|
| Primary button | Teal background, white text |
| Secondary button | White or `secondary` background, subtle border |
| Card | White, 1px border, 16–24 padding, no shadow |
| Active nav item | `accent` background, teal text and icon |
| Progress bar | `accent` track, teal fill, text when useful |
| Table | Thin separators, numbers right-aligned |
| Feedback | Semantic colour plus an icon or label |

## Screens

- Board screens: board first. Goal, feedback and controls sit beside it, or below it on mobile.
- Dashboard: continue learning comes first; goal and streak are compact.
- Leaderboard: a plain table with the current user's row in `accent`.
- Every data view has loading, empty and error states.

## Brand and copy

- Write "Rookology" in text. The wordmark is lowercase Geist semibold.
- The mark is LabChess's rook in Deep Teal: `components/shared/AppLogo.vue`. Its shape is Font
  Awesome Free's `chess-rook` (CC BY 4.0), so keep the credit in the README and `favicon.svg`.
- Copy is concise, encouraging and intelligent. No hype or childish gamification.

## Accessibility

WCAG AA: 4.5:1 for text, 3:1 for controls. Visible focus, labelled controls, full keyboard use,
reduced motion respected, transitions of 120–180ms. Check 320, 375, 768, 1024 and 1440px.

## Undecided: ask first

- Whether `--board-highlight` works with the final pieces on both square colours.
- Whether to soften the saturated legacy board themes (purple, red).
