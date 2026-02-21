# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WordPress starter theme template combining Underscores (_s) with Tailwind CSS 3.4 and DDEV for local development. Used to bootstrap new client websites.

## Repo Structure

Each client repo tracks the **full project root** (not just the theme). WordPress core, plugins, and uploads are gitignored — `setup.sh` rebuilds them from scratch.

```
client-name/
├── .ddev/                          ← DDEV config (tracked)
├── .gitignore                      ← Ignores WP core, uploads, plugins
├── CLAUDE.md
├── deploy.sh                       ← Deploy to Cloudways
├── setup.sh                        ← Bootstraps local env from scratch
├── wp-content/
│   └── themes/client-name/         ← The theme (tracked)
└── [wp-admin/, wp-includes/, ...]  ← WordPress core (gitignored)
```

**Tracked in git:** `.ddev/`, `deploy.sh`, `setup.sh`, `wp-content/themes/client-name/`, `.gitignore`, `CLAUDE.md`

**Gitignored (rebuilt by setup.sh):** WordPress core files (`wp-admin/`, `wp-includes/`, `wp-*.php`), `wp-config.php`, `wp-content/plugins/`, `wp-content/uploads/`, `node_modules/`, `*.sql`, `.mcp.json`

## Dev Workflow

Clone fresh each time you need to make changes. Don't keep project files on your machine between sessions.

```bash
# Start working
git clone <repo> && cd client-name && ./setup.sh

# Make changes, commit, deploy
./deploy.sh --code

# Done — delete the folder
```

`setup.sh` pulls the latest production database and images, so you always start with current content. No stale local state.

### Before vs After Launch

**Before launch** — local is the source of truth for everything. Deploy freely:
```bash
./deploy.sh              # Code + database + images
```

**After launch** — content flows one direction only:
```
Code:    local → production   (deploy.sh --code)
Content: production → local   (setup.sh pulls DB + images down)
```

After the site is live, the only deploy command is `deploy.sh --code`. Never use `--db` or `--images` — that would overwrite the client's content.

## Local Setup

One command gets a fully working local environment:

```bash
git clone <repo> && cd client-name && ./setup.sh
```

### What `setup.sh` Does

1. Starts DDEV (PHP 8.3, MariaDB, nginx)
2. Downloads WordPress core (`ddev wp core download`)
3. Installs Secure Custom Fields plugin
4. Pulls the production database from Cloudways via SSH
5. Runs `search-replace` to swap production URLs for local
6. Pulls production images (`rsync` the uploads folder)
7. Installs npm packages and builds Tailwind CSS
8. Flushes rewrite rules

### Flags

```bash
./setup.sh           # Full setup (WP core + plugins + database + images)
./setup.sh --no-db   # Skip database pull (fresh WP install, admin/admin)
./setup.sh --no-img  # Skip image pull (saves time if you just need code)
```

### Prerequisites

