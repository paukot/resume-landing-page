## Register & Atmosphere

Cozy dark editorial meets boutique developer craft (inspired by Rosé Pine). Velvety twilight slate, warm cream ink, soft dusty rose italics, and pastel mint test-pass indicators. Pretty, calm, and tactile—never neon, harsh black, or loud SaaS-dark.

## Color Roles

- --bg-ground: #191724 (velvety dusk canvas — never pure #000)
- --bg-surface: #1F1D2E (satin card surfaces, project frames, code body)
- --bg-elevated: #26233A (active tabs, code header bar, subtle hover lift)
- --ink-primary: #EAE6F5 (warm cream-lavender headings and primary text)
- --ink-secondary: #A6A0C2 (body descriptions, metadata — AA compliant)
- --ink-muted: #7B7596 (line numbers, subtle punctuation)
- --border-soft: rgba(234, 230, 245, 0.08) (1px satin edge)
- --border-hover: rgba(235, 188, 186, 0.28) (soft dusty rose hover border)
- --accent-rose: #EBBCBA (editorial warmth — italic serif emphasis, primary CTA fill with #191724 ink, gentle hover highlights)
- --accent-pass: #9EE0B8 (pastel mint — strictly for Playwright passing dots, spec badges, active test tabs, focus rings)
- --accent-pass-tint: rgba(158, 224, 184, 0.10) (soft mint pill background)

## Syntax Highlighting (Rosé Pine Native)

- Keywords / async / await: #C4A7E7 (soft iris)
- Functions / test / expect: #EBBCBA (dusty rose)
- Strings / selectors: #F6C177 (warm champagne gold)
- Methods / types: #9CCFD8 (soft foam)
- Comments: #7B7596 (italic muted slate)

## Typography

- Display: "Fraunces" (optical size, SOFT 100, weight 400, tracking -0.02em, line-height 1.08; use <em> italics tinted --accent-rose on 1-2 words per headline)
- Body & UI: "DM Sans" (15.5px/1.65, max-width 60ch, text-pretty)
- Code, Test Badges & Dates: "JetBrains Mono" (12.5px–13px, tabular-nums)

## Surface Craft & Geometry

- Max width: 1080px; outer padding: 20px mobile / 48px desktop
- Section rhythm: 96px–112px vertical separation
- Border radius: 18px on cards and code frames, 10px on inner panels, 999px on pills and primary buttons
- Satin finish: combine 1px solid var(--border-soft) with inset 0 1px 0 rgba(255, 255, 255, 0.04)
- Atmosphere: one wide, whisper-soft radial glow behind the top of the page (6% rose + 4% mint) plus a 2% opacity SVG grain overlay

## Motion Rules

- Silky, restrained transitions only: 240ms cubic-bezier(0.22, 1, 0.36, 1)
- Interactive cards lift subtly (translateY(-2px)) and shift border to --border-hover
- Tab switches on the Spec Preview card crossfade in 160ms
- Zero scroll-triggered fade-ups on body text; full prefers-reduced-motion support

## Hard Bans (Build-Breaking Rules)

- No pure #000000 backgrounds, harsh neon glows, or saturated purple/cyan SaaS gradients
- No glowing blurred orbs behind buttons or cards
- No fake macOS traffic-light dots (red/yellow/green) on code blocks — use a single mint passing dot + filename instead
- No skill-pill clouds, percentage bars, or 20-icon tech grids
- No contact forms (use one-click Copy Email with inline "Copied ✓" confirmation)
- Never render a phone number in the DOM
