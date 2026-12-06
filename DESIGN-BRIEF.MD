# Moneyflow — Design Brief

**Visual direction:** Soft Pastel Minimalist
**Platform:** Web app (responsive, centered content layout with top navigation)
**UI language:** Indonesian

------------------------------------------------------------------------

## 1. Product overview

Moneyflow is a personal finance web app for recording income and
expenses, seeing the remaining balance for a chosen month, and
understanding where money goes. Its signature feature is **voice
capture** ("Catat seketika"): users can say an expense out loud and have
it recorded, with manual entry always available as an alternative.

### Main destinations

The app has four primary destinations in the top navigation:

| Navigation | Page title | Purpose |
|---|---|---|
| Bulan ini | Bulan ini | Dashboard for the selected month: totals, voice capture, spending pattern, latest records |
| Transaksi | Transaksi | Full list of records with month and type filters, plus edit and delete |
| Laporan | Laporan bulanan | Monthly report: income, expenses, net balance, and breakdown per category |
| Kategori | Kelola kategori | Add, view, and deactivate categories, including synonyms for the voice parser |

The top-right area shows the signed-in user's name and an avatar
(initial letter). There is no separate profile or settings screen.

### Product experience goals

1.  Make recording income and expenses quick and straightforward, by
    voice or manually.
2.  Make the remaining balance ("Sisa") immediately visible.
3.  Help users understand spending patterns without overwhelming them.
4.  Encourage awareness of spending through gentle, positive feedback.
5.  Maintain excellent readability and accessibility despite the pastel
    palette.

### Design principles

-   **Calm, not childish:** Pastel colors should feel mature and
    restrained.
-   **Clarity before decoration:** Financial values and transaction
    labels take priority.
-   **Consistent semantics:** Income, expenses, remaining balance, and
    neutral information always use consistent visual treatments.

------------------------------------------------------------------------

## 2. Visual identity and design tokens

Use the following values as the initial design tokens. Centralize them
in the project's theme, CSS variables, or design-token system rather
than scattering raw values throughout components.

### 2.1 Color palette

| Token | Hex | Intended use |
|---|---|---|
| `color-primary` | `#A99ADD` | Primary buttons, selected states, active navigation item, highlights |
| `color-primary-soft` | `#E9E1F7` | Soft purple surfaces, selected backgrounds, active nav pill, avatar background |
| `color-lavender` | `#DCD2F5` | "Sisa" (balance) card and decorative accents |
| `color-mint` | `#D3EBDD` | Income surfaces and positive states |
| `color-peach` | `#F8DCCF` | Expense surfaces and warm accents |
| `color-butter` | `#F8EABF` | Secondary category accents |
| `color-income` | `#639575` | Income text/icons |
| `color-expense` | `#C77970` | Expense text/icons |
| `color-savings` | `#8F7ABD` | Balance emphasis and "Aktif" status accents |
| `color-background` | `#FFFDF9` | Main app background (ivory) |
| `color-surface` | `#FFFFFF` | Cards, header, dialogs |
| `color-surface-muted` | `#F8F6FB` | Subtle section backgrounds |
| `color-border` | `#EEEAF2` | Dividers and borders |
| `color-text` | `#484451` | Primary text |
| `color-text-muted` | `#898392` | Secondary text |
| `color-disabled` | `#C9C5CE` | Disabled controls |

**Color usage rules**

-   Use ivory (`#FFFDF9`) as the main page background.
-   Use white for most cards, the page header, and input surfaces.
-   Use lavender as the brand accent, not as the background for every
    component.
-   Use mint for income and positive financial states.
-   Use peach for expenses and negative financial states.
-   Keep text dark enough to remain readable. Do not use pale pastel
    colors for small text.
-   Never communicate income/expense status through color alone; include
    labels, signs (`+` / `-`), and/or icons. The colored dot next to a
    transaction must always be accompanied by a signed amount.
-   Avoid using all pastel colors in one card. One dominant surface
    color plus a restrained accent is preferred.
