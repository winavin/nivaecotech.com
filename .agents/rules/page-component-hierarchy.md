# Page Component Hierarchy & Modularization Rule

## Overview & Architecture
To keep application views maintainable, readable, and performant, page templates must not become monolithic. When a page has multiple distinct visual or logical sections (e.g., hero, metrics/stats, client scrollers, about, methodology, team/leadership, testimonials, portfolio, blog insights, and contact forms), it must be decomposed into co-located, single-file Livewire components (SFCs).

---

## Directory Hierarchy Standard
For any page in `resources/views/pages/`:
1. **Parent Page Component**:
   - Location: `resources/views/pages/{namespace}/⚡{page-name}.blade.php` (or `{page-name}.blade.php`)
   - Role: Orchestrator responsible for page metadata (e.g., `#[Layout]`, `#[Title]`), above-the-fold asset preloading (`@push('preload')`), and assembling child section components.
   - Recommended Size: **< 100 lines**.

2. **Co-located Components Directory**:
   - Location: `resources/views/pages/{namespace}/{page-name}/`
   - Resides in the **exact same folder** as the parent page file, using the parent page name (without emoji).
   - Contains all section-specific subcomponents.

3. **Subcomponent Files**:
   - Format: Livewire Single-File Components (SFCs) with emoji prefix: `⚡{section-name}.blade.php`
   - Path example: `resources/views/pages/guest/welcome/⚡hero.blade.php`

---

## Component Invocation Syntax
Livewire 4 namespaces `resources/views/pages` as `pages::`. Reference page subcomponents using standard Livewire tag syntax:
```blade
<livewire:pages::{namespace}.{page-name}.{component-name} />
```

### Example: Guest Welcome Page
```blade
<div>
    <livewire:pages::guest.welcome.hero />
    <livewire:pages::guest.welcome.stat-strip />
    <livewire:pages::guest.welcome.client-marquee />
    <livewire:pages::guest.welcome.about />
    <livewire:pages::guest.welcome.trust-strip />
    <livewire:pages::guest.welcome.services />
    <livewire:pages::guest.welcome.methodology />
    <livewire:pages::guest.welcome.leadership />
    <livewire:pages::guest.welcome.testimonials />
    <livewire:pages::guest.welcome.featured-portfolio />
    <livewire:pages::guest.welcome.insights />
    <livewire:pages::guest.welcome.cta-banner />
    <livewire:pages::guest.welcome.contact-section />
</div>
```

---

## Implementation Guidelines

### 1. Encapsulate Data & State
Each subcomponent should be self-contained:
- If a section queries database models (e.g., testimonials, featured projects, latest blogs), place the query or `#[Computed]` property inside that specific component's PHP block.
- Static presentation arrays (such as client logos or team rosters) should reside within that component's `with()` or mount method.

### 2. Typography & Mojibake Prevention
All subcomponents must strictly comply with the typography and encoding rules:
- Always use standard HTML entities: `&middot;`, `&mdash;`, `&ndash;`, `&ldquo;`, `&rdquo;`, `&lsquo;`, `&rsquo;`, `&bull;`.
- Never introduce corrupted UTF-8 byte sequences or mojibake (`Â·`, `â€œ`, `â€ `, `â€™`, etc.).

### 3. Image Preloading & Performance
- Above-the-fold high-priority image preload links stay in the parent page's `@push('preload')` block.
- All `<img>` tags inside components must specify explicit dimensions (`width`, `height`), `loading="eager"`, `decoding="async"`, and fallback error handlers where appropriate.
