# Project Context — CMS 2.8 (Veridian Systems)

Authoritative, human-readable context for AI agents working on this codebase. Pair this with `context-map.json` (machine-readable).

> Update this file whenever architecture, modules, conventions, branding, or environment change.

---

## 1. Project Identity

| Item | Value |
|---|---|
| **Product** | CMS 2.8 (internal codename: `mxcms`) |
| **Client brand** | Veridian Systems (careers site + admin rebranded) |
| **Type** | Custom PHP CMS (no framework; bespoke MVC-ish layout) |
| **Version** | `VERSION = '2.8'` in `config.inc.php` |
| **Server** | PHP 7.4+, MySQL (MAMP), Apache 2.4 + `mod_rewrite` |
| **Client** | jQuery 3.3.1, CKEditor, vanilla JS on careers UI |

---

## 2. Local Environment

| Item | Value |
|---|---|
| Project root | `/Applications/MAMP/htdocs/cms2.8` |
| Public URL | `http://localhost:8888/cms2.8/` |
| Admin URL | `http://localhost:8888/cms2.8/xadmin/` |
| DB host | `localhost:8889` |
| DB name | `dev_cms_2_8` |
| DB user / pass | `root` / `root` |
| Table prefix | `mx_` |
| Env switch | `MXCON` in `config.inc.php` (`DEV` / `MX` / `LIVE`) |
| PHP (MAMP) | `/Applications/MAMP/bin/php/php/bin/php` or `php7.4.33` |
| Apache config | `/Applications/MAMP/conf/apache/httpd.conf` |

**Default admin login (local):** `xadmin` / `123456` (built-in super admin, MD5 in `settings.inc.php`).

**Settings branding (DB):** `PAGETITLE` = Veridian Systems; theme accent `COLORLIGHT` / `COLORMODERATE` / `COLORDARK` = `0d9488` (teal). Logos in `uploads/setting/` (`lightlogo.png`, `darklogo.png`, `moderatelogo.png`, `logo-m.png`).

---

## 3. Top-Level Layout

```
cms2.8/
├── .htaccess                 # Root rewrites → xsite/ (excludes xadmin, uploads, core, lib)
├── config.inc.php            # Env, DB, SITEURL, paths
├── core/                     # Shared engine (DB, forms, JWT, files, images)
├── lib/                      # Vendored JS/PHP (CKEditor, JWT, PHPMailer, jQuery, …)
├── xsite/                    # Public site
│   ├── index.php
│   ├── core-site/tpl.class.inc.php
│   └── mod/                  # home (careers), page, category, register, checkout
├── xadmin/                   # Admin portal
│   ├── index.php
│   ├── core-admin/           # Router, login, built-in modules
│   ├── mod/                  # Project modules (see §7)
│   ├── css/                  # style, theme, color.css.php, inside, device, login
│   └── inc/site.css          # Veridian glass theme overrides (loads last)
├── uploads/                  # Files + setting logos
├── test/
│   ├── dev_cms_2_8.sql       # Schema snapshot (do not edit casually)
│   └── migrations/           # Incremental SQL (careers, branding)
└── docs/ai/                  # This file + context-map.json
```

---

## 4. Request Routing

### Front-end (`xsite/`)

- Pretty URLs → `xsite/index.php` via root `.htaccess` + `xsite/.htaccess`.
- `manageTemplate` (`xsite/core-site/tpl.class.inc.php`) resolves `[lang?]/[modDir]/[seoUri]/[detail]`.
- Includes: module `x-*.inc.php` → theme `header.php` → `x-*.php` template → `footer.php`.
- Variant dirs: `mod/`, `mod-acc/`, `mod-ecom/` (selected by `$TPL->modDir`).

### Admin (`xadmin/`)

- Unmatched paths → `xadmin/index.php`; router in `xadmin/core-admin/tpl.class.inc.php`.
- Views: `x-<modName>-<pageType>.php` where `pageType` is `list`, `add`, `edit`, `view`, `trash`.
- Session auth: `$_SESSION["MX"]`; login `POST xadmin/core-admin/ajax.inc.php` + `xAction=xLogin`.
- Built-in super admin + DB users (`mx_x_admin_user` / `mx_x_admin_role`).

---

## 5. Core Subsystems (`core/`)

