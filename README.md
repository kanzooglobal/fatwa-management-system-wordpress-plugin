# Fatwa Management System

A WordPress plugin that turns a site into a complete Fatwa (Islamic legal ruling) Q&A platform — a public fatwa directory, a question-submission flow for visitors, and staff dashboards for muftis to answer, categorize, and publish rulings.

The entire front end is shortcode-based, so it drops into any theme without template work. Everything visible — colors, typography, layout, and copy — is configurable from a single admin Settings screen.

- **Version:** 7.9.14
- **Requires WordPress:** 6.2+
- **Requires PHP:** 8.0+
- **Author:** [Kanzoo Global](https://kanzooglobal.com)
- **License:** GPL v2 or later

---

## Features

### Public
- **Fatwa directory** with live AJAX search, category filtering, pagination, and a grid or list layout.
- **Ask a Question** form for logged-in users, with category suggestion.
- **Single fatwa pages** rendered from a bundled template, with question, answer, fatwa ID, category, answerer, and view count.
- **Self-contained accounts** — login, registration, and a three-step forgot-password flow, all on the front end. FMS users never see `wp-admin`; the admin bar is hidden and admin access redirects to their dashboard.
- **User dashboard** ("My Questions") tracking the status of each submitted question.

### Staff
- **Staff dashboard** listing pending and answered fatwas, with search, filters, and bulk-ish workflow actions.
- **Dedicated answer page** using the WordPress editor, with per-language typography (Arabic / Urdu / English) applied inside the editor iframe so what a mufti types is what readers see.
- **Add fatwa directly** — for rulings that did not come in through the public form.
- **Category moderation** — approve or reject the categories users suggest.
- **Staff analytics** — answer volume, response times, and per-staff breakdowns.

### Admin
- **Setup wizard** that creates all required pages with the right shortcodes in one click.
- **Settings screen** covering workflow, emails, SEO, view counts, per-page counts, date formats, the fatwa ID prefix, and a deep design system (colors, spacing, radii, button states, per-language fonts and line heights).
- **CSV import / export** with status and date-range filters.
- **Email notifications** to staff on new questions and to users when their question is answered.
- **Schema.org `QAPage` markup** on answered fatwas for rich results.
- **Clean uninstall** — deleting the plugin removes its roles, capabilities, options, posts, terms, and transients.

---

## Installation

1. Download or clone this repository into `wp-content/plugins/fatwa-management-system`.
2. Activate **Fatwa Management System** from **Plugins** in the WordPress admin.
3. Go to **FMS → Setup Wizard** and run it — this creates every front-end page with the correct shortcode.
4. Tune the look and behavior under **FMS → Settings**.

To build an installable zip from a checkout:

```bash
git archive --format=zip --prefix=fatwa-management-system/ -o fatwa-management-system.zip HEAD
```

`.gitattributes` marks repository-only files (`README.md`, `LICENSE`, `.gitignore`) as `export-ignore`, so the archive contains just the plugin.

---

## Shortcodes

| Shortcode | Renders |
| --- | --- |
| `[fms_fatwa_directory]` | Searchable, filterable directory of answered fatwas |
| `[fms_single_fatwa id="123"]` | A single fatwa (defaults to the current post) |
| `[fms_ask_question]` | Question submission form |
| `[fms_login_form]` | Front-end login |
| `[fms_register_form]` | Front-end registration |
| `[fms_forgot_password]` | Three-step password reset |
| `[fms_user_dashboard]` | "My Questions" for the logged-in user |
| `[fms_staff_dashboard]` | Staff queue, answer page, and add-fatwa page |
| `[fms_staff_analytics]` | Staff performance analytics |

---

## Roles and capabilities

Activation creates two roles and grants their capabilities to `administrator` (and `fms_ask_fatwa` to `subscriber`).

| Role | Capabilities |
| --- | --- |
| `fms_user` | `read`, `fms_ask_fatwa` |
| `fms_staff` | `fms_manage_fatwas`, `fms_answer_fatwas`, `fms_publish_fatwas`, plus post-editing caps |

Unanswered fatwas are held as drafts and are visible only to their author and to staff — the single-fatwa query filter returns a 404 for everyone else.

---

## Data model

- **Post type:** `fatwa` (public, no archive; the directory shortcode is the archive)
- **Taxonomy:** `fatwa_category` (hierarchical)
- **Post meta:** `fatwa_id`, `asked_date`, `answer_html`, `status_workflow`, `suggested_category_text`, `suggested_category_status`, `answered_by`, `answered_at`, `fms_view_count`, `fms_answered_by_name`, `fms_authorized_by_name`
- **Options:** `fms_settings`, `fms_design`, `fms_pages`, `fms_version`, `fms_wizard_completed`, plus one-time migration flags

Fatwa IDs are generated as `PREFIX-YYYY-POSTID` (e.g. `SB-2026-4171`); the prefix is configurable.

---

## Project layout

```
fatwa-management-system.php   Bootstrap: constants, autoloader, hooks, asset loading, migrations
uninstall.php                 Full data removal on delete
includes/
  class-admin.php             Admin menus, settings save handling, fatwa list-table customizations
  class-ajax.php              All AJAX endpoints (public + staff)
  class-email.php             HTML notification emails
  class-fms-defaults.php      Default settings/design, CSS variable + typography generation
  class-post-types.php        CPT, taxonomy, meta registration, fatwa ID generation
  class-roles.php             Role and capability management
  class-schema.php            Schema.org QAPage output
  class-shortcodes.php        Shortcode registration and view dispatch
admin/                        Admin CSS/JS and settings, wizard, shortcodes, import-export, support views
public/                       Front-end CSS/JS, bundled fonts, and shortcode views
templates/single-fatwa.php    Single fatwa theme template
```

---

## Bundled fonts

Answer typography ships with the plugin so Arabic and Urdu rulings render correctly regardless of theme:

- **Scheherazade New** (Regular + Bold) — Arabic. SIL Open Font License; the license text is bundled at `public/fonts/ScheherazadeNew-OFL.txt`.
- **Jameel Noori Nastaleeq** — Urdu. Licensed separately; confirm you hold the rights for your deployment.

Both load via `@font-face`, so a browser only downloads a face when text on the page actually uses it. The Arabic faces are preloaded on FMS pages; the much larger Urdu Nastaliq file is not, and is fetched only when Urdu text is present.

---

## License

GPL v2 or later. See [LICENSE](LICENSE).
