# QuickPOS — Jira Scrum Backlog (QPOS)

Scrum project **QuickPOS** (key `QPOS`). Issue keys below are created in an order
that makes the development items (`QPOS-1..QPOS-7`) match the Git branches,
commits and PRs already pushed, so GitHub development links attach to the right
issues.

> Honesty note: the two sprint windows below are the dates fixed by the
> assignment (23–29 Nov and 30 Nov–6 Dec 2026). The actual build was executed on
> 10 Dec 2026 (deadline day). Statuses reflect real completion; dates reflect the
> assignment's planned schedule. No history is backdated in Git.

## Epics (7)

| Epic | Name | Covers |
|------|------|--------|
| E-HEAD | Navigation & Header | Epic 1 — brand, nav links, Sign-up CTA |
| E-HERO | Hero | Epic 2 — headline, CTA, product mockup |
| E-FEAT | Features | Epic 3 — POS feature cards |
| E-PRICE | Pricing | Epic 4 — Basic/Pro/Enterprise plans |
| E-CONT | Contact & PHP Form | Epic 5 — form + server-side validation |
| E-FOOT | Footer | Epic 6 — copyright, links, social |
| E-CI | Testing & CI | Automated tests, GitHub Actions, project setup |

## Development issues (keys aligned to Git)

| Key | Type | Summary | Epic | Points | Priority | Sprint | Git |
|-----|------|---------|------|--------|----------|--------|-----|
| QPOS-1 | Task | Set up Jira project, GitHub repo, README & CI scaffold | E-CI | 2 | Highest | 1 | commit QPOS-1 |
| QPOS-2 | Story | Build Navigation/Header, Hero and Footer | E-HEAD | 5 | High | 1 | PR #1 |
| QPOS-3 | Story | Build Features and Pricing sections | E-FEAT | 5 | High | 1 | PR #2 |
| QPOS-4 | Story | Implement PHP contact form with server-side validation | E-CONT | 8 | Highest | 2 | PR #3 |
| QPOS-5 | Story | Add automated tests and GitHub Actions CI | E-CI | 5 | High | 2 | PR #4 |
| QPOS-6 | Story | Responsive layout & accessibility pass (375/768/1280) | E-HERO | 3 | Medium | 2 | (CSS in PR #1/#2) |
| QPOS-7 | Bug | Email-format validation removed — CI regression | E-CI | 2 | High | 2 | PR #5 |

## Additional stories (to cover all epics; ≥10 stories total)

| Key | Type | Summary | Epic | Points | Priority | Sprint |
|-----|------|---------|------|--------|----------|--------|
| QPOS-15 | Story | Navigation links & CTA scroll behaviour | E-HEAD | 2 | Medium | 1 |
| QPOS-16 | Story | Hero product mockup (SVG checkout) | E-HERO | 3 | Medium | 1 |
| QPOS-17 | Story | Feature cards: icons & copy | E-FEAT | 2 | Medium | 1 |
| QPOS-18 | Story | Pricing plans & CTAs (no payment) | E-PRICE | 3 | High | 2 |
| QPOS-19 | Story | Thank-you page & success flow (PRG) | E-CONT | 3 | Medium | 2 |
| QPOS-20 | Story | Footer links & social placeholders | E-FOOT | 2 | Low | 2 |
| QPOS-21 | Story | README & local run / testing docs | E-CI | 2 | Medium | 2 |

Totals: 12 Stories, 1 Task, 1 Bug across 7 Epics.

## Two sample detailed stories (with acceptance criteria)

### QPOS-4 — Implement PHP contact form with server-side validation
**Description:** As a shop owner, I want to send QuickPOS a message so I can book
a demo, and I want clear feedback if I miss a field.
**Acceptance criteria:**
- Form has Name, Email, Message and submits via POST.
- Server validates required fields and email format (`filter_var`).
- Invalid input re-renders with understandable messages and preserves entries (escaped).
- Valid input redirects to a thank-you page (POST/Redirect/GET).
- No database, email delivery or authentication required.
**Points:** 8 · **Priority:** Highest · **Sprint:** 2

### QPOS-5 — Add automated tests and GitHub Actions CI
**Description:** As a developer, I want automated checks so regressions are caught
before merge.
**Acceptance criteria:**
- ≥4 tests: empty name, invalid email, empty message, valid input accepted.
- Validation logic testable without the web form.
- CI runs on feature/bugfix pushes and PRs to main.
- CI lints every `.php` file (`php -l`) and runs the tests; a failure fails the job.
**Points:** 5 · **Priority:** High · **Sprint:** 2

## Sprints

- **Sprint 1 — 23–29 Nov 2026.** Goal: *Project setup and foundational sections
  (Header, Hero, Features) with initial reviewed PRs.* Issues: QPOS-1, 2, 3, 15, 16, 17.
- **Sprint 2 — 30 Nov–6 Dec 2026.** Goal: *Pricing, Contact form with PHP
  validation, Footer, automated testing, CI and responsive/bug fixes.* Issues:
  QPOS-4, 5, 6, 7, 18, 19, 20, 21.

## Retrospectives

**Sprint 1 — went well:** clean repo + PR workflow from day one; the SVG mockup
gave the hero a distinctive, non-template look. **Problems:** grouping three
sections into one PR made the review larger than ideal. **Action:** one section
per PR in Sprint 2.

**Sprint 2 — went well:** server-side validation was isolated into a pure
function, so the automated tests were easy; CI caught the deliberately-introduced
email regression immediately. **Problems:** execution compressed into the final
window rather than spread across the planned dates. **Action:** start CI and tests
earlier in future projects so green pipelines exist from the first feature branch.

## Bug record

**QPOS-7 — Email-format validation removed (CI regression).**
Repro: submit `not-an-email` → it was accepted. Root cause: the `filter_var`
email check was removed (deliberately, to demonstrate CI catching failures —
Task #14). Detected by the `invalid email is rejected` test; CI run went red.
Resolution: restored the check and added a regression test. CI green; merged via PR #5.
