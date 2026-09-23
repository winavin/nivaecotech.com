# Browser Testing Policy

## Rule: No Automatic Browser Testing

- **NEVER** initiate automated browser testing, browser subagents (`browser_subagent`), or end-to-end browser workflows automatically for small or routine changes.
- Browser testing and interactive browser sessions are **strictly opt-in**: ONLY run browser tests or browser subagents when the user explicitly and specifically instructs you to do so (e.g., "test this in the browser", "run browser tests", "open the browser to check").
- For small code, UI, or template changes, rely on:
  1. Standard unit/feature tests via `php artisan test --compact` (or targeted test files/filters).
  2. Syntax checks, static analysis, or Pint formatting.
  3. Informing the user of frontend build steps (e.g., `npm run dev` or `npm run build`) if applicable, allowing them to inspect in their active browser.