| File | Role |
|---|---|
| `core.inc.php` | Bootstrap: config → `mxDb` → formatting → common → file; `$MXSETTINGS` |
| `db.inc.php` | `mxDb` — prepared statements (`$DB->vals`, `$DB->types`, `$DB->sql`, `$DB->pre`) |
| `common.inc.php` | `mxCheckRequest`, logging, `getSetting`, AJAX guards |
| `jwt.inc.php` | JWT issue/validate; `mxGetAuthorizationHeader()` |
| `form.inc.php` / `validate.inc.php` | `mxForm`, `mxValidate` |
| `formating.inc.php` | `mxGetUrl`, SEO helpers |
| `file.inc.php` | Upload handling |
| `image.inc.php` | Image resize via `uploads/.htaccess` |
| `config.js.php` | JS globals (`SITEURL`, `ADMINURL`, …) |

---

## 6. Authentication & Tokens

- **Admin:** PHP session `$_SESSION["MX"]` after login.
- **JWT:** Optional Bearer on AJAX (`localStorage[SITEURL]`); settings `TOKENSECRET`, `TOKENAGE`, `TOKENID`.
- **Authorization header:** FastCGI may strip it — root + `xadmin/.htaccess` must re-inject via `SetEnvIf` + `RewriteRule [E=HTTP_AUTHORIZATION:%1]`.
- **Public careers form:** `mxCheckRequest(false, true)` in `x-home.inc.php` — no admin session/JWT required.

---

## 7. Admin Modules (`xadmin/mod/`)

Registered in **`mx_x_admin_menu`** (and access in `mx_x_admin_role_access`). Typical local menu:

| seoUri | Purpose |
|---|---|
| `dashboard` | HR/CMS overview (KPIs, pipeline, recent apps) — default landing |
| `category` | Categories |
| `page` | CMS pages |
| `demo` / `demo-ac` | Demo modules |
| `jobtype` | Job platforms / types (`mx_jobtype`) |
| `job-posting` | Job listings + detail sections (`mx_job_posting`, `mx_job_posting_detail`) |
| `job-application` | Applications + HR follow-up (`mx_job_application`, `mx_job_application_followup`) |

Built-in modules live under `xadmin/core-admin/mod/` (admin-user, setting, template, menu, language, …).

**Per-module files:**

- `x-<name>.inc.php` — bootstrap, `setModVars`, AJAX `switch (xAction)`.
- `x-<name>-list.php` / `x-<name>-add-edit.php` — list and form views.

---

## 8. Careers / Jobs Domain

### Public careers (`xsite/mod/home/`)

| File | Role |
|---|---|
| `x-home.inc.php` | Loads `$MXJOBS_GROUPS`; AJAX `APPLY_JOB`, `GET_CAPTCHA` |
| `x-home.php` | Veridian careers UI (`.veridian-jobs`), apply modal |
| `inc/home.css` | Careers styling (brand CSS variables) |
| `inc/js/x-home.inc.js` | Filters, apply modal, validation, CAPTCHA refresh |
| `inc/veridian-logo.png` | Header logo asset |

- Postings: active `mx_job_posting` joined to `mx_jobtype` (platform).
- Details: `mx_job_posting_detail` sections (`snapshot`, `skill`, `benefit`).
- Apply: inserts `mx_job_application` with `applicationStatus = pending`; resume in `uploads/job_application/`.
- CAPTCHA: math question in session (`$_SESSION["MX"]["jobAppCaptchas"]`).

### Admin job-application

| File | Role |
|---|---|
| `x-job-application.inc.php` | AJAX: `GET_DETAIL`, `GET_FOLLOWUP`, `SAVE_FOLLOWUP` |
| `job-application-followup.inc.php` | Statuses, follow-up types, `jaSaveFollowup()`, badges |
| `job-application-followup-panel.php` | Follow-up modal body (chips, notes, history) |
| `job-application-detail-body.php` | View detail HTML (`modal` / `page` context) |
| `job-application-brand-styles.php` | Shared modal shell (teal, `ja-ja-*` classes) |
| `job-application-*-styles.php` | Detail + follow-up content CSS |
| `inc/js/x-job-application-list.js` | View / Follow-up modals (portal to `body`, `.ja-is-open`) |

**HR `applicationStatus` values:** `pending`, `interview scheduled`, `shortlisted`, `selected`, `rejected`, `on_hold`.

**Note:** `mx_job_application.status` is CMS trash flag (1 = active); do not confuse with HR status.

### Admin dashboard (`xadmin/mod/dashboard/`)

- `x-dashboard.inc.php` — stats queries.
- `x-dashboard-list.php` + `dashboard-styles.php` — Veridian KPI UI (uses portal glass from `site.css`).

---

## 9. Veridian Admin UI (Glass Theme)

