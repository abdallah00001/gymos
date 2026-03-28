# Design System Document: The Kinetic Authority

## 1. Overview & Creative North Star
### The Creative North Star: "Kinetic Brutalism"
This design system moves away from the polite, sterile layouts of traditional SaaS. Instead, it embraces **Kinetic Brutalism**—a high-energy, editorial approach that mirrors the raw power of a premium training facility. We achieve this through aggressive typography scales, intentional asymmetry, and a "dark-mode first" depth model. 

The goal is to move beyond "functional" to "motivational." By overlapping large display type with semi-transparent functional containers, we create a sense of forward motion. We aren't just managing a gym; we are orchestrating performance.

---

## 2. Colors & Surface Philosophy
The palette is rooted in deep, weighted neutrals (`surface-dim`) to establish authority, punctuated by a high-vis primary (`primary-fixed`) that demands action.

### The "No-Line" Rule
**Explicit Instruction:** 1px solid borders are prohibited for sectioning. Boundaries must be defined solely through background color shifts. 
- To separate a sidebar from a main feed, use `surface-container-low` against `surface-background`.
- To define a card, use `surface-container-high` on a `surface-container` background.

### Surface Hierarchy & Nesting
Treat the UI as a physical stack of premium materials.
- **Base Layer:** `surface` (#131313) - The foundation.
- **Mid Layer:** `surface-container-low` (#1C1B1B) - Used for primary content regions.
- **Top Layer:** `surface-container-high` (#2A2A2A) - Used for interactive cards or active states.

### The "Glass & Gradient" Rule
To inject "soul" into the interface, use Glassmorphism for floating overlays (e.g., Modals, Tooltips). 
- **Recipe:** `surface-variant` at 60% opacity + `backdrop-blur: 20px`.
- **Signature Textures:** Use a subtle linear gradient on primary CTAs: `primary-fixed` (#C8F308) to `primary-fixed-dim` (#AFD500). This prevents the "electric lime" from appearing flat and digital.

---

## 3. Typography
We utilize a dual-font system to balance editorial impact with functional clarity.

*   **Display & Headlines (Lexend):** A geometric sans-serif that feels expansive and authoritative. Use `display-lg` (3.5rem) for big data hits (e.g., total gym revenue) to create a "dashboard-as-art" feel.
*   **Body & Labels (Inter):** The workhorse. Used for high-density data and functional labels.

**The Power Scale:** 
Maintain a high contrast between headlines and body text. A `headline-lg` should often sit near a `body-sm` to create an "Editorial Stack" that feels intentional and premium.

---

## 4. Elevation & Depth
In this design system, elevation is an environmental property, not a drop-shadow effect.

*   **Tonal Layering:** Depth is achieved by stacking. A `surface-container-highest` card sitting on `surface` provides a natural, soft lift.
*   **Ambient Shadows:** For floating elements (Modals/Popovers), use an extra-diffused shadow: `offset-y: 20px`, `blur: 40px`, `color: rgba(0, 0, 0, 0.4)`. Never use pure black shadows; tint them with a hint of the `on-surface` hue.
*   **The "Ghost Border" Fallback:** If accessibility requires a container edge, use `outline-variant` (#444933) at **15% opacity**. It should be felt, not seen.

---

## 5. Components

### Buttons
- **Primary:** `primary-fixed` background with `on-primary-fixed` text. Roundedness: `md` (0.75rem). Use uppercase `label-md` for weight.
- **Secondary:** `surface-container-highest` background with `primary-fixed` text. This maintains energy without competing with the main CTA.
- **Tertiary:** No background. `primary-fixed` text with a 2px underline on hover.

### Performance Chips
- **Action Chips:** Use `secondary-container` with `on-secondary-container` text. 
- **Status Chips:** High-contrast backgrounds (e.g., `error-container` for overdue memberships) but keep text legible with `on-error-container`.

### Input Fields
- **Styling:** Use `surface-container-highest` as the fill. 
- **Active State:** Change the `outline` token to 100% opacity. Forbid the "blue glow" default; use `primary-fixed` as a thin underlight.

### Data Visualization & Cards
- **The "No-Divider" Rule:** Forbid 1px dividers between list items. Use `spacing-4` (0.9rem) of vertical white space or a subtle shift from `surface-container-low` to `surface-container-lowest` to delineate rows.
- **High-Contrast Viz:** Use `primary-fixed` (Electric Lime) for growth metrics and `tertiary-fixed-dim` (Vibrant Orange) for alerts or secondary data streams.

### Specialty Component: The "Metric Hero"
A large, `surface-container-high` card using `display-lg` typography for a single data point (e.g., "84% Occupancy"). This should use a background glassmorphic "wash" of `primary-fixed` at 5% opacity to highlight its importance.

---

## 6. Do's and Don'ts

### Do
- **Do** use `display-lg` typography for non-traditional purposes, like large background watermarks behind lists.
- **Do** utilize `spacing-16` (3.5rem) for section breathing room to maintain a "Premium Gallery" feel.
- **Do** stack `surface` tiers to create hierarchy rather than adding more lines.

### Don't
- **Don't** use "Electric Lime" (`primary-fixed`) for large background areas; it is a laser, not a paint bucket. Use it only for focus and action.
- **Don't** use standard 1px borders. If you feel a border is needed, your background color contrast is likely too low.
- **Don't** use 100% black. Always use `surface` (#131313) to allow for subtle shadows and depth transitions.