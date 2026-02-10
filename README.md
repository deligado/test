# Detera Deployment Notes (Shared Hosting / Subfolder)

This repository now contains implementation scaffolding for the Detera website/admin refresh, with migration SQL and front-end/admin assets designed for shared hosting environments.

## 1) Hostinger / phpMyAdmin migration steps

1. Create a backup/export of your current database.
2. Open **phpMyAdmin** > select your Detera database.
3. Open SQL tab and run:
   - `database/migrations/20260210_detera_core_upgrades.sql`
4. Confirm new tables exist:
   - `reference_translations`
   - `menu_item_translations`
   - `article_subcategories`
   - `dashboard_widget_preferences`
   - `visit_counters`
5. Confirm `settings` includes theme/smtp/footer keys.

## 2) Deployment under `/det/public/`

- Keep Apache/LiteSpeed document root pointing to `.../det/public`.
- Existing base-path logic should continue to derive from `SCRIPT_NAME`.
- Keep `/install` flow and `.env` + `install.lock` logic unchanged.

## 3) Included UI assets

- Public CSS: `public/assets/css/site.css`
  - Framed card layout, navbar/search growth, dark mode, references auto-scroll, back-to-top styles.
- Public JS: `public/assets/js/site.js`
  - Dark mode persistence, slider prev/next + swipe, carousel behavior hooks, back-to-top behavior.
- Admin CSS: `public/assets/css/admin.css`
  - Professional panel-like layout, collapsible sidebar behavior classes.
- Admin JS: `public/assets/admin.js`
  - Sidebar toggle and accordion group logic (default closed; single open group).

## 4) Admin scaffolding added

- `app/views/admin/layouts/main.php` grouped admin navigation structure.
- `app/controllers/Admin/SmtpSettingsController.php`
  - Prepared statements for SMTP settings.
  - Test email action with clear success/failure response.
- `app/models/DesignSettingsRepository.php`
  - Prepared statements to read/write theme settings.

## 5) Smoke test checklist (after integration in your full app)

- Open homepage and verify:
  - Search input expands on hover/focus.
  - Slider arrows switch slides.
  - Dark mode button toggles and persists after refresh.
  - Back-to-top appears near page bottom.
- Open admin and verify:
  - Sidebar groups are closed on load.
  - Click opens only one group at a time.
- Switch language route TR/EN and verify fallback behavior in your existing translation-aware controllers.

## 6) Notes

This repository snapshot did not include the original full PHP MVC application files. The changes here are production-oriented scaffolding and migration SQL ready to be integrated into the existing Detera codebase.