| Asset | Location |
|---|---|
| Theme overrides | `xadmin/inc/site.css` (loaded after `theme.css` + `color.css.php`) |
| Accent color | `xadmin/css/color.css.php` (default `#0d9488`; DB-driven via settings) |
| Font | Inter + Roboto in `header.php` / login |
| Logos | `uploads/setting/*.png` (also seeded from `xadmin/images/`) |

**Brand palette:** teal `#0d9488`, dark teal `#0f766e`, mint `#2dd4bf`, blue `#2563eb`, text `#333c4e`.

**Glass:** `backdrop-filter` on header, sidebar, `wrap-data`, dialogs; mesh gradient page background.

**Z-index:** Header `z-index: 500`; `div.core-nav` menu `10050` (must sit above `.wrapper` content).

---

## 10. Data Layer Conventions

- Always use `$DB` (`mxDb`); prefix tables with `$DB->pre` → `mx_`.
- Pattern: `$DB->vals`, `$DB->types`, `$DB->sql` → `dbRow()` / `dbRows()` / `dbQuery()` / `dbInsert()`.
- Trash pattern: `status=1` active, trash module uses `status=0` (or inverse per list — follow existing module queries).

### Key careers tables

| Table | PK | Notes |
|---|---|---|
| `mx_jobtype` | `jobtypeID` | Platform / team |
| `mx_job_posting` | `jobPostingID` | Listing; `jobTypeID`, openings, SEO |
| `mx_job_posting_detail` | `jobPostingDetailID` | Child rows by `sectionType` |
| `mx_job_application` | `applicationID` | Applicant + `applicationStatus` |
| `mx_job_application_followup` | `followupID` | HR call log |

### Migrations (`test/migrations/`)

- `job_application_followup.sql` — `applicationStatus` column + follow-up table.
- `veridian_branding.sql` — `PAGETITLE`, theme colors.

Apply on other envs with MAMP PHP + mysqli; do not rely on editing `dev_cms_2_8.sql` for routine changes.

---

## 11. AJAX Conventions

- POST with `xAction=<name>`; module inc files often handle their own AJAX before page render.
- Admin module AJAX: `$.mxajax` to `MODINCURL` or `x-<mod>.inc.php` with `modName`, `pageType`.
- Response shape: `{ err, msg, data?, html?, … }` — `err === 0` success.
- Job-application extras: `html`, `statusBadge`, `applicationStatus` on save follow-up.

---

## 12. Settings (`mx_x_setting` → `$MXSETTINGS`)

Common keys: `PAGETITLE`, `DEFAULTPAGE` (often `dashboard`), `THEME` (`light`|`moderate`|`dark`), `FONT`, `COLORLIGHT`, `COLORMODERATE`, `COLORDARK`, `FAVICON`, `MULTILINGUAL`, `TOKENSECRET`, `TOKENAGE`, `TIMEZONE`, `DATEFORMAT`.

---

## 13. Known Gotchas

1. **MAMP `mod_rewrite`** — must be enabled in `httpd.conf`.
2. **`RewriteBase /cms2.8/`** — required in root `.htaccess` for subdirectory install.
3. **`Authorization` header** — FastCGI stripping; keep htaccess passthrough rules.
4. **Super-admin password** — hard-coded `123456` in `settings.inc.php` for local dev only.
5. **`applicationStatus` vs `status`** on job applications — different semantics.
6. **Modal stacking** — job modals use `ja-ja-modal` + portal to `document.body`; admin `core-nav` needs high z-index (see `site.css`).
7. **Module variants** — same logical module may exist under `mod/`, `mod-acc/`, `mod-ecom/`.

---

## 14. Agent Recipes

| Task | Steps |
|---|---|
| **Add admin module** | `xadmin/mod/<n>/` inc + list + add-edit; menu row in `mx_x_admin_menu`; template row; table + migration SQL. |
| **Add careers field** | Update apply form in `x-home.php` / `applyJob()` in `x-home.inc.php`; list column in admin; optional DB migration. |
| **HR follow-up change** | Edit `job-application-followup.inc.php` + panel; ensure status keys match DB values. |
| **Branding tweak** | `site.css`, `color.css.php`, logos in `uploads/setting/`, careers `home.css`. |
| **SQL change** | Add `test/migrations/<name>.sql`; run against `dev_cms_2_8`; avoid editing snapshot unless releasing. |

---

## 15. Out of Scope (unless explicitly requested)

- `lib/js/ckeditor/**`, `lib/jwt/vendor/**`, `lib/phpmailer/**`
- `test/dev_cms_2_8.sql` — snapshot only
- Unrelated refactors in demo modules
