# Changelog

## 2026-12-18 — Product-led homepage direction

- Replaced the homepage’s generic full-screen hero image with the approved media-free positioning: `Practical education. Business software. Creative production.`
- Added an accessible three-division showcase for Financial Academy, Digital Software and Creative Studio with keyboard navigation, mobile stacking and restrained transitions.
- Used published project media only when a real featured project is available; otherwise the showcase presents an honest typographic evidence panel instead of a fabricated product screen.
- Added an additive homepage CMS migration so the new default copy is deployed without removing future CMS overrides.
- Preserved public routes, project records, authentication, CMS editing and existing non-homepage hero behavior.

## 2026-12-18 — Phase 1 website improvement

- Restructured the public homepage around the three existing business divisions.
- Added company-level positioning, selected work, process and team sections using existing CMS, project and team records.
- Updated About and Services page messaging with division-specific routes and practical next steps.
- Improved public navigation and footer defaults while preserving existing CMS-managed overrides and routes.
- Added restrained responsive styles for the new company-level sections and cards.
- Added a non-destructive CMS/navigation migration and a Phase 1 positioning feature test.
- Preserved authentication, portal routing, commerce, CMS editing and existing page sections.

## 2026-12-18 — Critical Phase 1 QA remediation

- Added an additive migration for known production legacy About copy and the homepage `Explore Tools` CTA payload.
- Suppressed empty/placeholder team-section rich text instead of displaying literal `<br>` markup.
- Added regression assertions for the corrected homepage CTA and team-section placeholder handling.
- Documented the remaining release gates: production migration verification, device-width QA, console capture, and owner decisions on finance-specific company-page content.
- Restored the `Student of Money` label to the Financial Academy card on the homepage.
