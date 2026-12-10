# It's an Art Party WordPress theme

A custom WordPress theme for It's an Art Party, a kids' paint party business. It's built on the Underscores (_s) starter theme with Tailwind CSS, and nearly every section on the site can be edited from wp-admin.

Demo: https://wordpress-961579-6230581.cloudwaysapps.com/

The theme lives in `wp-content/themes/art-party/`.

## What the theme includes

- **Page templates** for the home page, About, Kids Birthdays, Art Lessons, Contact, the blog, and single posts, built from section partials in `template-parts/sections/`.
- **Client-editable fields.** `inc/acf-fields.php` registers the field groups in code with Secure Custom Fields, so they are version controlled. They cover the hero, pricing, party options, testimonials, gallery, "as seen in" logos, the sale banner and the sections of each inner page.
- **A page builder.** A "Page Sections" field lets any page without its own template be assembled from 11 section blocks in `template-parts/blocks/`: rich text, text with image, feature cards, gallery, pricing, testimonials, team, FAQ, logo carousel, video embed and call-to-action banner.
- **A REST-powered contact form.** `inc/contact-form-handler.php` registers a `POST art-party/v1/inquiry` endpoint. It checks a nonce and a honeypot field, validates the input, saves each submission as an "Inquiry", a non-public post type listed in wp-admin (`inc/inquiry-post-type.php`), and emails the site admin. `js/contact-form.js` submits the form with `fetch`.
- **One-time admin tools.** `inc/scf-seeder.php` loads the theme's images into the Media Library and fills the front page fields. `inc/content-migration.php` maps the old site's field names to the new ones.
- **Styling.** Tailwind CSS 3 builds `assets/css/main.css` from `src/input.css`, and `theme.json` sets the block editor's colors, typography, spacing and layout.

## Local development

The project runs locally with [DDEV](https://ddev.com/) (nginx, PHP 8.3, MariaDB 10.11).

```sh
./setup.sh                # WordPress core, plugins, production database and images
./setup.sh --no-db        # fresh WordPress install instead of the production database
./setup.sh --no-img       # skip pulling images
```

The server address and SSH user are kept out of the repo. Copy `.deploy.env.example` to `.deploy.env` and fill them in; `setup.sh` needs them only to pull from production, and `deploy.sh` always needs them.

`setup.sh` starts DDEV, downloads WordPress, installs Secure Custom Fields, optionally pulls the production database and uploads, activates the theme and builds the CSS.

Inside the theme folder:

```sh
npm install
npm run dev       # Tailwind in watch mode
npm run build     # minified build
```

`composer.json` adds WordPress Coding Standards checks (`composer lint:wpcs`).

## Deploying

`deploy.sh` deploys to the Cloudways host. Flags pick what goes up:

- `--code` pushes to GitHub, which the server pulls from.
- `--db` exports the local database with WP-CLI, rewrites the URLs for production and imports it on the server.
- `--images` syncs `wp-content/uploads/` with rsync.

After any of these, it flushes the WordPress and Varnish caches.
