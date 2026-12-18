# Implementation plan

## Phase 1 — implemented; release QA remediation in progress

- [x] Restructure the homepage around the existing Financial Academy, Digital Software and Creative Studio divisions.
- [x] Add company positioning and practical messaging from the supplied blueprint.
- [x] Improve About page story, approach and division discovery.
- [x] Improve Services overview with clearer fit, answer and CTA paths.
- [x] Improve global navigation and footer defaults without removing CMS control.
- [x] Add shared responsive styles for homepage, division and team sections.
- [x] Standardise public CTAs around exploring a division or contacting the team.
- [x] Preserve existing routes, authentication, CMS, project, team, testimonial and commerce functionality.
- [x] Add non-destructive migration, feature coverage and project documentation.
- [x] Correct the production legacy About hero copy and final homepage CTA through an additive migration.
- [x] Prevent placeholder rich-text markup from rendering as visible team-section copy.
- [x] Replace the homepage generic hero imagery with a clean brand surface and product-led company positioning.
- [x] Add an accessible Financial Academy / Digital Software / Creative Studio showcase with real-project evidence fallback behavior.
- [x] Preserve CMS homepage overrides through an additive product-led copy migration.

### QA findings still open before Phase 1 can be marked complete

- [ ] Run the additive content migration in production and verify the live About hero, final CTA and team section after deployment.
- [ ] Complete responsive browser checks at 360, 390, 430, tablet, 1366, 1440 and large-desktop widths on a real browser/device set.
- [ ] Capture browser-console output and investigate any third-party script errors separately from application tests.
- [ ] Resolve the finance-specific mission/vision and homepage framework content after the owner confirms whether those sections remain on company-level pages.
- [ ] Confirm production SEO/Search Console recrawl and metadata visibility after the copy correction.
- [ ] Complete a live browser review of the new division tabs at desktop, tablet and mobile widths, including keyboard traversal and console capture.

## Phase 2 — not started

Phase 2 has not been implemented. It should begin only after the Phase 1 release gates above are closed and the decisions in `BUSINESS_DECISIONS_REQUIRED.md` are confirmed.
