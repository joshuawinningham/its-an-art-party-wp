#!/bin/bash
#
# Setup local development environment
# Usage:
#   ./setup.sh              # Full setup (WP core + plugins + database + images)
#   ./setup.sh --no-db      # Skip database pull (fresh WP install, admin/admin)
#   ./setup.sh --no-img     # Skip image pull (saves time if you just need code)
#   ./setup.sh --no-db --no-img  # Code only (fastest)
#
# SETUP: Put the server details in .deploy.env (see .deploy.env.example).

set -euo pipefail

# ── Configuration ──────────────────────────────────────────────
# The server address and SSH user are kept out of git. Copy
# .deploy.env.example to .deploy.env and fill them in (Cloudways →
# Access Details), or export REMOTE_HOST and REMOTE_USER.
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
if [[ -f "$SCRIPT_DIR/.deploy.env" ]]; then
    # shellcheck disable=SC1091
    source "$SCRIPT_DIR/.deploy.env"
fi
REMOTE_HOST="${REMOTE_HOST:-}"
REMOTE_USER="${REMOTE_USER:-}"
SSH_KEY="${SSH_KEY:-$HOME/.ssh/id_rsa_cloudways}"
APP_PATH="public_html"
LOCAL_URL="https://its-an-art-party.ddev.site"
PROD_URL="https://wordpress-961579-6230581.cloudwaysapps.com"
THEME_DIR="wp-content/themes/art-party"

# ── Colors ─────────────────────────────────────────────────────
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
BOLD='\033[1m'
NC='\033[0m'

# ── Helpers ────────────────────────────────────────────────────
info()    { echo -e "${BLUE}▸${NC} $1"; }
success() { echo -e "${GREEN}✓${NC} $1"; }
warn()    { echo -e "${YELLOW}⚠${NC} $1"; }
error()   { echo -e "${RED}✗${NC} $1"; exit 1; }
header()  { echo -e "\n${BOLD}── $1 ──${NC}"; }

ssh_cmd() {
    ssh -i "$SSH_KEY" -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "$1"
}

rsync_down() {
    rsync -avz --progress -e "ssh -i $SSH_KEY -o StrictHostKeyChecking=accept-new" "${REMOTE_USER}@${REMOTE_HOST}:$1" "$2"
}

# ── Parse flags ────────────────────────────────────────────────
PULL_DB=true
PULL_IMAGES=true

while [[ $# -gt 0 ]]; do
    case $1 in
        --no-db)  PULL_DB=false; shift ;;
        --no-img) PULL_IMAGES=false; shift ;;
        -h|--help)
            echo "Usage: ./setup.sh [--no-db] [--no-img]"
            echo ""
            echo "  No flags      Full setup (WP core + plugins + database + images)"
            echo "  --no-db       Skip database pull (fresh WP install, admin/admin)"
            echo "  --no-img      Skip image pull (saves time if you just need code)"
            echo ""
            echo "Flags can be combined: ./setup.sh --no-db --no-img"
            exit 0
            ;;
        *) error "Unknown flag: $1. Use --help for usage." ;;
    esac
done

# ── Check server details (needed only to pull from production) ──
if { $PULL_DB || $PULL_IMAGES; } && [[ -z "$REMOTE_HOST" || -z "$REMOTE_USER" ]]; then
    error "Server details are not set. Copy .deploy.env.example to .deploy.env and fill it in, or run with --no-db --no-img."
fi

# ── Show plan ──────────────────────────────────────────────────
echo -e "${BOLD}Local Development Setup${NC}"
echo ""
echo "What will happen:"
echo -e "  ${GREEN}✓${NC} Start DDEV"
echo -e "  ${GREEN}✓${NC} Download WordPress core"
echo -e "  ${GREEN}✓${NC} Install plugins (SCF)"
$PULL_DB     && echo -e "  ${GREEN}✓${NC} Pull production database"
$PULL_DB     || echo -e "  ${YELLOW}–${NC} Skip database (fresh install)"
$PULL_IMAGES && echo -e "  ${GREEN}✓${NC} Pull production images"
$PULL_IMAGES || echo -e "  ${YELLOW}–${NC} Skip images"
echo -e "  ${GREEN}✓${NC} Build Tailwind CSS"
echo ""

read -rp "Continue? [y/N] " confirm
[[ "$confirm" =~ ^[Yy]$ ]] || { echo "Aborted."; exit 0; }

# ── Start DDEV ────────────────────────────────────────────────
header "Starting DDEV"
ddev start
success "DDEV started"

# ── Download WordPress core ──────────────────────────────────
header "WordPress Core"
if [ -f "wp-load.php" ]; then
    info "WordPress core already exists, skipping download"
