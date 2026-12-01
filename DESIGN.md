---
name: "Hearth & Pantry"
description: "Warm, inviting, and uncluttered kitchen design system pairing soft cream surfaces and terracotta accents with editorial serif headings and humanist sans-serif body text."
---

## Overview

Hearth & Pantry is a calm, sunlit kitchen companion designed for home cooks who want to find recipes by the ingredients already in their pantry, read cooking steps without visual clutter, and maintain a personal recipe library. The aesthetic blends **Editorial Minimalism** with warm tactile surfaces—soft cream grounds, terracotta primary actions, generous whitespace, and clear typographic hierarchy.

## Colors

The palette is anchored by a warm **Terracotta** primary (`#9F3C16` in light mode for WCAG AA contrast with white text, `#C85A32` as the signature brand accent) set against soft cream and alabaster surfaces (`#FFF8F6`, `#FFF1ED`, `#FFFFFF`). Secondary warm clay tones support category tags and subtle badges, while a deep slate-teal tertiary (`#006578`) is reserved for occasional informational highlights.

- **Primary:** Warm terracotta used for primary action buttons ("Add Recipe", "Save Recipe"), active filter states, and key interactive highlights.
- **Secondary:** Muted clay-sienna used for category tags, ingredient chips, and subtle tonal containers.
- **Surface & Background:** Soft cream (`#FFF8F6`) canvas with crisp white (`#FFFFFF`) recipe cards and warm almond (`#FFF1ED`) recessed containers.

```yaml
colors:
  accent: "#C85A32"
  success: "#2E6B45"
  warning: "#A6631B"
  light:
    primary: "#9F3C16"
    on-primary: "#FFFFFF"
    primary-container: "#BF542C"
    on-primary-container: "#FFFBFF"
    secondary: "#87503E"
    on-secondary: "#FFFFFF"
    secondary-container: "#FDB69E"
    on-secondary-container: "#794533"
    tertiary: "#006578"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#008097"
    on-tertiary-container: "#F9FDFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFF8F6"
    on-background: "#241916"
    surface: "#FFF8F6"
    surface-dim: "#EAD6D0"
    surface-bright: "#FFF8F6"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#FFF1ED"
    surface-container: "#FFE9E3"
    surface-container-high: "#F9E4DE"
    surface-container-highest: "#F3DED8"
    on-surface: "#241916"
    surface-variant: "#FBDCD2"
    on-surface-variant: "#57423B"
    outline: "#8A726A"
    outline-variant: "#DEC0B7"
    inverse-surface: "#3A2E2A"
    inverse-on-surface: "#FFEDE8"
    inverse-primary: "#FFB59C"
    shadow: "#000000"
    scrim: "#000000"
  dark:
    primary: "#FFB59C"
    on-primary: "#5C1900"
    primary-container: "#E46F45"
    on-primary-container: "#230500"
    secondary: "#FDB69E"
    on-secondary: "#4F2414"
    secondary-container: "#6B3A28"
    on-secondary-container: "#E9A58E"
    tertiary: "#72D4EE"
    on-tertiary: "#003641"
    tertiary-container: "#329DB6"
    on-tertiary-container: "#001116"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#1B110E"
    on-background: "#F3DED8"
    surface: "#1B110E"
    surface-dim: "#1B110E"
    surface-bright: "#433632"
    surface-container-lowest: "#150C09"
    surface-container-low: "#241916"
    surface-container: "#281D1A"
    surface-container-high: "#332724"
    surface-container-highest: "#3F322E"
    on-surface: "#F3DED8"
    surface-variant: "#57423B"
    on-surface-variant: "#DEC0B7"
    outline: "#A58B83"
    outline-variant: "#57423B"
    inverse-surface: "#F3DED8"
    inverse-on-surface: "#3A2E2A"
    inverse-primary: "#A23E18"
    shadow: "#000000"
    scrim: "#000000"
```

## Typography

Headings use **Crimson Pro**, an editorial old-style serif that brings warmth and cookbook character to recipe titles and page headers. All UI controls, ingredient checklists, search inputs, and cooking instructions use **Commissioner**, a clean humanist sans-serif with open counters and generous legibility at arm's length in the kitchen. **Spline Sans Mono** is used for timers and exact measurement readouts where tabular alignment helps.

```yaml
typography:
  display-lg:
    fontFamily: "Crimson Pro"
    fontSize: 44px
    fontWeight: 600
    lineHeight: 50px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Crimson Pro"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Crimson Pro"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Crimson Pro"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Crimson Pro"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Commissioner"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Commissioner"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Commissioner"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 30px
    letterSpacing: 0px
  body-md:
    fontFamily: "Commissioner"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Commissioner"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Commissioner"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Commissioner"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Commissioner"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.25px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

The desktop web app uses a **Fixed-Max-Width Grid** (`max-w-7xl`, 1280px) with generous 32px horizontal page padding and a strict 8px spacing rhythm. Recipe cards sit in a balanced 3-column grid on desktop, collapsing to 2 columns on tablet and 1 column on mobile. On the recipe detail view, ingredients and instructions form a 12-column asymmetric split (4 columns for the ingredient checklist on the left, 8 columns for numbered cooking steps on the right).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 32px
```

## Elevation & Depth

Hierarchy is communicated primarily through **Tonal Layers** and soft, low-contrast warm outlines (`outline-variant` at 1px) rather than heavy drop shadows. Recipe cards rest on `surface-container-lowest` (`#FFFFFF`) over the soft cream `surface` (`#FFF8F6`), lifted on hover by a subtle warm ambient shadow. Sticky headers and modals use clean solid surfaces without heavy glassmorphism blur.

## Shapes

Cards and containers use generous **rounded corners** (`16px` for recipe cards and panels, `20px` for modals) to feel approachable and organic. **Primary and secondary action buttons use slightly rounded corners (`8px`)** so interactive controls remain crisp and distinct from soft card containers. Ingredient filter chips and category tags use full pill rounding (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Motion is gentle, responsive, and unhurried—like turning the page of a well-loved cookbook. State transitions (hovering cards, toggling ingredient checkboxes, removing chips) settle in 120ms, while modals and drawers enter with a smooth 220ms deceleration. Nothing bounces or loops.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Warm, clear, and practical. Write like a thoughtful friend sharing a trusted weeknight recipe—never robotic or overly cute.
- **Capitalisation:** Title Case for recipe names and page headings; Sentence case for ingredient lists, cooking steps, and helper text.
- **Button and action labels:** Action-oriented verb phrases (`Add Recipe`, `Save Recipe`, `Edit Recipe`, `Clear Filters`). Secondary actions use clean outlined buttons; destructive actions (`Delete`) use subtle icon triggers or confirmation prompts.
- **Empty states:** Helpful and encouraging—if no recipes match the selected ingredients, invite the cook to remove an ingredient chip or add a new recipe.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Modal** → `@components/modal.html` — `modal-standard`, `modal-alert`, `modal-drawer`
- **Searchbar** → `@components/searchbar.html` — `searchbar-standard`, `searchbar-with-suggestions`

