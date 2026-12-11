---
name: "AutoOto Design System"
description: "Clean, high-contrast editorial utility design system for AutoOto, a vehicle service reminder web app for cars and motorcycles in Bahasa Indonesia."
---

## Overview

AutoOto combines crisp Swiss-editorial typographic contrast with approachable, calm utility. The interface pairs ultra-light and extra-bold **Outfit** display headings against a quiet `#fafafa` canvas and pure white floating cards, using electric indigo (`#5b4fe9`) for primary actions and clear semantic traffic-light hues for vehicle maintenance urgency. Designed for Flask + Jinja2 plain HTML/CSS templates, every pattern relies on clean semantic structure, generous whitespace, and zero visual clutter.

## Colors

The palette is anchored by an off-white `#fafafa` canvas, pure white `#ffffff` elevated surfaces, and deep charcoal `#1f1f1f` ink. Electric indigo (`#5b4fe9`) drives primary actions and active navigation states, paired with a soft lavender tint (`#eeecfd`) for icon tiles and highlights. Semantic status colors communicate service urgency at a glance.

```yaml
colors:
  primary: "#5b4fe9"
  on-primary: "#ffffff"
  primary-tint: "#eeecfd"
  on-primary-tint: "#3824c8"
  background: "#fafafa"
  on-background: "#1f1f1f"
  surface: "#ffffff"
  on-surface: "#1f1f1f"
  ink: "#1f1f1f"
  on-ink: "#ffffff"
  muted: "#5f5e5e"
  outline: "#e5e2e1"
  status-overdue: "#dc2626"
  status-overdue-bg: "#fee2e2"
  on-status-overdue-bg: "#991b1b"
  status-soon: "#b45309"
  status-soon-bg: "#fef3c7"
  on-status-soon-bg: "#92400e"
  status-safe: "#16a34a"
  status-safe-bg: "#dcfce7"
  on-status-safe-bg: "#166534"
```

## Typography

**Outfit** is used exclusively across the system, leveraging its wide weight range (200 to 800) to create unmistakable hierarchy without a second typeface. Major display headings stack two lines with dramatic weight contrast: the first line in ExtraLight (`200`) sentence case, and the second line in ExtraBold (`800`) UPPERCASE, both in `#1f1f1f` with tight line height.

```yaml
typography:
  display-lg-light:
    fontFamily: "Outfit"
    fontSize: 80px
    fontWeight: 200
    lineHeight: 84px
    letterSpacing: -2px
  display-lg-light-mobile:
    fontFamily: "Outfit"
    fontSize: 32px
    fontWeight: 200
    lineHeight: 36px
    letterSpacing: -0.5px
  display-lg-bold:
    fontFamily: "Outfit"
    fontSize: 80px
    fontWeight: 800
    lineHeight: 84px
    letterSpacing: -2px
  display-lg-bold-mobile:
    fontFamily: "Outfit"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 36px
    letterSpacing: -0.5px
  display-md-light:
    fontFamily: "Outfit"
    fontSize: 56px
    fontWeight: 200
    lineHeight: 60px
    letterSpacing: -1.5px
  display-md-light-mobile:
    fontFamily: "Outfit"
    fontSize: 28px
    fontWeight: 200
    lineHeight: 32px
    letterSpacing: -0.5px
  display-md-bold:
    fontFamily: "Outfit"
    fontSize: 56px
    fontWeight: 800
    lineHeight: 60px
    letterSpacing: -1.5px
  display-md-bold-mobile:
    fontFamily: "Outfit"
    fontSize: 28px
    fontWeight: 800
    lineHeight: 32px
    letterSpacing: -0.5px
  step-number:
    fontFamily: "Outfit"
    fontSize: 64px
    fontWeight: 200
    lineHeight: 68px
    letterSpacing: -2px
  step-number-mobile:
    fontFamily: "Outfit"
    fontSize: 32px
    fontWeight: 200
    lineHeight: 36px
    letterSpacing: -1px
  headline-lg:
    fontFamily: "Outfit"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-md:
    fontFamily: "Outfit"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: -0.25px
  title-lg:
    fontFamily: "Outfit"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Outfit"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Outfit"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Outfit"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Outfit"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Outfit"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Outfit"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-pill:
    fontFamily: "Outfit"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 1.2px
  brand-wordmark:
    fontFamily: "Outfit"
    fontSize: 18px
    fontWeight: 800
    lineHeight: 20px
    letterSpacing: 2.5px
```

## Layout & Spacing

Desktop layouts center within a `1280px` max-width container with generous horizontal padding (`32px`) and airy vertical section spacing (`80px`–`96px`). An 8px base grid governs all spacing tokens.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 80px
  page-margin: 32px
```

## Elevation & Depth

Surfaces rely on **ambient diffuse shadows** rather than borders. Feature cards, notification cards, and call-to-action containers sit cleanly on pure white (`#ffffff`) with zero borders and soft multi-layered shadows (`0 12px 36px -8px rgba(31, 31, 31, 0.06)`). The top navbar is the single exception: flat white with a crisp `1px` bottom border (`#e5e2e1`) and no shadow.

## Shapes

Cards use generous `18px` to `24px` corner radii (`lg` and `xl`). All buttons, status badges, and category pills are fully rounded (`9999px`). Feature and notification icons sit inside `48px` (`w-12 h-12`) rounded-square tiles (`12px` radius) with soft tinted backgrounds.

```yaml
rounded:
  sm: 8px
  md: 12px
  lg: 18px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Interactions feel crisp and responsive without distracting loops. Button hovers and card lifts settle within `150ms` using `ease-out`, animating only `transform`, `opacity`, and `color`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

All UI copy is written in clear, friendly, everyday **Bahasa Indonesia**. Tone is practical, reassuring, and direct—avoiding technical jargon unless naming a specific algorithm feature (e.g., *Linear/Binary Search*, *5 algoritma sorting*). Headings use sentence case on the light first line and uppercase on the bold second line; buttons use action-oriented verb phrases (*Mulai Sekarang*, *Lihat Fitur*, *Masuk ke AutoOto*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

## Do's and Don'ts

- **Do** use the two-line ExtraLight + ExtraBold UPPERCASE heading pattern for hero and major section titles.
- **Do** keep cards borderless with soft diffuse shadows (`shadow-[0_12px_36px_-8px_rgba(31,31,31,0.07)]`) and `rounded-xl` (`24px`) or `rounded-lg` (`18px`).
- **Do** use thin line icons (`Material Symbols Outlined` at `wght 300` or thin `1.5px` stroke SVGs) inside `48px` rounded-square tinted tiles.
- **Don't** add borders to cards or use generic Tailwind colors instead of named tokens.
- **Don't** use gradients on headings or decorative glow blobs.
