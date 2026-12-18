# Mwanafunzi Investor Audit Remediation Plan

## Phase 0 status

- Branch: `audit/phase-0-recon`
- Scope: read-only application and local database reconnaissance.
- Production deployment, destructive actions, secret inspection, and pushes are intentionally excluded from Phase 0.
- Existing untracked `push/` content was preserved and not inspected or modified.

## Baseline and environment

- Laravel application boots locally with the existing PHP/Node setup.
- `php artisan test`: **192 passed, 1,747 assertions**.
- `php artisan migrate:status`: four local migrations are pending:
  - `2026_11_04_000001_seed_public_service_faqs`
  - `2026_11_12_000001_add_soft_deletes_to_media`
  - `2026_12_18_000001_implement_phase_one_company_positioning`
  - `2026_12_18_000002_qa_phase_one_public_copy`
- A baseline query of `Project::gallery()` fails locally because `Media` uses `SoftDeletes` while the local `media.deleted_at` migration is pending. This is a database/code state mismatch and must be resolved through the normal migration process before gallery verification.
- No production commands were run during this phase.

## Reconnaissance inventory

The application already has substantial foundations: service-aware public layouts, portal-host redirects, throttled public forms, reCAPTCHA configuration, cookie settings, sitemap/robots routes, structured data for several content types, admin media/trash routes, private studio-file storage, custom error pages, and a passing feature/unit test suite. The plan below separates those existing capabilities from confirmed gaps.

## Verified findings

Status meanings:

- **CONFIRMED**: the current code or rendered local output demonstrates the gap.
- **PARTIAL**: a related capability exists but does not meet the full requirement.
- **ALREADY FIXED**: the requested behavior is present in the current code and should be protected by regression tests.
- **NOT REPRODUCIBLE**: the finding was not found in tracked source during recon; content/database review may still be required.
- **OWNER INPUT**: implementation depends on verified business/legal/content information.

### Phase 1 — company positioning, legal copy, trust, and design foundation

| Finding | Status | Evidence / implication |
|---|---|---|
| Drafting language remains in public legal copy | CONFIRMED | `database/migrations/2026_10_11_000007_expand_policy_disclosures.php:14` includes “should be confirmed before production launch”; `2026_09_25_000011_seed_cms_page_sections.php:27` and `2026_09_25_000019_seed_static_page_metadata.php:43` include “in development”. |
| “Policy support” appears as a public legal section label | CONFIRMED | `resources/views/public/pages/legal-content.blade.php:51-52`. |
| Privacy page exposes configuration/sandbox wording | CONFIRMED | `resources/views/public/pages/privacy-policy.blade.php:7` renders configuration-derived language and `config('commerce.provider')`; `config/commerce.php:4-7` defaults to `sandbox`. Local rendered `/privacy-policy`, `/terms`, `/refund-policy`, `/risk-disclosure`, `/disclaimer`, and `/cookie-policy` contain audit-flagged terms. |
| Company settings storage and admin validation exist | PARTIAL | `app/Models/SiteSetting.php:16-27,49-65` and `app/Http/Controllers/SiteSettingsController.php:63` support identity/contact fields, but the public layout/schema do not consistently render verified legal identity. |
| Footer identity is hard-coded and incomplete | CONFIRMED | `config/footer.php:4-9` contains fixed contact values and a TODO for verified address, registration, and social links. |
| PDPA/privacy governance details are not represented as a verified first-class configuration | CONFIRMED / OWNER INPUT | Current policy views do not expose verified controller/DPO, registration, jurisdiction, retention schedule, or rights workflow. Legal values must be supplied before publication. |
| Cookie categories and registry are inconsistent | CONFIRMED | `resources/views/partials/cookie-consent.blade.php:4-28` renders optional categories regardless of whether configured; `database/migrations/2026_10_11_000002_create_cookie_registry_table.php:29-34` seeds only essential cookies and omits reCAPTCHA. |
| Shared risk notice is missing from finance-adjacent pages | CONFIRMED | No `<x-risk-notice>` exists; academy learn/course/tool views do not share a consistent inline notice. |
| Team credibility fields are incomplete | CONFIRMED | `app/Models/TeamMember.php:13-18` has no credentials, years, work samples, or certifications fields. |
| Duplicate disclaimer sentence | NOT REPRODUCIBLE | No duplicate source string was found in tracked code; CMS/database content needs a separate owner/content review. |
| Footer/legal capitalization is inconsistent | CONFIRMED | Footer seed uses `Risk disclosure` while public output commonly uses `Risk Disclosure`; normalize labels centrally. |

