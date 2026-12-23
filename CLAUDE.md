# It's an Art Party WordPress

Use `README.md` for setup and deployment. The actual theme is `wp-content/themes/art-party/`. Keep WordPress core, plugins, uploads, database exports and local credentials out of Git.

## Development

- Start with a fresh DDEV environment for client work. Read `setup.sh` first. It can pull production data and images. Use `--no-db` and `--no-img` when those are unnecessary. Keep host settings in the ignored `.deploy.env`. Back up before database changes with `ddev wp db export backup.sql`.
- In the theme run `npm install`, `npm run dev` or `npm run build` for Tailwind. Edit `src/input.css` and rebuild `assets/css/main.css`. Use `composer lint:wpcs` and `composer lint:php`.
- Register Secure Custom Fields in `inc/acf-fields.php`. Keep client-editable fields, fallback values, section partials and page-builder blocks. Use native WordPress posts and template hierarchy for the blog. Review existing content and field mappings before any one-time seeding or migration.
- Keep the inquiry endpoint’s nonce, honeypot, validation, private storage and admin notification. Avoid live form submissions during tests.

## Cloudways

After launch, deploy code only with `./deploy.sh --code` and the Cloudways Git pull. Never run a bare deploy or push a database or uploads to a live client site. Production is authoritative for content. Database and image deployments are for initial launch only. Verify backups, target, URL replacement, `WP_HOME` and `WP_SITEURL` before migration.

Older starter examples are available via `git show 0ed4c2a:CLAUDE.md`. Use current paths, scripts and README for this site.