-   Chart segment colors identify categories only. Do not use the
    expense color for an income chart or the income color for an
    expense chart; keep the income/expense semantics intact.

### 2.2 Typography

Preferred typefaces:

-   **Poppins:** headings, page titles, prominent balance figures, and
    key metrics.
-   **Nunito Sans:** body text, labels, transaction details, helper
    text, and form fields.

Page headers use a small, letter-spaced uppercase **eyebrow** label
above the page title (for example "MONEYFLOW" above "Bulan ini",
"CATATAN" above "Transaksi"). Card section headers follow the same
pattern (for example "POLA PENGELUARAN" above "Paling banyak keluar").

If these fonts are unavailable in the project, use a close sans-serif
fallback and do not block implementation.

### 2.3 Shape, borders, and elevation

| Component | Radius |
|---|---|
| Main cards | 20–24 px |
| Small cards | 14–16 px |
| Buttons | 14 px |
| Inputs | 12–14 px |
| Icon containers | 12 px |
| Pills/chips/badges | Fully rounded |

-   Prefer subtle borders over heavy shadows.
-   If shadows are used, keep them soft and low contrast.
-   Use consistent border treatment across cards and form fields.
-   Avoid thick outlines and overly decorative gradients.

### 2.4 Iconography and illustration

-   Use one consistent icon family (Lucide, Phosphor, or the project's
    existing icon set).
-   Prefer rounded or outline icons.
-   The microphone icon on the voice capture card sits inside a round
    white button.
-   Optional illustrations: wallet, plant, piggy bank, coins, and simple
    abstract shapes.
-   Illustrations should be small supporting details, never compete with
    financial data.
-   Do not mix emoji, filled icons, and outline icon styles
    indiscriminately.

------------------------------------------------------------------------

## 3. App shell and navigation

-   **Header:** white bar with a bottom border. Left: logo mark (rounded
    square with "M") and the "Moneyflow" wordmark, followed by the
    navigation links (desktop and tablet only). Right: user name and
    avatar (name hidden on mobile, avatar only).
-   **Navigation links:** Bulan ini, Transaksi, Laporan, Kategori. The
    active link is shown with a soft filled pill
    (`color-primary-soft`) and stronger text weight.
-   **Page header:** below the navigation, a white band containing the
    eyebrow, page title, and one contextual control on the right (month
    selector, "+ Catat transaksi" button, or a "Dashboard →" link).
-   **Content area:** centered, with a comfortable maximum width, on the
    ivory background. Cards are stacked vertically with consistent
    spacing.
-   **Mobile navigation:** on phone-sized screens the top navigation
    links move to a **fixed bottom navigation bar** (see 3.1). The top
    header keeps only the logo and the user avatar.

### 3.1 Bottom navigation (mobile)

-   Applies at phone widths (approximately 390 px, up to the tablet
    breakpoint). Tablet and desktop keep the top navigation.
-   Fixed to the bottom edge of the screen, on a white surface with a
    top border (`color-border`) and, if needed, a very soft shadow.
-   Four equal-width items in the same order as the top navigation:
    **Bulan ini, Transaksi, Laporan, Kategori**.
-   Each item has an outline icon above a short label. Icons come from
    the project's single icon family. Never rely on the icon alone; the
    label is always visible.
-   Active item: icon and label in `color-primary` with stronger text
    weight, inside a soft `color-primary-soft` pill. Inactive items use
    `color-text-muted`.
-   Touch targets at least 44 × 44 px; respect the device safe area
    (bottom inset) so the bar is not covered by the home indicator.
-   Add bottom padding to page content so the last card and the
    "+ Catat manual" button are never hidden behind the bar.
-   Semantics: use a `nav` element with an accessible name and mark
    the current page with `aria-current="page"`.
-   The primary page action (for example "+ Catat transaksi") stays in
    the page header or as a full-width button; it is not added as a
    fifth item in the bar.
-   The bar stays visible when scrolling and when switching months.
    Hide it only while the on-screen keyboard is open in forms.

------------------------------------------------------------------------

