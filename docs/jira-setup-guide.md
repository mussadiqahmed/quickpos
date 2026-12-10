# Jira setup guide (QuickPOS / QPOS)

Your Atlassian account (`mussadiqahmed90@gmail.com`) has **no active Jira product**
yet (`mussadiqahmed90.atlassian.net` returns 503 Product Unavailable). Create a
free Jira Software site, then import the backlog. ~10 minutes total.

## 1. Create a free Jira Scrum project (~2 min)

1. Go to https://www.atlassian.com/software/jira → **Get it free** (sign in with
   your existing account — no new signup needed).
2. When the site is ready, **Create project** → **Scrum** template.
3. Name it **QuickPOS**, set the **key to `QPOS`** (important — the Git commits
   already use `QPOS-n`). Choose a **Team-managed** or **Company-managed** project;
   company-managed makes CSV import and separate sprints easiest.

## 2. Import the backlog (~3 min)

1. Project (or site) settings → **Import issues** → **CSV**.
2. Upload `docs/jira-import.csv`.
3. Map columns: `Issue Type`, `Summary`, `Epic Name`, `Epic Link`, `Priority`,
   `Story Points` (map to your Story points field), `Sprint`, `Description`.
4. **Row order matters:** the file lists the seven development items first so they
   become **QPOS-1..QPOS-7** — matching the Git branches/commits. Don't re-sort.
5. Run the import. You'll get 7 Epics, 12 Stories, 1 Task, 1 Bug across the sprints.

> Full content (acceptance criteria, sprint goals, retrospectives, bug record) is
> in `docs/jira-backlog.md` if you prefer to create any issue by hand.

## 3. Sprints (~2 min)

- The CSV tags issues `Sprint 1` / `Sprint 2`. In the Backlog view, confirm the two
  sprints, set dates **23–29 Nov** and **30 Nov–6 Dec 2026**, add the sprint goals
  from `jira-backlog.md`, then Start and Complete each (the work is done).

## 4. Connect GitHub (Task 7.4) (~2 min)

1. Install **GitHub for Jira** from the Atlassian Marketplace (free):
   https://github.com/marketplace/jira-software-github
2. Connect the `mussadiqahmed/quickpos` repository.
3. Because commits/branches/PRs already contain keys like `QPOS-4`, Jira will show
   **Development** links (commits, branches, 6 PRs) on those issues — satisfying
   "at least one Jira issue displays linked development activity."

## 5. Evidence to capture

- Board + backlog, two detailed stories (QPOS-4, QPOS-5) showing AC + estimates,
  both sprint reports/burndowns, the QPOS-7 bug, and a QPOS issue showing GitHub
  development links.