### Phase 2 — conversion paths, courses, tools, forms, and FAQ

| Finding | Status | Evidence / implication |
|---|---|---|
| Waitlist infrastructure exists | PARTIAL / ALREADY FIXED | `WaitlistController`, course waitlist routes, admin listing/export, consent, reCAPTCHA, and queued user mail exist. It lacks source/locale/IP hash/time-trap/double-submit controls and a stronger confirmation flow. |
| Course catalogue and coming-soon logic are incomplete | CONFIRMED | `resources/views/public/courses/index.blade.php:9-10` lists all courses together; `resources/views/public/courses/show.blade.php:12-16` exposes “To be confirmed” and has limited format/pricing/instructor presentation. Local data has four courses, three coming soon, one live. |
| Product/tool waitlist conversion is incomplete | CONFIRMED | `resources/views/public/tools/show.blade.php:12` falls back to a generic inquiry link rather than a product waitlist action. |
| Contact and booking forms are throttled | ALREADY FIXED | Public routes include throttles; preserve these limits while improving validation and confirmation. |
| Forms lack a robust no-JavaScript and anti-automation strategy | CONFIRMED | `resources/views/components/recaptcha.blade.php:1-6` says JavaScript is required; contact/studio/newsletter use a predictable `website` honeypot and lack a time-trap. |
| Studio booking is a single long form without a dedicated confirmation/email workflow | CONFIRMED | `resources/views/public/studio/book.blade.php:22-50` and `app/Http/Controllers/StudioInquiryController.php:31-99`; uploads are privately stored and size-validated, but there is no clear confirmation page or queued team notification. |
| Contact phone and WhatsApp are not fully separated in configuration/presentation | PARTIAL | `resources/views/public/contact.blade.php:2-5,39-40` uses separate settings with a phone fallback for WhatsApp; labels/hours/reply expectations need verified values. |
| FAQ content quality and service grouping | PARTIAL / OWNER INPUT | FAQ routes/components exist, but the audit requires verified, service-specific questions and answers. No unsupported claims should be invented. |

### Phase 3 — portfolio, case studies, reviews, and people

| Finding | Status | Evidence / implication |
|---|---|---|
| Portfolio gallery/lightbox foundation exists | PARTIAL / ALREADY FIXED | `app/Models/Project.php:20` and `resources/views/public/projects/show.blade.php:21-84` provide gallery, responsive images, lazy loading, dialog markup, and video handling. Local gallery verification is blocked by the pending media soft-delete migration and local projects currently lack featured images. |
| Gallery alt text is not required | CONFIRMED | `AdminProjectController.php:105-110,141` and `2026_09_29_000001_create_services_projects_testimonials.php:84-88` allow nullable `alt_text`. Enforce validation and provide an upgrade path for existing rows. |
| Case study template is structured but not complete | PARTIAL | `resources/views/public/projects/show.blade.php:82-83` conditionally renders several fields, but explicit client/context, status/link presentation, and consistent completeness need review. |
| Case-study content defects need verification | OWNER INPUT | Mambori, NIDEO, Generations Safaris, and Lodgix content cannot be safely rewritten without approved facts. |
| Review origin is implemented | PARTIAL / ALREADY FIXED | `Testimonial.source_url` exists and `resources/views/partials/testimonial-card.blade.php` renders “Review source”; language/service metadata and source-quality validation remain incomplete. |
| Team profile structured data exists | PARTIAL | `resources/views/public/team/show.blade.php:6-12,23` provides Person JSON-LD, but model fields for credentials, experience, certifications, and work samples are absent. |
| Local gallery data is incomplete | CONFIRMED LOCAL DATA ISSUE | Published local projects have no featured image; gallery query also exposes the pending `deleted_at` migration mismatch. Production data must be checked before any content cleanup. |

### Phase 4 — SEO, accessibility, security headers, analytics, and operations

