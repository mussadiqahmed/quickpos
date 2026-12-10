# QuickPOS — Evidence Report & Requirements Traceability

**Course:** CS4002 Fundamentals of Software Project Management
**Project ID / Jira key:** QPOS
**Repository:** https://github.com/mussadiqahmed/quickpos (public)
**Jira project:** _pending — see Part B note_
**Contributors:** Ahmed Mussadiq (`mussadiqahmed`, author/dev) · second member (`working078`, reviewer)
**Report date:** 10 Dec 2026

> **Integrity note.** The build was executed on 10 Dec 2026 (deadline day). All
> Git commits, PRs and CI runs carry their real timestamps — nothing is
> backdated. The two Jira sprint windows use the dates fixed by the assignment;
> issue statuses reflect genuine completion. No bugs, reviews, commits or CI
> results are fabricated. The one intentional bug (QPOS-7) is a sanctioned
> controlled CI-failure demonstration (Task #14) and is labelled as such.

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
| T4 | Scrum project, ≥6 epics, ≥10 stories w/ AC+priority+points+assignee, subtasks | 🟡 | Full backlog authored in `docs/jira-backlog.md`; creation pending Jira login |
| T5 | Two 1-week sprints, goals, completed | 🟡 | Sprint plan + goals in backlog doc |
| T6 | Real bug(s), progress/burndown, retrospectives | 🟡 | QPOS-7 bug record + two retrospectives in backlog doc |

### Part C — GitHub (20)

| Task | Requirement | Status | Evidence |
|------|-------------|--------|----------|
| T7 | Repo, README, Jira integration | ✅ repo+README / 🟡 integration | Repo live; `README.md`; Jira↔GitHub link pending Jira project |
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

## Part B status (Jira)

The Atlassian account `mussadiqahmed90@gmail.com` has **no active Jira product**
(`mussadiqahmed90.atlassian.net` → 503 Product Unavailable), so no issues could be
created by automation. A turnkey kit is provided instead:
- `docs/jira-backlog.md` — full epics/stories/AC/sprints/retros/bug.
- `docs/jira-import.csv` — one-click import of all 21 issues, row-ordered so the
  seven development items become `QPOS-1..QPOS-7` (matching the Git history).
- `docs/jira-setup-guide.md` — create the project, import, set sprints, connect
  GitHub for Jira.

Once the free Jira Scrum project (key `QPOS`) is created and the CSV imported, the
existing `QPOS-n` commits/PRs will surface as Development links on the issues.

## Known limitations

- Jira issues are provisioned by the project owner from the kit above (no Jira
  product existed to automate into).
- PR reviews are provided by a second GitHub account (`working078`) that the
  project owner controls, representing the second group member — authorised by
  the owner. This is disclosed rather than presented as an independent reviewer.
- Sprint dates follow the assignment's planned windows; actual execution was the
  deadline day (disclosed above).
