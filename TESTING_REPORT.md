# Testing report

## Phase 1 — 2026-12-18

### Product-led homepage update — 2026-12-18

- Replaced the homepage hero’s generic background image with a clean, content-driven hero and the approved company positioning.
- Added regression coverage for the new hero copy and all three division labels.
- Added an accessible tabbed division showcase with arrow-key, Home/End and click behavior; panels use real featured project media only when available.
- Added `2026_12_18_000003_product_led_homepage.php`, which updates known legacy homepage defaults while preserving later CMS edits.
- No backend workflow, authentication, portal, project, testimonial, media or commerce behavior was changed.

### Checks performed

- `php -l app/Http/Controllers/PublicSiteController.php` — passed.
- `php -l database/migrations/2026_12_18_000001_implement_phase_one_company_positioning.php` — passed.
- `php -l database/migrations/2026_12_18_000002_qa_phase_one_public_copy.php` — passed.
- `php -l tests/Feature/PhaseOneCompanyPositioningTest.php` — passed.
- `git diff --check` — passed.
- `php artisan view:clear` — passed.
- `php artisan view:cache` — passed.
- `npm run build` — passed with Vite production output.
- `php artisan test` — passed: **192 tests, 1,751 assertions** in 30.22 seconds on the final serial run.
- `php artisan test --filter PhaseOneCompanyPositioningTest` — passed: 1 test, 27 assertions.
- `php -l database/migrations/2026_12_18_000003_product_led_homepage.php` — passed.
- `npm run build` — passed with Vite production output after the homepage interaction update.
- `php artisan view:cache` — passed after the homepage Blade restructuring.

### Critical QA review — 2026-12-18

- Production browser review of `/`, `/about` and the deployed public navigation was performed at the available desktop viewport. Homepage and Services hierarchy rendered coherently; the About page exposed two defects.
- Found and fixed the legacy About hero title (`Student of money`) with an additive migration that only changes known legacy values.
- Found and fixed a CMS placeholder body that rendered as visible `&lt;br&gt;` in the About team heading area.
- Found and fixed the legacy homepage final CTA label `Explore Tools`, replacing it with the company-level `Explore our divisions` route when the legacy payload is present.
- Added regression coverage for the legacy CTA and placeholder suppression.
- The new migration has not been deployed from this QA pass, so the live site will continue to show the old values until the normal deployment workflow runs.

The test suite covers public routes, CMS editing, navigation, SEO, authentication, portal redirects, security controls, projects, testimonials, media and existing commerce behavior. The Phase 1 test verifies the new homepage, About and Services positioning.

### Manual/visual verification

The affected public routes were rendered through feature route smoke tests and reviewed against the live desktop site. Browser automation could not complete mobile/device emulation or browser-console capture because the local Chrome session was receiving active user input; those remain explicit release checks rather than being claimed as passed.

### Environment note

The local `.env` points at MySQL, which was not running during development. The automated suite uses its configured in-memory SQLite test environment, so no local production database records were modified. The live route inspection confirmed `/`, `/about` and `/services` returned HTTP 200; a full link crawl was not accepted as passed because the site’s `/feed` request did not complete within the manual check.
