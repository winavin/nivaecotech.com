# Typography, Character Encoding & Mojibake Prevention Rules

## Overview & Background
In PHP/Blade applications edited across different operating systems (e.g., Windows with CRLF/cp1252 vs. Linux/macOS with LF/UTF-8), non-ASCII typography such as middle dots (`·`), curly quotes (`“` / `”`), apostrophes (`’`), and dashes (`—`) can easily become corrupted if interpreted as Windows-1252 or Latin-1 bytes. This produces ugly, unreadable mojibake characters in user-facing pages:
- `Â·` (Middle dot mojibake, caused by UTF-8 `C2 B7` misread as Latin-1)
- `â€œ` and `â€ ` (Left and right double quotation marks)
- `â€™` and `â€˜` (Right and left single quotes / apostrophes)
- `â€”` and `â€“` (Em dash and en dash)
- `â€¢` (Bullet symbol)
- `âœ“` and `âœ` (Checkmark / pencil symbols)
- `?o`, `?T`, `?` or `` (`U+FFFD` Unicode replacement characters / unprintable control characters like `\x9d`)

## Mandatory Rules for All AI Agents and Developers

### 1. Zero-Tolerance for Mojibake Artifacts
- **NEVER** introduce, retain, or commit any of the corrupted byte sequences above into any Blade view, PHP file, database seeder, migration, Vue/Alpine component, CSS, JS, or Markdown file.
- When copying content from older files, briefs, or external websites, always sanitize the text first to strip mojibake.

### 2. Standard HTML Entities for Punctuation in Views
To ensure 100% resilience against character set conversion bugs across different editors, shells, git configurations, and browsers, **ALWAYS** use standard HTML entities for typographic marks in Blade templates and HTML views:
- **Middle Dot Separator**: Use `&middot;` (never `Â·`).
- **Double Quotation Marks**: Use `&ldquo;` and `&rdquo;` (or standard ASCII straight quotes `"`). Never allow `â€œ` or `â€ `.
- **Single Quotation Marks / Apostrophes**: Use `&lsquo;` and `&rsquo;` (or standard ASCII straight apostrophe `'`). Never allow `â€™`.
- **Em Dash (`—`)**: Use `&mdash;` (or standard ASCII `-`). Never allow `â€”`.
- **En Dash (`–`)**: Use `&ndash;` (or standard ASCII `-`). Never allow `â€“`.
- **Bullet Points**: Use `&bull;` or semantic HTML `<ul>` / `<li>` elements.
- **Checkmarks**: Use inline SVG icons (Heroicons / Lucide / DaisyUI) or verified clean UTF-8 `✓`.

### 3. Encoding Standards
- All project files must be encoded in **UTF-8 (without BOM)**.
- If dynamic content is stored in database models (e.g. `Testimonial`, `Project`, `Blog`), sanitize strings on save to convert any legacy cp1252 control characters or mojibake into clean UTF-8 text or entities.

### 4. Verification Check Before Completing Any File Edit
- Always check `git diff` on modified files for any unexpected `Â`, `â`, or unicode replacement character ``.
- Run automated scans or tests (`tests/Feature/TypographyEncodingTest.php`) whenever modifying customer-facing pages.