| Finding | Status | Evidence / implication |
|---|---|---|
| Canonical/OG/Twitter foundations exist | PARTIAL / ALREADY FIXED | `resources/views/layouts/public.blade.php:24-36,58-69` renders metadata and canonical URLs, but OG image dimensions/alt are absent and fallback images are not page-specific enough. |
| Blog title is double-escaped | CONFIRMED | Local `/blog` rendered title was `News, notes &amp;amp; market education — Mwanafunzi Investor`; sanitize/normalize CMS entities before escaping once. |
| Query parameters are not stripped from canonicals | CONFIRMED | `app/Support/Seo.php:77-89` preserves query parameters. Define an allowlist or strip tracking/module parameters. |
| Auth/portal pages lack explicit noindex | CONFIRMED | `resources/views/layouts/auth.blade.php:24-34` has no robots meta and `SecurityHeaders` does not add an auth `X-Robots-Tag`. |
| Structured data coverage is partial | PARTIAL | Organization/WebSite, FAQ, Article, Person, and breadcrumbs exist; Service/ProfessionalService and review schema are not present. Do not add ratings unless data and policy permit it. |
| Privacy-friendly analytics integration is absent | ALREADY FIXED / OWNER INPUT | No analytics integration was found and cookie settings disable analytics/marketing. Add only if the owner selects a provider and consent model. |
| Security headers are broadly implemented | ALREADY FIXED | `app/Http/Middleware/SecurityHeaders.php:17-65` provides CSP, HSTS conditions, frame/content/referrer/permissions controls and cache rules. Preserve and regression-test it. |
| Deployment cache script misses event cache | CONFIRMED | `scripts/deploy-cpanel.sh:173-180` clears and rebuilds config/route/view caches but does not run `event:cache`; verify whether event caching is needed by the deployed Laravel version/workflow. |
| Custom error pages exist and are tested | ALREADY FIXED | Existing error views and `CurrentAuditFixesTest` cover them. |
| Accessible arrows/visual-link treatment | NOT REPRODUCIBLE / PLAN TEST | No shared arrow component was confirmed in recon; inspect rendered navigation and add semantic labels/regression tests if the issue remains. |

### Phase 5 — navigation, content architecture, blog, and localization

| Finding | Status | Evidence / implication |
|---|---|---|
| Service-aware global layout exists | PARTIAL / ALREADY FIXED | `resources/views/layouts/public.blade.php:41-51,97-128` supports service-aware navigation and global actions. |
| Client login has too much primary-header weight | CONFIRMED | `resources/views/layouts/public.blade.php:113` places Client login among primary header actions; move it to a utility/footer treatment without breaking portal routes. |
| Portal host redirects and security tests exist | ALREADY FIXED | `RedirectPortalEntryPoints`, portal routes, and `tests/Feature/PortalSubdomainTest.php` cover client/admin redirects, Google callback, and new-tab behavior. |
| Registration-open policy requires an owner decision | OWNER INPUT | Preserve current behavior until the owner confirms whether public registration stays open. |
| Blog related posts and article author relation exist | PARTIAL / ALREADY FIXED | `resources/views/public/journal/show.blade.php:92` has related posts; author display has a brand fallback and needs verification for author-rich output. |
| Thin blog noindex rule is missing | CONFIRMED | `resources/views/public/journal/index.blade.php` has no post-count-based robots logic. Set a documented threshold with owner approval. |
| Swahili scaffolding/hreflang is absent | CONFIRMED / OWNER INPUT | No `lang/sw`, locale middleware, or hreflang implementation was found. Translation scope and canonical language strategy are required. |
| British English consistency is not fully audited | OWNER INPUT / PLAN TEST | Run a content lint pass after owner-approved wording is available. |

### Phase 6 — verification, performance, deployment, and handoff

| Finding | Status | Evidence / implication |
|---|---|---|
| Full test suite baseline passes | ALREADY FIXED | 192 tests and 1,747 assertions pass locally. Add regression coverage for each remediation before completion. |
| Static analysis and browser performance audit not yet run | OPEN | Run Pint, configured static analysis, production build, route checks, and Lighthouse/manual responsive review after implementation. |
| Local migration state is behind code | CONFIRMED | Four migrations are pending; gallery query fails until the local test/verification database is brought into the expected migration state. |
| Production deployment must remain workflow-controlled | REQUIREMENT | Use the existing cPanel workflow only after tests/build/manual checks pass; no production migration or cache action belongs in Phase 0. |

## Proposed implementation sequence

### Phase 1 — identity, positioning, legal/public trust

1. Convert legal/public copy to verified, publishable wording; remove drafting language and sandbox/provider implementation detail from public copy.
2. Create a small, reusable identity/legal settings presentation layer using existing `site_settings` storage rather than duplicating values in views.
3. Add owner-approved identity fields to footer, contact/legal pages, and Organization schema conditionally; do not render empty or unverified fields.
4. Make cookie consent categories data-driven from enabled integrations and expand the cookie registry only for cookies actually used.
5. Add a shared, accessible financial-risk notice to academy/course/tool surfaces where trading or investment content is present.
6. Add team credibility fields only after approved source data exists; keep existing records intact.