else
    info "Downloading WordPress core..."
    ddev wp core download
    success "WordPress core downloaded"
fi

# ── Install WordPress (if fresh) ─────────────────────────────
if ! ddev wp core is-installed 2>/dev/null; then
    if $PULL_DB; then
        info "WordPress not installed yet — database pull will handle this"
    else
        header "Installing WordPress (Fresh)"
        ddev wp core install \
            --url="$LOCAL_URL" \
            --title="It's an Art Party" \
            --admin_user=admin \
            --admin_password=admin \
            --admin_email="admin@example.com" \
            --skip-email
        success "WordPress installed (admin/admin)"
    fi
fi

# ── Install plugins ──────────────────────────────────────────
header "Installing Plugins"

# SCF (Secure Custom Fields)
if ddev wp plugin is-installed secure-custom-fields 2>/dev/null; then
    info "SCF already installed"
    ddev wp plugin activate secure-custom-fields --quiet 2>/dev/null || true
else
    info "Installing Secure Custom Fields..."
    ddev wp plugin install secure-custom-fields --activate
fi
success "Plugins ready"

# ── Pull production database ─────────────────────────────────
if $PULL_DB; then
    header "Pulling Production Database"

    info "Testing SSH connection..."
    if ssh -i "$SSH_KEY" -o BatchMode=yes -o ConnectTimeout=5 -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "echo ok" &>/dev/null; then
        success "SSH connection working"
    else
        error "SSH connection failed. Check your SSH key: ${SSH_KEY}"
    fi

    info "Exporting production database..."
    ssh_cmd "cd ${APP_PATH} && wp db export production-pull.sql --quiet"
    success "Production database exported"

    info "Downloading database..."
    rsync_down "${APP_PATH}/production-pull.sql" "production-pull.sql"
    success "Database downloaded"

    info "Cleaning up remote export..."
    ssh_cmd "rm -f ${APP_PATH}/production-pull.sql"

    info "Importing database locally..."
    ddev wp db import production-pull.sql
    success "Database imported"

    info "Replacing URLs (production → local)..."
    ddev wp search-replace "$PROD_URL" "$LOCAL_URL" --skip-columns=guid --quiet
    success "URLs replaced"

    info "Cleaning up local SQL file..."
    rm -f production-pull.sql

    info "Flushing rewrite rules..."
    ddev wp rewrite flush --quiet
    success "Database ready"
fi

# ── Pull production images ───────────────────────────────────
if $PULL_IMAGES; then
    header "Pulling Production Images"

    info "Testing SSH connection..."
    if ssh -i "$SSH_KEY" -o BatchMode=yes -o ConnectTimeout=5 -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "echo ok" &>/dev/null; then
        success "SSH connection working"
    else
        error "SSH connection failed. Check your SSH key: ${SSH_KEY}"
    fi

    info "Syncing uploads from production..."
    mkdir -p wp-content/uploads
    rsync_down "${APP_PATH}/wp-content/uploads/" "wp-content/uploads/"
    success "Images synced"
fi

# ── Activate theme ───────────────────────────────────────────
header "Activating Theme"
ddev wp theme activate art-party --quiet 2>/dev/null || true
success "Theme activated"

# ── Build Tailwind CSS ───────────────────────────────────────
header "Building Tailwind CSS"
if [ -f "${THEME_DIR}/package.json" ]; then
    info "Installing npm packages..."
    (cd "$THEME_DIR" && npm install --quiet)
    success "npm packages installed"

    info "Building CSS..."
    (cd "$THEME_DIR" && npm run build)
    success "Tailwind CSS built"
else
    warn "No package.json found in theme directory — skipping CSS build"
fi

# ── Flush rewrite rules ─────────────────────────────────────
header "Final Cleanup"
ddev wp rewrite flush --quiet 2>/dev/null || true
ddev wp cache flush --quiet 2>/dev/null || true
success "Rewrite rules and cache flushed"

# ── Done ─────────────────────────────────────────────────────
header "Setup Complete"
echo ""
$PULL_DB     && success "Production database pulled"
$PULL_DB     || warn "Using fresh WordPress install (admin/admin)"
$PULL_IMAGES && success "Production images pulled"
$PULL_IMAGES || warn "Images skipped"
success "Tailwind CSS built"
echo ""
echo -e "  ${BLUE}→${NC} ${LOCAL_URL}"
echo -e "  ${BLUE}→${NC} ${LOCAL_URL}/wp-admin/"
$PULL_DB || echo -e "  ${YELLOW}→${NC} Login: admin / admin"
echo ""
