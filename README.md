# QuickPOS — Landing Page

A responsive, PHP-powered marketing landing page for the fictional **QuickPOS**
point-of-sale product, built for **CS4002 Fundamentals of Software Project
Management**.

- **Project ID:** QPOS
- **Group roll numbers:** 21F-9295, 22F0500, 22F3058
- **Jira key:** `QPOS` (branches and commits reference issues such as `QPOS-4`)
- **Jira project:** https://mussadiqahmed90-1796916745009.atlassian.net/jira/software/c/projects/QPOS/boards/3
- **Repository:** https://github.com/mussadiqahmed/quickpos
- **Stack:** PHP 8.3+ (no framework, no database), HTML, CSS, a little vanilla JS
- **Live product:** a single landing page with six sections and a working PHP
  contact form with server-side validation.

### Contributors

| Member | GitHub | Role |
|--------|--------|------|
| Ahmed Mussadiq | [`mussadiqahmed`](https://github.com/mussadiqahmed) | Development, PR authoring |
| Muhammad Ahmed | [`working078`](https://github.com/working078) | Code review, QA |

> Project management evidence (backlog, sprints, traceability) is in
> [`docs/`](docs/): `jira-backlog.md` and `evidence-report.md`.

The deliverable is a landing page, not a full POS application.

## Sections

| # | Section | What it does |
|---|---------|--------------|
| 1 | Navigation & Header | Brand, Features/Pricing/Contact links, Sign-up CTA |
| 2 | Hero | Headline, sub-copy, Get-started CTA, live SVG checkout mockup |
| 3 | Features | Four POS feature cards (inventory, analytics, customers, integrations) |
| 4 | Pricing | Basic / Pro / Enterprise plans with a CTA (no payment processing) |
| 5 | Contact | Name/Email/Message form, server-side validation, thank-you page |
| 6 | Footer | Copyright, product/company links, social placeholders |

## Project structure

```
quickpos/
├── index.php              # Landing page + POST contact-form handler (PRG)
├── thankyou.php           # Success page shown after a valid submission
├── src/
│   ├── validate.php       # Pure validate_contact() — unit-tested, no HTTP needed
│   └── mockup.svg         # Inline hero checkout mockup (no external images)
├── assets/
│   ├── styles.css         # Design tokens + responsive layout
│   └── app.js             # Smooth-scroll + focus handling (progressive)
├── tests/
│   └── run.php            # Plain-PHP assertion tests for the validator
├── .github/workflows/
│   └── ci.yml             # GitHub Actions: php -l all files + run tests
└── README.md
```

## Run it locally

Requires PHP 8.1+ (built with 8.5, CI runs 8.3). No database, no Composer, no
email service.

```bash
# from the repository root
php -S localhost:8000
# then open http://localhost:8000 in a browser
```

Submit the contact form:

- Leave a field blank or enter a bad email → inline validation messages appear.
- Fill it in correctly → you are redirected to `thankyou.php`.

Nothing is emailed or stored; a valid submission is simulated.

## Run the tests

```bash
php tests/run.php
```

The script prints each case and exits non-zero if any assertion fails. It
covers (at minimum) the required cases: empty name, invalid email, empty
message, and valid input accepted — plus edge cases (missing keys,
whitespace-only input, too-short message, trimming).

## Continuous Integration

`.github/workflows/ci.yml` runs on pushes to `feature/**` and `bugfix/**`
branches and on pull requests targeting `main` (and on `main` itself):

1. **PHP syntax check** — `php -l` over *every* `.php` file (via `find`). Any
   syntax error fails the build.
2. **Automated tests** — `php tests/run.php`; a failed assertion fails the job.

See the repository **Actions** tab for run logs.

## Notes

- Student project for a software-project-management course; "QuickPOS" is
  fictional and no real product, payment or data collection is implied.
- No paid services, subscriptions or deployments are required.