Likely files: `resources/views/public/pages/*`, `resources/views/layouts/public.blade.php`, `resources/views/partials/public-footer.blade.php`, `resources/views/partials/brand-schema.blade.php`, `resources/views/partials/cookie-consent.blade.php`, `app/Support/CookieConsentSettings.php`, `app/Models/SiteSetting.php`, settings controller/views, `config/footer.php`, migrations/seeds, and shared components.

### Phase 2 — conversion and form quality

1. Separate live courses from coming-soon roadmap items and hide empty values instead of displaying “To be confirmed”.
2. Add product/tool waitlist conversion using the existing waitlist/admin infrastructure, with a source/type field if needed.
3. Improve form request boundaries, field-level errors, confirmation states, honeypot naming, timing traps, duplicate-submit protection, and consistent reCAPTCHA fallback behavior.
4. Decide whether studio booking needs a confirmation page, team notification, and user acknowledgement email; retain private upload storage and enforce a single documented size policy.
5. Add the verified hours, reply expectations, and independent phone/WhatsApp settings.
6. Replace generic FAQ copy with approved service-specific questions and answers, with accessible animated disclosure behavior.

Likely files: public course/tool views/controllers, `WaitlistController`, `StudioInquiryController`, `NewsletterController`, `PublicSiteController`, form request classes if introduced, recaptcha component/service/rule, routes, FAQ views/data, and tests.

### Phase 3 — proof and portfolio

1. Run pending migrations in an isolated verification database and test media/gallery behavior.
2. Require alt text for new media associations and provide an admin remediation path for existing records.
3. Improve case-study completeness and status/link presentation without inventing project claims.
4. Add approved review language/source metadata and preserve source links.
5. Extend team profile fields and JSON-LD conditionally from verified data.

Likely files: `Project`, `Media`, `Testimonial`, `TeamMember` models/migrations/controllers, project/team/testimonial views, admin forms, and feature tests.

### Phase 4 — SEO, accessibility, and operations

1. Normalize CMS entities before escaping titles/descriptions and add title/description regression tests.
2. Strip only known tracking/query parameters from canonicals; preserve meaningful content parameters where required.
3. Add page-specific OG image metadata including dimensions/alt when an image is available.
4. Add `noindex, nofollow`/equivalent response headers to authentication and private portal surfaces without affecting public pages.
5. Add only justified structured data types from verified content; validate JSON-LD in tests.
6. Decide whether analytics should remain disabled; if enabled, load it only after consent and document the provider/cookies.
7. Confirm deployment cache commands, including whether `event:cache` is appropriate, and add a safe post-deploy health check.

Likely files: `app/Support/Seo.php`, public/auth layouts, `SecurityHeaders`, schema partials, deployment scripts, and SEO/security tests.

### Phase 5 — navigation, blog, and localization

1. Rebalance portal/login links into utility/footer navigation while preserving client/admin redirects and new-tab behavior.
2. Add a documented thin-blog indexing policy based on an approved post threshold.
3. Verify author attribution and article metadata on list/detail pages.
4. Define localization scope before adding Swahili routes, translations, and hreflang.
5. Run a British English/content consistency pass against approved copy.

Likely files: public layout/header/footer, journal index/show, route/middleware localization files if approved, metadata helpers, and browser/feature tests.

### Phase 6 — verification and handoff

1. Run migrations in a disposable verification database and ensure the production migration order is safe.
2. Run the full test suite, formatting/static checks, frontend production build, route cache/config cache checks, and deployment-script dry-run checks where supported.
3. Manually inspect desktop/mobile public pages, forms, portal redirects, cookie consent, keyboard behavior, focus states, dialogs, and error pages.
4. Run Lighthouse or equivalent performance/accessibility checks on representative public pages.
5. Update `CHANGELOG.md`, `TESTING_REPORT.md`, and `IMPLEMENTATION_PLAN.md` with actual results.
6. Deploy only after owner approval and a clean verification report; then run the existing workflow’s health checks and record the deployment status.

## Data and migration strategy

