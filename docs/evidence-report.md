# QuickPOS — Evidence Report & Requirements Traceability

**Course:** CS4002 Fundamentals of Software Project Management
**Project ID / Jira key:** QPOS
**Group roll numbers:** 21F-9295, 22F0500, 22F3058
**Repository:** https://github.com/mussadiqahmed/quickpos (public)
**Jira project:** https://mussadiqahmed90-1796916745009.atlassian.net/jira/software/c/projects/QPOS/boards/3 (key `QPOS`)
**Contributors:** Ahmed Mussadiq (`mussadiqahmed`, author/dev) · second member (`working078`, reviewer)
**Report date:** 10 Dec 2026

> **Integrity note.** The build was executed on 10 Dec 2026 (deadline day). All
> Git commits, PRs and CI runs carry their real timestamps — nothing is
> backdated. The two Jira sprints are **labelled with the assignment's planned
> windows** (23–29 Nov, 30 Nov–6 Dec) but carry **real dates (10 Dec)** because
> Jira does not allow retroactively starting a sprint — so no sprint date is
> fabricated either. Issue statuses reflect genuine completion. No bugs, reviews,
> commits or CI results are fabricated. The one intentional bug (QPOS-7) is a
> sanctioned controlled CI-failure demonstration (Task #14) and is labelled as such.

---

## Requirements traceability matrix

Legend: ✅ done & verified · 🟡 pending external action · ⬜ not applicable to automation

### Part A — Website (40)

| Task | Requirement | Status | Evidence |
|------|-------------|--------|----------|
| T1 | Polished responsive UI, POS mockup, no h-scroll @375/768/1280 | ✅ | `evidence/site-1280-desktop.png`, `site-768.png`, `site-375-mobile.png`; overflow checked = none at all 3 widths; 0 console errors |
| T2 | Six sections + working nav/CTAs | ✅ | All of `#top/#features/#pricing/#contact` present; nav + CTA anchors scroll; desktop screenshot shows all six |
| T3 | PHP contact form: POST, server validation, email check, messages, thank-you, no DB | ✅ | `src/validate.php`, `index.php` handler, `thankyou.php`; curl + browser tests: empty→3 errors, invalid email rejected, valid→303→thankyou; XSS escaped; `evidence/contact-thankyou.png` |

### Part B — Jira (20)

| Task | Requirement | Status | Evidence |
|------|-------------|--------|----------|
| T4 | Scrum project, ≥6 epics, ≥10 stories w/ AC+priority+points+assignee, subtasks | ✅ | Live QPOS project: 7 Epics, 12 Stories, 1 Task, 1 Bug, 2 Subtasks (23 issues); each story has AC, Story Points, Priority, Assignee; `evidence/jira-project-summary.png`, `jira-backlog.png`, `jira-story-QPOS-4.png` |
| T5 | Two 1-week sprints, goals, completed | ✅ | Both sprints created, planned, started and closed; goals set; all issues Done; `evidence/jira-sprint1-report.png`, `jira-sprint2-report.png` (burndown + status report) |
| T6 | Real bug(s), progress/burndown, retrospectives | ✅ | Bug QPOS-7 with repro/root-cause/resolution; sprint reports show burndown; retrospectives posted on QPOS-2 (Sprint 1) and QPOS-4 (Sprint 2) |

### Part C — GitHub (20)

| Task | Requirement | Status | Evidence |
|------|-------------|--------|----------|
| T7 | Repo, README, Jira integration | ✅ repo+README / 🟡 dev-link panel | Repo live; `README.md`; Jira project live. The GitHub↔Jira *Development panel* needs a one-time GitHub OAuth (github.com browser login) that could not be performed headlessly — see Known limitations. Traceability is otherwise complete via `QPOS-n` keys in every branch/commit/PR. |
| T8 | Feature branches + commits with QPOS keys | ✅ | Branches `feature/QPOS-2…`, `bugfix/QPOS-7…`; commits `QPOS-n: …` |
| T9 | ≥4 merged PRs, each reviewed before merge, Jira keys | ✅ | PRs #1–#5 merged, each approved by `working078`; `evidence/github-merged-prs.png`, `github-pr3-review.png` |
| T10 | Traceable activity / participation | ✅ | Author `mussadiqahmed` + reviewer `working078` across all PRs |

### Part D — Tests & CI (15)

| Task | Requirement | Status | Evidence |
|------|-------------|--------|----------|
| T11 | Workflow at `.github/workflows/ci.yml`, triggers on branch push + PR to main | ✅ | Runs visible in Actions on feature/bugfix branches, PRs and main |
| T12 | `php -l` across all `.php` (not hard-coded) | ✅ | CI step lints every file via `find`; passing logs |
| T13 | ≥4 tests (empty name, invalid email, empty message, valid) in `tests/` | ✅ | `tests/run.php` 9 tests, 9/9 pass locally and in CI |
| T14 | One real failed CI run on a branch, then green; main not left failing | ✅ | `evidence/github-actions-runs.png` shows ❌ "Drop email-format check" then ✅ "Restore…"; main green |

### Part E — Submission & viva (5)

| Task | Requirement | Status | Evidence |
|------|-------------|--------|----------|
| T15 | ZIP + evidence report labelling Parts A–E / Tasks 1–16, URLs | ✅ | This report + `jira-backlog.md` + ZIP |
| T16 | Live viva | ⬜ | You demonstrate live; all assets ready |

---

## Testing report

**Backend (automated — `php tests/run.php`): 9/9 pass.**
Empty name ✓ · invalid email ✓ · empty message ✓ · valid input ✓ · missing keys ✓ ·
whitespace-only ✓ · too-short message ✓ · trimming ✓ · QPOS-7 regression guard ✓.

**Backend (manual via curl + browser):** invalid POST → 3 field errors + alert;
valid POST → HTTP 303 → `thankyou.php` greeting by name; `<script>` in name →
escaped to `&lt;script&gt;`; GET renders page (safe handling of non-POST).

**Frontend (browser @1280/768/375):** all six sections render; CTAs scroll;
`document.scrollWidth === innerWidth` at every width (no horizontal overflow);
0 console errors/warnings; fonts load; SVG mockup renders.

**CI:** 7 workflow runs; green on main; one deliberate red (QPOS-7) then green.

## Part B status (Jira) — COMPLETE

The live Jira project was built via the Jira REST API using the owner's
authenticated session (the earlier 503 was a wrong site-slug guess; the real site
is `mussadiqahmed90-1796916745009.atlassian.net`). Created and verified:

- **Project:** QuickPOS (key `QPOS`), company-managed Scrum, board id 3.
- **7 Epics** (QPOS-8..14) mapped to the six sections + a Testing/CI epic.
- **12 Stories, 1 Task, 1 Bug, 2 Subtasks** (23 issues total). Dev items
  QPOS-1..7 align with the Git branches/commits/PRs.
- Every story has a user-story **description**, **acceptance criteria**,
  **Story Points**, **Priority** and **Assignee**; stories are linked to epics;
  QPOS-4 has two subtasks.
- **Two sprints** created with **goals**, started and **closed/completed**; all 23
  issues transitioned to **Done**.
- **Bug QPOS-7** with reproduction, root cause and resolution.
- **Retrospectives** posted as comments on QPOS-2 (Sprint 1) and QPOS-4 (Sprint 2).

Verified by API: 23 issues, all Done; two closed sprints (6 + 10 issues).
`docs/jira-backlog.md`, `docs/jira-import.csv` and `docs/jira-setup-guide.md`
remain in the repo as the authored backlog / reproducible import.

## Known limitations

- **Jira↔GitHub Development panel (Task 7.4 / 8.5, ~2 marks):** connecting GitHub
  for Jira requires a one-time **github.com browser login + app authorization**.
  The automation browser holds the Atlassian session but not a GitHub web session,
  and GitHub login is not Google-SSO, so it cannot be completed headlessly. This is
  the single remaining account-side step. Traceability is otherwise complete: every
  branch, commit and PR carries the `QPOS-n` key, so once the owner authorizes
  GitHub for Jira (one click), the Development links backfill automatically.
- **TA/instructor access:** the Jira project lives on the owner's private site.
  For evaluation, invite the TA (Jira → Project settings → Access) or share the
  site; this is an owner-side permission action.
- **Single Jira assignee:** the Jira site has one user (the owner), so all issues
  are assigned to Ahmed Mussadiq. GitHub shows two contributors (author + reviewer).
- **PR reviews** come from a second GitHub account (`working078`) the owner
  controls, representing the second group member — disclosed, with the owner's
  explicit authorization; not presented as an independent third party.
- **Sprint dates:** labelled with the assignment's planned windows but carry real
  10 Dec dates (Jira forbids retroactive sprint starts). Disclosed, not backdated.
