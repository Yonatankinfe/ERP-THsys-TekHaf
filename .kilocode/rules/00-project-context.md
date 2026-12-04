# THSys / TEKHAF ERP: project rules for AI agents

## Environment
- CodeIgniter 4 + Bonfire 2, PHP 8.3, MySQL, Bootstrap 5.3, HTMX, Alpine.js,
  DataTables 2, Google Charts (Material), Flatpickr, PhpSpreadsheet.
- Windows + WAMP. Project: C:\wamp64\www\tekhaf-sys. Local URL: http://thsys.c0m
- Use PowerShell-compatible commands. No Linux-only commands.
- Admin area routes: /admin/... Reports module: app/Modules/Reports.

## Never do
- Do not touch `.env`, `writable/`, `vendor/`, or the live/dev database data.
- Do not run `git commit`, `git push`, or `php spark migrate` unless told to.
- Do not run PHPUnit against the live database. Tests run only on the MySQL
  database whose name ends in `_test` (guard in ReportsDatabaseTestCase).
- Do not redeclare an existing method. Before adding a method to any model,
  grep for the name. (FinancialDocumentModel::getSalesByCategory($clientId) is
  legacy and must stay unchanged.)
- Do not create scratch files in the project root. Use `.ai/scratch/`.
- Do not claim tests pass without showing the real command output.

## Architecture
- Thin controller: authorize, call one service method, render. No SQL in controllers.
- Service layer for logic, constants in ReportConstants, lang() for every
  visible string (list new keys), ReportFilter for every filter.
- Keep existing route names, language keys, view variable names.
- Migrations for every schema change, with indexes for filtered/joined columns.

## Data rules (one definition everywhere)
- Approved documents only, soft-deleted excluded (deleted_at IS NULL).
- Owner column of financial documents: user_id.
- Date ranges are half-open: issue_date >= from AND < dateTo + 1 day.
- Timezone: Africa/Addis_Ababa.
- Revenue basis is labeled on every card: grand_total_amount = incl. VAT,
  SUM(quantity * unit_price) = excl. VAT. Never mix them in one card.
- Sales types: cash_sales_invoice, credit_sales_invoice.
- No proforma-to-invoice link data exists yet (Phase 2 builds it). Do not
  report conversion rates until the link is reliable.
- Out of scope: payments, receivables, cost price, margin, stock valuation.

## Frontend rules
- CSS layers in order: admin theme -> themes/Admin/css/erp.css ->
  assets/erp/css/erp-tokens.css, erp-components.css -> module css.
  Prefixes: erp-* (shared), reports-* (module). Tables: erp-table erp-table--compact.
- Calm style: font weights 400/500 (600 only for KPI numbers), no hover
  animation, no decoration, tokens instead of hardcoded colors.
- Alpine: NEVER print PHP values inside x-data, x-show, @click or :class.
  Use constant expressions and data-* attributes with esc($v, 'attr').
- CodeIgniter view(): a partial rendered more than once must be called with
  ['saveData' => false] and must set defaults for every optional variable.
- HTMX lazy sections: use `hx-trigger="intersect once, <event> from:body"`.
  Do NOT use `revealed` (it never fires in the admin layout, which scrolls
  inside a container). Always `hx-include="#reportsFilterForm"`.
- Charts (reports.js): keep the registry, drawChart(id, force), one shared
  IntersectionObserver, one debounced resize, draw once per width. Never use
  MutationObserver, setInterval, polling or ResizeObserver on chart elements.
  Material charts load Roboto on every draw: repeated `css?family=Roboto:medium`
  requests in the Network tab mean a redraw loop.
- Excel export: build into a temp file under WRITEPATH . 'cache', send with
  $this->response->download(), clear output buffers first, suppress PHP
  deprecation output (PHP 8.3 notices once corrupted the xlsx). Export links
  are plain <a> with hx-boost="false". Guard against formula injection.

## Working method
1. Read the relevant files first and state what you found.
2. Propose a short plan and wait for approval before changing code.
3. Change only the files named in the task. List every file you touched.
4. Verify: `php -l` on changed PHP files, the named tests, and the page loads
   without console errors. Show the real output.
5. Finish with `git diff --stat`. Never commit.