- Prefer additive migrations and existing `site_settings`/CMS structures.
- Do not delete records, rewrite production content, or silently invent identity, pricing, legal, testimonial, or case-study data.
- Candidate additive schema changes, subject to implementation review:
  - verified company/legal identity settings or a normalized settings registry;
  - waitlist source/locale/IP-hash and anti-duplication metadata;
  - course format, instructor reference, and explicit price/currency fields if the current schema cannot represent them;
  - product waitlist linkage;
  - team credentials/experience/work-sample fields;
  - testimonial language/service/source metadata;
  - project/client-context and media-alt enforcement support.
- Avoid a database `NOT NULL` change for existing media alt text until all existing records have been audited and remediated.
- The pending media soft-delete migration must be applied to the verification database before gallery QA; production application of pending migrations requires a separate deployment approval.

## Packages and implementation constraints

- No new package is required initially. Use Laravel 12, Blade, existing JavaScript/CSS, existing validation, and current deployment tooling.
- Introduce a dependency only if the existing stack cannot provide a clearly tested requirement; record the reason and lockfile changes.
- Reuse existing components and route names. Preserve authentication, portal host redirects, queue behavior, and database records.

## Risks and controls

| Risk | Control |
|---|---|
| Publishing inaccurate legal/company claims | Require owner-provided identity, jurisdiction, registration, tax, DPO, retention, and rights details before rendering them publicly. |
| Breaking portal authentication or OAuth | Preserve current routes/middleware and run `PortalSubdomainTest` plus browser smoke tests on client/admin hosts. |
| reCAPTCHA blocks valid users | Keep server-side verification, improve token lifecycle/error handling, test hostname/site-key configuration, and provide a clearly documented operational fallback rather than bypassing verification. |
| Upload/storage regressions | Keep private disk storage, enforce documented limits, test MIME/size handling, and verify cPanel permissions/quota separately. |
| Production migrations or cache drift | Use the existing deployment workflow, verify migration status, rebuild caches in order, and run health checks. |
| SEO regressions from copy/schema changes | Add route/metadata/JSON-LD tests and inspect representative rendered pages. |
| Unsupported testimonials/case-study claims | Use only existing or owner-approved content; do not fabricate statistics, ratings, or outcomes. |

## Test plan for implementation phases

- `php artisan test` after every phase; add focused regression tests for each changed behavior.
- `php artisan route:list --except-vendor` and route smoke requests for public, auth, portal, sitemap, robots, policy, FAQ, course, tool, blog, and project paths.
- `php artisan migrate:fresh --seed` only against a disposable local/test database when required; never against production.
- `vendor/bin/pint --test` if available; run configured PHP/static analysis and report if none is configured.
- `npm run build` (or the repository’s documented production build command) and inspect generated asset references.
- Browser/manual checks at desktop and mobile widths: navigation, footer links, FAQ disclosure, forms, focus/keyboard behavior, cookie consent, galleries/lightboxes, and portal redirects.
- Metadata checks: title, description, canonical, robots, OG/Twitter tags, JSON-LD validity, and no accidental `&amp;amp;` output.
- Security checks: headers, CSP, auth noindex, throttles, CSRF, reCAPTCHA behavior, honeypot/timing protections, and upload validation.
- Performance checks: representative Lighthouse/accessibility audit, image dimensions/lazy loading, asset caching, and absence of console errors.

## Owner decisions required before implementation

1. Legal company name, registration number, tax number, jurisdiction, verified address/country, support contact, DPO/privacy contact, PDPC status/registration, rights request process, and retention periods.
2. Final legal wording approval for privacy, terms, refund, risk disclosure, disclaimer, and cookie policy.
3. Confirmed phone, WhatsApp, email, support hours, expected reply time, and whether public registration remains open.
4. Course/tool status, format, duration, instructor identity, pricing/currency, package inclusions, and next-intake timing.
5. Approved FAQ questions/answers and service mapping.
6. Approved team credentials, experience, certifications, work samples, and public contact links.
7. Approved case-study client/context, stack, outcomes, statuses, and external links.
8. Review origin/language/source URLs and permission to display any ratings or review excerpts.
9. Analytics decision and provider, if any; otherwise keep analytics/marketing disabled.
10. Swahili translation scope and thin-blog indexing threshold.

## Phase 0 conclusion

The audit findings are not all implementation-ready: several are confirmed code gaps, while legal identity, content, pricing, testimonials, translations, and analytics require owner decisions. The application has a strong existing foundation and a passing baseline suite, but the pending local migrations and the confirmed policy/SEO/form gaps should be addressed in the phased order above.

Phase 0 is complete. No application code was changed, no data was deleted, and nothing was pushed. Implementation should begin only after this plan and the owner-input list are reviewed.