## 4. Screen specifications

## 4.1 Bulan ini (Home / Dashboard)

**Goal:** Give users an at-a-glance understanding of their position for
the selected month and let them record an expense immediately.

### Layout order

1.  Page header with month selector
2.  Summary cards: Pemasukan, Pengeluaran, Sisa
3.  Voice capture card ("Catat seketika")
4.  Spending pattern card ("Pola pengeluaran")
5.  Latest records ("Terakhir dicatat")
6.  Manual entry button ("+ Catat manual")

### Page header

-   Eyebrow "MONEYFLOW", title "Bulan ini".
-   Month selector on the right with the label "Bulan" and a dropdown
    (for example "Desember 2026"). Defaults to the current month.

### Summary cards

Three compact cards in one row:

-   **Pemasukan:** mint surface; label "Pemasukan"; income amount in the
    income color.
-   **Pengeluaran:** peach surface; label "Pengeluaran"; expense amount
    in the expense color.
-   **Sisa:** lavender surface (`#DCD2F5` or a related accessible
    shade); label "Sisa"; large amount. Sisa = Pemasukan − Pengeluaran
    for the selected month, according to the actual data model.
-   Use consistent number formatting. Do not hardcode example values in
    production UI.

### Voice capture card ("Catat seketika")

-   A prominent card with a strong, calm surface color that stands out
    from the summary cards while staying inside the palette.
-   Eyebrow: "CATAT SEKETIKA".
-   Heading: "Ucapkan pengeluaranmu".
-   Helper example: "Contoh: “Belanja bulanan lima ratus tujuh tiga
    tiga ratus lima lima”."
-   A large round microphone button on the right edge of the card.
-   The spoken sentence is parsed into a category (matched by category
    name or synonym) and an amount (spoken number words converted to
    digits).
-   States: idle, listening, processing, success, and error (for
    example unsupported browser, microphone permission denied, or
    unrecognized sentence). Every state needs clear Indonesian copy and
    a text alternative to voice.
-   Recorded results must be correctable afterwards via "Ubah" in the
    Transaksi page.
