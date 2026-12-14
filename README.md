# Dynamic Portfolio Website (PHP + Supabase PostgreSQL)

A public portfolio page (`index.php`) and a secure admin dashboard (`admin/`) for managing
Personal Info, Skills, Experience and Projects. Changes made in the dashboard show up on the portfolio right away.

## Setup
See **START-HERE.txt** for step-by-step instructions. In short:

- **Database:** Supabase (PostgreSQL). On the first run the site creates the `portfolio_db` schema, all tables and sample data
  automatically from `database.sql`. You can also run `database.sql` yourself in Supabase's SQL Editor.
- **Local:** put your Supabase Session-pooler details in `includes/config.php`, then run `php -S localhost:8000`
  with a PHP that has `pdo_pgsql` (Homebrew PHP on Mac).
- **Online:** push to GitHub and deploy on Render as a free Docker web service (`Dockerfile` and `render.yaml` included).
  Set `DB_HOST`, `DB_USER` and `DB_PASS` as environment variables.

## Folder structure
```
portfolio/
├── index.php                  Public portfolio (reads live from the DB)
├── database.sql               PostgreSQL schema + sample data (run in Supabase SQL Editor)
├── assets/style.css           Public site styles
├── includes/db.php            PDO connection to Supabase + e() output escaping
├── includes/config.example.php  Template for your Supabase credentials (local use)
├── Dockerfile / render.yaml   Online deployment on Render (PHP 8.3 + Apache + pdo_pgsql)
├── START-HERE.txt             How to run it
└── admin/
    ├── login.php              Login form, password_verify(), starts session
    ├── register.php           Create admin, password_hash()
    ├── logout.php             Destroys session -> login.php
    ├── dashboard.php          Main hub (session check first)
    ├── manage_personal_info.php + process_personal_info.php   (Edit only)
    ├── manage_skills.php      + skill_form.php      + process_skill.php
    ├── manage_experience.php  + experience_form.php + process_experience.php
    ├── manage_projects.php    + project_form.php    + process_project.php
    ├── admin_style.css        Dashboard styles (responsive, adaptive tables)
    └── includes/
        ├── auth.php           Session, require_login(), flash messages, CSRF
        ├── header.php         Sidebar nav + top bar
        └── footer.php
```

## How it meets the requirements
| Requirement | Where |
|---|---|
| `users` table with unique username and hashed password | `database.sql`, `register.php` (`password_hash`) |
| Login with `password_verify()` and a session | `login.php` (also calls `session_regenerate_id`) |
| Access control on every admin page | `require_login()` at the top of each page and script |
| Logout destroys the session | `logout.php` |
| Prepared statements for every INSERT/UPDATE/DELETE | all `process_*.php` files (PDO, real server-side prepares) |
| Each process script runs: session check, validation, prepared statement, redirect with a flash message | `process_*.php` (for example, proficiency must be 1–100) |
| Personal Info (Edit), Skills/Experience/Projects (View/Add/Edit/Delete) | `manage_*.php`, `*_form.php` |
| Separate admin CSS, mobile-responsive, adaptive tables | `admin/admin_style.css` (on phones, table rows become cards) |
| Clear success/error indicators | Green and red flash alerts |
| Changes reflected on `index.php` | `index.php` queries the DB on every load |

**Extra security:** Row Level Security is on for every table and the public API roles are revoked, so Supabase's auto-generated API can't read your data (the PHP site connects as the owner and is unaffected). Also: CSRF tokens on every form, deletes only through POST with a confirmation prompt,
`htmlspecialchars` on all output to prevent XSS, and an HttpOnly session cookie.

## Images
Put image files in `assets/images/` and enter a path like `assets/images/me.jpg` in the dashboard
(Personal Info → Profile Image, or the Image field on a project). A full https:// URL also works.
# belgica-portfolio
