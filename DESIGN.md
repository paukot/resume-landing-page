## Register & Atmosphere

Cozy dark editorial meets boutique developer craft in an ink and vermilion palette. Blue-black ink ground, warm off-white text, vermilion italics, and pastel mint test-pass indicators. Pretty, calm, and tactile—never neon, harsh black, or loud SaaS-dark.

## Color Roles

- --bg-ground: #14171C (blue-black ink canvas — never pure #000)
- --bg-surface: #1D2128 (satin card surfaces, project frames, code body)
- --bg-elevated: #272C35 (active tabs, code header bar, subtle hover lift)
- --ink-primary: #ECEAE4 (warm off-white headings and primary text)
- --ink-secondary: #A0A6B0 (body descriptions, metadata — AA compliant)
- --ink-muted: #747B87 (line numbers, subtle punctuation)
- --border-soft: rgba(236, 234, 228, 0.08) (1px satin edge)
- --border-hover: rgba(255, 122, 89, 0.28) (soft vermilion hover border)
- --accent-vermilion: #FF7A59 (editorial warmth — italic serif emphasis, primary CTA fill with #14171C ink, gentle hover highlights)
- --accent-pass: #9EE0B8 (pastel mint — strictly for Playwright passing dots, spec badges, active test tabs, focus rings)
- --accent-pass-tint: rgba(158, 224, 184, 0.10) (soft mint pill background)

## Syntax Highlighting

- Keywords / async / await: #9DB4E0 (faded blue)
- Functions / test / expect: #FF7A59 (vermilion)
- Strings / selectors: #E3C98B (pale straw)
- Methods / types: #8FC7CF (soft cyan)
- Comments: #747B87 (italic muted grey)

## Typography

- Display: "Fraunces" (optical size, SOFT 100, weight 400, tracking -0.02em, line-height 1.08; use <em> italics tinted --accent-vermilion on 1-2 words per headline)
- Body & UI: "DM Sans" (15.5px/1.65, max-width 60ch, text-pretty)
- Code, Test Badges & Dates: "JetBrains Mono" (12.5px–13px, tabular-nums)

## Surface Craft & Geometry

- Max width: 1080px; outer padding: 20px mobile / 48px desktop
- Section rhythm: 96px–112px vertical separation
- Border radius: 18px on cards and code frames, 10px on inner panels, 999px on pills and primary buttons
- Satin finish: combine 1px solid var(--border-soft) with inset 0 1px 0 rgba(255, 255, 255, 0.04)
- Atmosphere: one wide, whisper-soft radial glow behind the top of the page (6% vermilion + 4% mint) plus a 2% opacity SVG grain overlay
- Signature graphic: the light strands behind the hero are intentional and stay. They also stand in as the cover of any project without an image. They sit dimmed behind text, can be paused, and are the only decorative graphic on the site

## Motion Rules

- Silky, restrained transitions only: 240ms cubic-bezier(0.22, 1, 0.36, 1)
- Interactive cards lift subtly (translateY(-2px)) and shift border to --border-hover
- Tab switches on the Spec Preview card crossfade in 160ms
- Only project cards arrive on scroll. Zero scroll-triggered fade-ups on headings or body text; full prefers-reduced-motion support

## Hard Bans (Build-Breaking Rules)

- No pure #000000 backgrounds, harsh neon glows, or saturated purple/cyan SaaS gradients
- No glowing blurred orbs behind buttons or cards
- No fake macOS traffic-light dots (red/yellow/green) on code blocks — use a single mint passing dot + filename instead
- No skill-pill clouds, percentage bars, or 20-icon tech grids
- No contact forms (use one-click Copy Email with inline "Copied ✓" confirmation)
- Never render a phone number in the DOM