- [DDEV](https://ddev.readthedocs.io/en/stable/users/install/) installed
- SSH access to Cloudways (key-based or password via `sshpass`)

## Development Commands

### Theme Directory Commands
Run from `/wp-content/themes/wp-starter/`:

```bash
npm run dev       # Watch Tailwind CSS for development
npm run build     # Build minified Tailwind CSS for production
npm run build:rtl # Generate RTL stylesheet
```

### DDEV Commands
```bash
ddev start                    # Start local environment
ddev stop                     # Stop environment
ddev wp <command>             # Run WP-CLI commands
ddev wp db export backup.sql  # Export database
ddev wp db import backup.sql  # Import database
ddev ssh                      # SSH into container
```

### PHP Linting
From theme directory:
```bash
composer lint:wpcs  # WordPress coding standards
composer lint:php   # PHP syntax check
```

## Architecture

### Theme Structure (`wp-content/themes/wp-starter/`)
- `src/input.css` - Tailwind source CSS
- `assets/css/main.css` - Compiled Tailwind output
- `inc/` - PHP includes (nav walker, template functions, customizer)
- `template-parts/` - Organized by `blocks/`, `components/`, `sections/`
- `js/navigation.js` - Frontend JavaScript

### Design System Configuration
- `tailwind.config.js` - Design tokens (colors, typography, spacing)
- `theme.json` - Block editor settings (must stay synced with Tailwind config)

### CSS Architecture
- `style.css` - Contains only the required WordPress theme header (no styles)
- `src/input.css` - Tailwind source with base resets, components, and utilities
- `assets/css/main.css` - Compiled Tailwind output

**Note:** The original Underscores CSS (normalize, typography, forms, buttons, links, lists) has been removed from `style.css` to prevent conflicts with Tailwind utility classes. Default browser styles for links, lists, and buttons would override Tailwind classes due to CSS specificity. Base resets are now defined in `src/input.css` using Tailwind's `@layer base` directive.

### Key Files
- `functions.php` - Theme setup, hooks, script enqueueing
- `inc/class-tailwind-nav-walker.php` - Custom nav menu walker for Tailwind styling

## SCF Field Groups (Content Management)

Use SCF (Secure Custom Fields) field groups attached to pages for client-editable content. Gutenberg is disabled for the front page - clients see clean form fields instead of the block editor.

### Why SCF Field Groups (not Gutenberg Blocks)?
- **Cleaner client UX**: Form fields are simpler than Gutenberg's block interface
- **Version control**: Field groups registered in PHP (`inc/acf-fields.php`)
- **Fallback defaults**: Templates work even with empty fields
- **Free**: SCF includes all ACF Pro features (repeaters, flexible content, etc.)

### How It Works
1. Field groups attach to front page via `'page_type' => 'front_page'` location rule
2. Gutenberg is disabled for front page (filter in `functions.php`)
3. Classic editor is hidden via CSS - clients only see SCF fields
4. Templates read fields with `get_field()` and provide fallback defaults

### Plugin: Secure Custom Fields (SCF)
- Free ACF fork with all Pro features (repeaters, flexible content, gallery, options pages)
- 100% API compatible - all ACF documentation and tutorials work
- Install from WordPress.org: Plugins → Add New → search "Secure Custom Fields"
- No license transfer or renewal conversations with clients

### Key Files
- `inc/acf-fields.php` - Field group definitions (version controlled)
- `template-parts/sections/` - Section templates that read from SCF fields
- `front-page.php` - Loads section templates (if you create it)

### Creating Field Groups
1. Edit `inc/acf-fields.php`
2. Uncomment example field groups or add your own
3. Use `acf_add_local_field_group()` with location rule for front page
4. Create matching template in `template-parts/sections/`

### Template Pattern
```php
// Get SCF field with fallback default
$heading = get_field( 'hero_heading' ) ?: __( 'Default Heading', 'wp-starter' );
```

## Blog / Posts Pages (Native WordPress)

Blog pages use **native WordPress posts, categories, and featured images** — no SCF fields or seeders needed.

### Template Hierarchy for Blog

| File | Purpose |
|------|---------|
| `home.php` | Blog listing page (WordPress "Posts page" set in Settings > Reading) |
| `archive.php` | Category/tag/date archive pages |
| `search.php` | Search results page |
| `single.php` | Single post view |
| `template-parts/content-blog.php` | Reusable article card for listing pages |
| `template-parts/content.php` | Post content with prose styling (single view) |
| `template-parts/sections/blog/hero.php` | Shared hero section (accepts `$args['title']`) |
| `template-parts/sections/blog/filters.php` | Search form + category filter pill buttons |

### WordPress Reading Settings

For a blog at `/blog/` with a static home page:
1. Create a Page with slug `blog` (title doesn't matter, content is ignored)
2. **Settings > Reading > Your homepage displays:** A static page
3. **Homepage:** your front page
4. **Posts page:** the blog page

WordPress will then use `home.php` for the posts page and `front-page.php` for the home page.

### Key Patterns

**Archive title prefix removal** — WordPress wraps archive titles in `<span>` tags and adds "Category:", "Tag:", etc. Strip it:
```php
// In functions.php
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
```

**Category filter pills** — Hardcode expected category slugs in `filters.php`, highlight the active one with `is_category()`, and skip any that don't exist in the database:
```php
$cat = get_category_by_slug( $slug );
if ( ! $cat ) { continue; }
$is_active = is_category( $slug );
```

**Featured image fallback** — For posts without thumbnails (e.g., podcast episodes), show a branded placeholder instead of a broken layout:
```php
<?php if ( has_post_thumbnail() ) : ?>
    <?php the_post_thumbnail( 'medium_large', array( 'class' => '...' ) ); ?>
<?php else : ?>
    <div class="bg-navy ..."><!-- placeholder --></div>
<?php endif; ?>
```

**Related articles on single posts** — Query same-category posts, exclude current post:
```php
$related = new WP_Query( array(
    'category__in'   => array( $primary_cat->term_id ),
    'post__not_in'   => array( get_the_ID() ),
    'posts_per_page' => 3,
) );
// Don't forget wp_reset_postdata() after the loop
```

**Pagination styling** — `the_posts_pagination()` generates `.navigation.pagination` markup. Style it in `input.css`:
```css
@layer components {
    .navigation.pagination .nav-links { /* flex gap-2 */ }
    .navigation.pagination .page-numbers { /* individual page buttons */ }
    .navigation.pagination .page-numbers.current { /* active page */ }
}
```

### Blog Content Sources

| Scenario | Content Source |
|----------|---------------|
| New site | Create sample posts manually or via WP-CLI for dev |
| Redesign | Import client's database (`ddev wp db import`) — posts flow through templates automatically |

### Creating Categories via WP-CLI

```bash
ddev wp term create category "Blog Posts" --slug=blog-posts
ddev wp term create category "Newsletters" --slug=newsletters
```

## Design Workflow

For each client project, maintain two folders:
- `client-name/` - WordPress theme (production)
- `client-name-concept/` - Static HTML prototype (design iteration)

### Work in Concept Folder When:
- Designing new page layouts or sections
- Iterating on visual design (faster without WordPress overhead)
- Prototyping animations or interactions
- Getting client approval on design before building

### Work in WordPress Folder When:
- Building production pages
- Adding/modifying SCF fields
- Content changes
- Anything that needs to go live

### Typical Flow for a New Page:
1. Design in `client-concept/` (HTML/CSS/JS)
2. Once approved, create section template in `client/template-parts/sections/`
3. Add SCF field groups in `inc/acf-fields.php`
4. Include template in page template (e.g., `front-page.php`)

For minor tweaks to existing pages, skip the concept phase and work directly in WordPress.

### Concept Pages to Design

For most small business sites, design **3-4 pages** in the concept folder. The goal is to establish the design system, not to build every page.

**Always design:**
1. **Home page** — sets the visual direction
2. **One interior page** (about, services, etc.) — establishes inner page layout
3. **Blog listing** (if they have posts) — card grid, filters, pagination
4. **Single post** (if they have posts) — prose typography, related articles

These 3-4 pages cover ~90% of the visual system: typography, colors, spacing, cards, hero patterns, navigation, and footer. Every other page is a variation.

**Skip in concept (build directly in WordPress):**
- Contact page (just a form)
- Archive/category pages (reuse blog listing layout)
- 404 page
- Legal pages (just prose text)

**For larger sites**, add one more page only if it introduces patterns not covered above (portfolio grid, pricing page, team page, etc.).

### When to Import the Client Database (Redesigns)

For redesigns, import the client's database **before** designing any pages — including the home page. Their real content (post counts, page structure, media quality, nav menus) should inform the design. Browse the existing site locally for 15 minutes before opening the concept folder.

## Two Project Scenarios

### Scenario 1: Brand New Site (No Existing Content)

Use this workflow when building a site from scratch with no existing WordPress content.

**Steps:**
1. Run `./new-client.sh client-name` from wp-starter
2. Design pages in concept folder (HTML/Tailwind/JS)
3. Build WordPress templates from concept designs
4. Create SCF field groups in `inc/acf-fields.php`
5. Create section templates in `template-parts/sections/`
6. **Create seeders** in `inc/scf-seeder.php` to populate default content
7. Run seeders via `/wp-admin/?seed_scf_fields=1` (or similar)
8. Client edits seeded content via SCF fields in wp-admin

**Seeders are ideal here** because:
- No existing content to preserve
- Gives you something to see while building templates
- Client gets pre-filled fields as starting point

### Scenario 2: Redesigning Existing Site (Has Content)

Use this workflow when the client already has a WordPress site with pages, posts, and media.

**Steps:**
1. Run `./new-client.sh client-name` to create project structure
2. **Export client's database** from their current site (via phpMyAdmin, Adminer, or WP-CLI)
3. **Import into local dev**: `ddev wp db import client-backup.sql`
4. **Copy their uploads** folder if you want their media locally
5. **Examine old meta keys BEFORE defining any ACF fields** (see below)
6. Design new pages in concept folder (HTML/Tailwind/JS)
7. Build WordPress templates from concept designs
8. Create SCF field groups — **reuse old field names** so data maps automatically
9. Create section templates with **fallback defaults** (for dev visibility)
10. If field names must change, write a one-time migration script

**CRITICAL — Examine old field names first:**

After importing the database, dump the existing meta keys for each page before defining ACF field groups. This avoids field name mismatches where the data exists in the DB but templates can't find it.

```bash
# Dump all meta keys for a page (replace PAGE_ID)
ddev wp eval "global \$wpdb; \$meta = \$wpdb->get_results(\$wpdb->prepare(\"SELECT meta_key, LEFT(meta_value, 100) as val FROM \$wpdb->postmeta WHERE post_id = %d AND meta_key NOT LIKE '\\\\_%' AND meta_value != '' ORDER BY meta_key\", PAGE_ID)); foreach(\$meta as \$m) echo \$m->meta_key . ' => ' . \$m->val . PHP_EOL;"
```

Then define your ACF fields in `inc/acf-fields.php` using the **same `name` values** as the old meta keys. The data will map automatically with zero migration.

**Do NOT use seeders** because:
- Seeded content would be thrown away
- Client's real content determines field structure
- Their Media Library already has images

**Template Pattern with Fallbacks:**
```php
// Fallback shows during dev before client fills fields
$heading = get_field('hero_heading') ?: 'Your Heading Here';
$description = get_field('hero_description') ?: 'Add your description in the admin.';
```

### Choosing Your Scenario

| Question | New Site | Redesign |
|----------|----------|----------|
| Client has existing WordPress? | No | Yes |
| Import database first? | No | Yes |
| Use seeders? | Yes | No |
| Who populates SCF fields? | Seeder/Dev | Client |
| Fallbacks purpose | Default content | Dev placeholder |

### Importing Client Database

```bash
# Get database export from client (SQL file)

# Import into local DDEV environment
ddev wp db import client-backup.sql

# Fix URLs if needed
ddev wp search-replace 'https://old-client-site.com' 'https://client-name.ddev.site'

# Copy uploads folder if you have it
# rsync -av client-uploads/ wp-content/uploads/
```

### Migration Script Example (Large Sites)

For clients with lots of content, create a one-time migration script:

```php
// inc/content-migration.php
// Run via: /wp-admin/?migrate_content=1

function migrate_old_content_to_scf() {
    $pages = get_posts(['post_type' => 'page', 'numberposts' => -1]);

    foreach ($pages as $page) {
        // Extract content from old page
        $old_content = $page->post_content;

        // Parse and map to SCF fields
        // update_field('field_name', $value, $page->ID);
    }
}
```

## New Client Setup

Run from project root:
```bash
./new-client.sh client-name
```

This script copies the starter, renames the theme, updates text domains, and configures DDEV for a new project.

## MCP Integration

Figma MCP server is configured in `.mcp.json` for extracting design tokens directly from Figma files.

## Git & Deployment

Git-based deployment to Cloudways.

**Important:** Do NOT include `Co-Authored-By: Claude` in commit messages.

### Deploy Script (`deploy.sh`)

Automates the full deployment to Cloudways via SSH. Handles code, database, and image deployment.

**Setup:** After creating a new client project, open `deploy.sh` and update the configuration variables at the top (server IP, SSH user, app path, URLs). Find these in Cloudways → Access Details.

```bash
./deploy.sh              # Deploy everything (code + database + images)
./deploy.sh --code       # Code only (git push, then pull from Cloudways dashboard)
./deploy.sh --db         # Database only (export + upload + import)
./deploy.sh --images     # Images only (rsync uploads/)
./deploy.sh --code --db  # Code + database (skip images)
```

**What each flag does:**
- `--code` — Pushes to GitHub; then click **Pull** in Cloudways dashboard (Deployment via GIT)
- `--db` — Backs up local DB, exports with URL replacement, SCPs to server, imports via WP-CLI
- `--images` — Rsyncs `wp-content/uploads/` to Cloudways

**SSH auth:** Uses key-based auth with `~/.ssh/id_rsa_cloudways` (RSA 4096-bit). Key must be added at both server level and application level in Cloudways dashboard. Shell access must be enabled at the application level. The `APP_PATH` should be `public_html` (relative to the admin user's home directory).

**When do you need each flag?**

| Change Type | Command |
|-------------|---------|
| Code only (PHP, CSS, JS) | `./deploy.sh --code` |
| Database only (pages, menus, settings, seeders) | `./deploy.sh --db` |
| Images only (new media uploads) | `./deploy.sh --images` |
| Both code and database | `./deploy.sh --code --db` |
| Everything | `./deploy.sh` |

**Important:** The `wp-config.php` on Cloudways must have URL constants set (see "Automate URL Handling" below), otherwise the database import will cause redirect loops.

### Deploy Code Changes

1. Make changes locally
2. Commit and push (CSS rebuilds automatically via pre-commit hook):
   ```bash
   git add .
   git commit -m "Your message"
   git push
   ```
3. Click **Pull** in Cloudways dashboard (Application → Deployment via GIT)

### Deploy Database & Images (Pre-Launch Only)

`--db` and `--images` are for **initial launch only** — pushing local content to a fresh production site. After the site is live, the client manages content in wp-admin on production. Never overwrite it.

Images in the theme folder (`assets/images/`) ARE deployed via git (`--code`).

### Automate URL Handling (Required)

Without these constants, importing `production.sql` will cause redirect loops (local URLs override the Cloudways URL).

Add to `wp-config.php` on Cloudways (above "That's all, stop editing!"):

```php
define('WP_HOME', 'https://PRODUCTION-URL');
define('WP_SITEURL', 'https://PRODUCTION-URL');
```

These override the database values, so imported local URLs won't cause redirects.

### Backup

Export database before major changes:
```bash
ddev wp db export backup.sql
```

## Local Environment

- Site: https://wp-starter.ddev.site
- PHP 8.3, MariaDB 10.11, nginx-fpm