-   The microphone button needs an accessible name (for example "Mulai
    merekam pengeluaran") and a visible focus state.

### Spending pattern card ("Pola pengeluaran")

-   Eyebrow "POLA PENGELUARAN", heading "Paling banyak keluar".
-   Left: category list ordered from largest to smallest, each row
    showing category name, amount, and percentage of total expenses
    (for example "Rp345.476 · 76,6%").
-   Right: donut chart of expenses per category with a legend below.
-   Percentages are calculated from the selected month's actual
    expenses. Provide a text summary for screen readers.
-   Empty state when there are no expenses in the selected month.

### Latest records ("Terakhir dicatat")

-   Heading "Terakhir dicatat" and a "Lihat semua →" link to the
    Transaksi page.
-   Show a small, useful number of recent items (about 5).
-   Each row shows category name, date below it, and the signed amount
    aligned right, using semantic income/expense colors.

### Manual entry

-   A centered secondary button "+ Catat manual" below the list opens
    the transaction form (see 4.2).

### Dashboard states

-   **Loading:** skeleton cards and rows.
-   **Empty:** friendly message explaining how to add the first
    transaction by voice or manually, with a clear action.
-   **Error:** concise message and retry action.
-   **Populated:** render actual user data and derived totals.

## 4.2 Catat transaksi (Add / Edit Transaction)

**Goal:** Make recording a transaction fast and unambiguous.

Opened from "+ Catat transaksi" (Transaksi page), "+ Catat manual"
(Bulan ini), or "Ubah" on an existing record (prefilled).

### Required fields

-   Transaction type: Pemasukan / Pengeluaran.
-   Amount.
-   Category (filtered by the selected type, only active categories).
-   Date.

### Optional fields

-   Note / keterangan (shown in the list after the date, for example
    "servis motor").

### Layout and interaction

1.  Title: "Catat transaksi" (or "Ubah transaksi" when editing).
2.  Segmented type selector: "Pemasukan" and "Pengeluaran".
3.  Large amount input with IDR formatting.
4.  Category selector.
5.  Date picker.
6.  Optional note field.
7.  Primary save button.

### Type-specific behavior

-   When Pemasukan is selected, use mint accents.
-   When Pengeluaran is selected, use peach accents.
-   Keep the form layout stable when switching types.
-   Validate amount as a positive numeric value.
-   Prevent accidental duplicate submission while saving.
-   Show field-level validation messages.
-   On success, show a clear success state and update relevant
    totals/lists.
-   If the user navigates away with unsaved changes, follow the
    project's existing unsaved-change pattern.

### Suggested starting categories

These are only suggestions for first-time setup. Categories are
user-managed in the Kategori page (see 4.4).

**Expense categories:** Makanan, Transportasi, Belanja, Servis, Tagihan,
Kesehatan, Pendidikan, Hiburan, Rumah, Lainnya.

**Income categories:** Gaji, Freelance, Bisnis, Hadiah, Investasi,
Lainnya.

Category identity must be communicated by its label, not by color alone.

## 4.3 Transaksi (Transaction History)

**Goal:** Let users find, review, and manage records for a month.

### Components

-   Eyebrow "CATATAN", title "Transaksi", and a primary button
    "+ Catat transaksi" on the right of the header.
-   Two summary cards: "Pemasukan bulan ini" (mint) and "Pengeluaran
    bulan ini" (peach).
-   Filter card containing:
    -   Month picker with the label "Bulan" (for example
        "Desember 2026") and a calendar icon.
    -   Segmented filter on the right: **Semua / Keluar / Masuk**. The
        active segment is shown with a white pill.
-   Transaction list card, ordered from newest to oldest. Each row
    contains:
    -   A small colored dot (income/expense) at the left.
    -   Category name in bold.
    -   Below it: date and note, separated by "·" (for example
        "06 Des 2026 · servis motor").
    -   Signed amount on the right: `-Rp345.476` for expenses,
        `+Rp10.435.435` for income.
    -   Text actions **Ubah** (neutral) and **Hapus** (expense color).

### Behavior

-   Filters (month and type) combine predictably and update the summary
    cards and list together.
-   Provide a clear way to return to "Semua".
-   Confirm destructive deletion with a dialog.
-   After editing/deleting, update totals and lists everywhere.
-   Provide an empty state for months or filters with no records.

## 4.4 Kelola kategori (Category Management)

**Goal:** Let users control the categories used in records, reports,
and voice capture.

### Layout

-   Eyebrow "MONEYFLOW", title "Kelola kategori", and a "Dashboard →"
    link on the right.
-   A narrower, centered column of cards.

### "Tambah kategori" card

-   **Nama:** text input.
-   **Jenis:** select with Pengeluaran / Pemasukan.
-   **Sinonim:** text input with placeholder "contoh: kucing, vet,
    hewan" and helper text "Pisahkan dengan koma agar voice parser
    lebih mudah mengenali kategori."
-   Primary button "Tambah kategori", aligned right.
-   Field-level validation (for example empty name or duplicate
    category name).

### Category lists

-   Two cards, **Pengeluaran** and **Pemasukan**, each listing
    categories.
-   Each row shows: category name, a small rounded status badge
    ("Aktif"), a muted line with the number of transactions
    (for example "3 transaksi") followed by the synonyms separated by
    commas, and a secondary button **Nonaktifkan** on the right.
-   Deactivating a category must not delete existing transactions;
    inactive categories no longer appear in the transaction form or
    voice matching. Use a confirmation dialog and show the
    "Nonaktif" state clearly, with an action to reactivate it.

## 4.5 Laporan bulanan (Monthly Report)

**Goal:** Help users understand where money comes from and where it
goes in a given month.

### Components

-   Eyebrow "MONEYFLOW", title "Laporan bulanan", and a month selector
    ("Bulan") on the right.
-   Three summary cards: **Pemasukan** (mint), **Pengeluaran** (peach),
    **Sisa bersih** (lavender), where Sisa bersih = Pemasukan −
    Pengeluaran for the selected month.
-   **"Ke mana uang keluar" card** (eyebrow in the expense color),
    heading "Pengeluaran per kategori":
    -   Donut chart with a legend on the left.
    -   Category list on the right with a color marker, category name,
        amount, and percentage.
-   **"Dari mana uang masuk" card** (eyebrow in the income color),
    heading "Pemasukan per kategori":
    -   Donut chart with a legend on the left.
    -   Category list on the right with a color marker, category name,
        amount, and percentage.

### Chart guidance

-   Donut charts are used for category share.
-   Keep chart legends readable and color assignments consistent
    between the dashboard and the report.
-   Always show values and percentages in the nearby list; do not rely
    only on color.
-   Make the selected month obvious.
-   A small muted "baru" marker may appear beside a category's
    percentage, but only when the data supports it. Do not claim a
    trend or percentage change without enough comparison data.
-   Provide text summaries or data alternatives for every chart, and
    an empty state for months without data.

------------------------------------------------------------------------

## 5. Reusable component inventory

Build reusable components where appropriate, following the project's
existing component conventions.

Suggested components:

-   `AppShell` — page frame, top navigation, and user area.
-   `TopNavigation` — four primary destinations with active pill
    (tablet and desktop).
-   `BottomNavigation` — the same four destinations as a fixed bottom
    bar with icon and label (mobile).
-   `PageHeader` — eyebrow, title, and one contextual action.
-   `MonthSelector` — month dropdown/picker used on three pages.
-   `SummaryMetricCard` — Pemasukan / Pengeluaran / Sisa metric.
-   `VoiceCaptureCard` — "Catat seketika" card with microphone button
    and its states.
-   `SpendingBreakdownCard` — donut chart plus category list (used in
    Bulan ini and Laporan).
-   `TransactionListItem` — reusable transaction row with Ubah/Hapus
    actions where applicable.
-   `TypeFilter` — Semua / Keluar / Masuk segmented control.
-   `CategoryForm` and `CategoryListItem` — add form and managed rows
    with status badge.
-   `StatusBadge` — "Aktif" / "Nonaktif" pill.
-   `EmptyState` — illustration/message/action.
-   `LoadingSkeleton` — loading placeholders.
-   `ConfirmDialog` — destructive action confirmation.
-   `CurrencyInput` — localized IDR amount input.

Do not create abstractions for one-off elements unless they improve
consistency or maintainability.

------------------------------------------------------------------------

## 6. Data presentation and formatting

### Currency

-   Default currency: Indonesian Rupiah.
-   Display amounts as `Rp10.435.435` (no space after "Rp", dot as
    thousands separator), consistently across the whole app.
-   Use locale-aware formatting (prefer `id-ID` and `IDR` through the
    platform's internationalization APIs).
-   Avoid floating-point formatting errors for money. Follow the
    project's established money representation; integer rupiah values
    are suitable if the app does not support fractional currency.
-   Keep signs consistent in lists: `+Rp500.000` for income and
    `-Rp35.000` for expenses.

### Dates

-   Use Indonesian date labels in the UI.
-   Examples: "06 Des 2026" in lists, "Desember 2026" in month
    selectors.
-   Use one consistent date format throughout the app.
-   Handle timezone consistently with the app's data model.

### Derived values

-   Sisa (Bulan ini) / Sisa bersih (Laporan) = total income − total
    expenses for the selected month, according to the actual data
    model.
-   Category percentages must be calculated from the selected month's
    actual income or expense totals, and shown with one decimal
    (for example 76,6%).
-   Category lists are ordered from largest to smallest.
-   Do not show fake percentage changes, trends, or insights.

------------------------------------------------------------------------

## 7. Interaction, motion, and feedback

Use subtle, purposeful microinteractions:

| Interaction | Expected feedback |
|---|---|
| Button press | Subtle pressed state; optional small scale change |
| Voice recording | Clear listening state on the microphone button, then processing and result |
| Save transaction | Loading state, then success confirmation |
| Switch income/expense | Smooth accent/surface transition |
| Change month | List, cards, and charts update together without a full page jump |
| Navigate | Short, restrained transition |
| Load data | Skeleton placeholders |
| Delete transaction | Confirmation dialog |
| Deactivate category | Confirmation dialog, then status badge update |

Motion should be restrained and respect reduced-motion preferences. Do
not animate large decorative elements continuously.

### Feedback states

Every interactive control should have:

-   Default state
-   Hover state where relevant
-   Pressed/active state
-   Focus-visible state
-   Disabled state
-   Loading state when asynchronous

Use clear, friendly Indonesian copy. Examples:

-   Success: "Transaksi berhasil disimpan."
-   Validation: "Masukkan nominal yang valid."
-   Voice error: "Suara belum terbaca. Coba ucapkan lagi atau catat
    manual."
-   Empty: "Belum ada transaksi. Yuk, catat transaksi pertamamu."
-   Error: "Data belum berhasil dimuat. Coba lagi."

------------------------------------------------------------------------

## 8. Accessibility and usability requirements

-   Maintain readable contrast, especially for text on pastel surfaces.
-   Do not use color as the only indicator of meaning.
-   Use semantic HTML/native controls where applicable.
-   Provide labels for inputs and accessible names for icon-only
    buttons (including the microphone button).
-   Voice capture must never be the only way to record a transaction;
    keep manual entry available.
-   Ensure keyboard navigation and visible focus states.
-   Aim for touch targets of at least 44 × 44 px on mobile.
-   Support text scaling where the platform allows it.
-   Respect reduced-motion settings.
-   Charts need text summaries or accessible data alternatives.
-   Error messages should identify the field and explain how to fix it.

------------------------------------------------------------------------

## 9. Responsive behavior

### Desktop (reference layout)

-   Centered content area with a reasonable maximum width.
-   Top navigation with the four destinations (no bottom bar).
-   Three summary cards in one row; donut chart beside the category
    list.
-   Keep forms (such as Kelola kategori) in a narrower centered column
    and avoid excessively wide inputs.

### Tablet

-   Increase outer margins.
-   Keep top navigation (no bottom bar); summary cards may stay in one
    row or wrap.

### Mobile

-   Single-column page layout.
-   **Navigation is a fixed bottom bar** with the same four
    destinations (see 3.1). The top header shows only the logo and
    avatar.
-   Summary cards stack or wrap when they do not fit side by side.
-   Donut chart stacks above its category list.
-   Transaction rows keep amount visible; "Ubah" and "Hapus" must
    remain reachable with adequate touch targets.
-   Full-width primary actions.
-   No horizontal scrolling.

Do not simply stretch the desktop or mobile layout across other
screen sizes; adapt the information hierarchy.

------------------------------------------------------------------------

## 10. Implementation instructions for coding agents

Before changing code:

1.  Inspect the repository and identify the framework, build system,
    routing, styling approach, component library, and existing
    conventions.
2.  Identify existing pages, reusable components, data models, and
    API/service boundaries.
3.  Reuse the current stack. Do not replace frameworks or introduce a
    new UI library without a strong reason.
4.  Check whether fonts and icon libraries are already installed before
    adding dependencies.
5.  Keep business logic (including the voice parser) separate from
    presentational components where the project architecture supports
    it.

During implementation:

1.  Centralize the design tokens.
2.  Build the app shell first, with top navigation for tablet/desktop and
    bottom navigation for mobile.
3.  Implement the Bulan ini dashboard and reusable financial
    components.
4.  Implement transaction creation, editing, and validation.
5.  Implement Transaksi, Laporan, and Kategori using real application
    data.
6.  Implement voice capture on top of the existing parser and category
    synonyms; do not add settings or profile screens for capabilities
    that do not exist.
7.  Add loading, empty, error, and success states.
8.  Ensure responsive behavior and accessibility.
9.  Keep all labels and user-facing copy in Indonesian unless the
    product requirements explicitly change.
10. Do not invent backend endpoints, authentication flows, or
    persistence behavior. Integrate with existing services; if
    unavailable, clearly isolate mock/demo data and label it as such.

### Code quality expectations

-   Follow existing naming and file organization.
-   Avoid duplicated style values; use tokens.
-   Keep components focused and reusable.
-   Avoid unnecessary dependencies.
-   Do not leave dead buttons or decorative controls that look
    interactive but do nothing.
-   Add or update tests for important calculations (Sisa, percentages),
    the voice parser, and transaction flows where the project has a
    test setup.
-   Run the project's formatter, linter, type checker, and tests when
    available.
-   Fix errors introduced by the implementation.

------------------------------------------------------------------------

## 11. Suggested implementation phases

### Phase 1 — Foundation

-   Establish color, typography, spacing, radius, and shadow tokens.
-   Create app shell with responsive navigation (top navigation on
    tablet/desktop, bottom navigation on mobile).
-   Create reusable buttons, cards, inputs, segmented controls, badges,
    and the month selector.

### Phase 2 — Core finance experience

-   Build the Bulan ini dashboard (summary cards, spending pattern,
    latest records).
-   Build the transaction form with validation and feedback.
-   Build the voice capture card and connect it to the parser.
-   Connect to existing data services.

### Phase 3 — Understanding finances

-   Build Transaksi with month and type filters, edit, and delete.
-   Build Laporan bulanan with income and expense breakdown charts.
-   Add data-based insights only if the data supports them.

### Phase 4 — Categories and polish

-   Build Kelola kategori with synonyms and activate/deactivate.
-   Add loading, empty, error, and confirmation states.
-   Refine responsive layouts, accessibility, and motion.
-   Run quality checks.

------------------------------------------------------------------------

## 12. Acceptance checklist

The implementation is ready for review when:

-   [ ] The visual direction clearly matches Soft Pastel Minimalist.
-   [ ] The color palette and typography are centralized and consistent.
-   [ ] Main background is ivory/off-white, with restrained pastel
    surfaces.
-   [ ] Income and expense use consistent semantic styling, with signs
    and labels in addition to color.
-   [ ] Top navigation (tablet/desktop) and bottom navigation (mobile)
    both contain Bulan ini, Transaksi, Laporan, and Kategori, and the
    active page is clearly indicated.
-   [ ] On mobile the bottom bar stays fixed, respects the safe area,
    and never covers page content.
-   [ ] Bulan ini displays Pemasukan, Pengeluaran, Sisa, voice capture,
    spending pattern, and latest records for the selected month.
-   [ ] Voice capture works end to end, shows all of its states, and
    has a manual alternative.
-   [ ] Users can add, edit, and delete transactions with required
    validation and delete confirmation.
-   [ ] Transaksi filters by month and by Semua / Keluar / Masuk.
-   [ ] Laporan uses actual data and clearly identifies the selected
    month.
-   [ ] Categories can be added with synonyms and deactivated without
    losing past transactions.
-   [ ] No fake totals, trends, percentages, or insights are shown as
    real user data.
-   [ ] Loading, empty, error, and success states are designed.
-   [ ] Navigation works and every visible interactive control has a
    real action.
-   [ ] Desktop, tablet, and mobile (approximately 390 px) layouts
    adapt appropriately.
-   [ ] Text contrast, focus states, touch targets, and chart
    accessibility are addressed.
-   [ ] Existing project conventions and architecture are preserved.
-   [ ] Relevant tests, linting, and type checks pass where configured.

------------------------------------------------------------------------

## 13. Final direction

Build Moneyflow as a **calm, polished personal finance web app** where
recording a transaction can be as simple as saying it out loud. The
experience should feel welcoming and organized, not childish or overly
decorative. Prioritize financial clarity, fast transaction entry,
consistent semantic colors, and useful data visualization.

When there is a conflict between visual decoration and usability,
**choose usability**. When there is a conflict between this document and
the repository's established technical architecture, preserve the
architecture and adapt the visual specification to it.
