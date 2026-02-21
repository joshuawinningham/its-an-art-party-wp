#!/bin/bash
#
# Deploy to Cloudways
# Usage:
#   ./deploy.sh              # Deploy everything (code + database + images)
#   ./deploy.sh --code       # Code only
#   ./deploy.sh --db         # Database only
#   ./deploy.sh --images     # Images only
#   ./deploy.sh --code --db  # Code + database (skip images)
#
# SETUP: Update the configuration variables below after creating a new client project.

set -euo pipefail

# ── Configuration (update these for each project) ─────────────
REMOTE_HOST="YOUR_SERVER_IP"
REMOTE_USER="YOUR_SSH_USER"
APP_PATH="public_html"
LOCAL_URL="https://its-an-art-party.ddev.site"
PROD_URL="https://YOUR-PRODUCTION-URL"

# ── Validate configuration ────────────────────────────────────
if [[ "$REMOTE_HOST" == "YOUR_SERVER_IP" ]]; then
    echo "Error: deploy.sh has not been configured yet."
    echo ""
    echo "Open deploy.sh and update the configuration variables:"
    echo "  REMOTE_HOST  - Cloudways server IP (e.g., 144.202.75.251)"
    echo "  REMOTE_USER  - SSH username (e.g., admin)"
    echo "  APP_PATH     - Application path on server"
    echo "  LOCAL_URL    - Local DDEV URL"
    echo "  PROD_URL     - Production URL"
    echo ""
    echo "Find these in Cloudways → Access Details."
    exit 1
fi

# ── Colors ─────────────────────────────────────────────────────
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
BOLD='\033[1m'
NC='\033[0m' # No Color

# ── Helpers ────────────────────────────────────────────────────
info()    { echo -e "${BLUE}▸${NC} $1"; }
success() { echo -e "${GREEN}✓${NC} $1"; }
warn()    { echo -e "${YELLOW}⚠${NC} $1"; }
error()   { echo -e "${RED}✗${NC} $1"; exit 1; }
header()  { echo -e "\n${BOLD}── $1 ──${NC}"; }

ssh_cmd() {
    if [ -n "${SSHPASS:-}" ]; then
        sshpass -e ssh -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "$1"
    else
        ssh -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "$1"
    fi
}

scp_cmd() {
    if [ -n "${SSHPASS:-}" ]; then
        sshpass -e scp -o StrictHostKeyChecking=accept-new "$1" "${REMOTE_USER}@${REMOTE_HOST}:$2"
    else
        scp -o StrictHostKeyChecking=accept-new "$1" "${REMOTE_USER}@${REMOTE_HOST}:$2"
    fi
}

rsync_cmd() {
    if [ -n "${SSHPASS:-}" ]; then
        sshpass -e rsync -avz --progress -e "ssh -o StrictHostKeyChecking=accept-new" "$1" "${REMOTE_USER}@${REMOTE_HOST}:$2"
    else
        rsync -avz --progress -e "ssh -o StrictHostKeyChecking=accept-new" "$1" "${REMOTE_USER}@${REMOTE_HOST}:$2"
    fi
}

# ── Parse flags ────────────────────────────────────────────────
DEPLOY_CODE=false
DEPLOY_DB=false
DEPLOY_IMAGES=false
DEPLOY_ALL=true

while [[ $# -gt 0 ]]; do
    case $1 in
        --code)   DEPLOY_CODE=true; DEPLOY_ALL=false; shift ;;
        --db)     DEPLOY_DB=true; DEPLOY_ALL=false; shift ;;
        --images) DEPLOY_IMAGES=true; DEPLOY_ALL=false; shift ;;
        -h|--help)
            echo "Usage: ./deploy.sh [--code] [--db] [--images]"
            echo ""
            echo "  No flags    Deploy everything (code + database + images)"
            echo "  --code      Deploy code (git push + remote git pull)"
            echo "  --db        Deploy database (export, upload, import)"
            echo "  --images    Deploy images (rsync wp-content/uploads/)"
            echo ""
            echo "Flags can be combined: ./deploy.sh --code --db"
            exit 0
            ;;
        *) error "Unknown flag: $1. Use --help for usage." ;;
    esac
done

if $DEPLOY_ALL; then
    DEPLOY_CODE=true
    DEPLOY_DB=true
    DEPLOY_IMAGES=true
fi

# ── Show plan ──────────────────────────────────────────────────
echo -e "${BOLD}Cloudways Deploy${NC}"
echo ""
echo "What will be deployed:"
$DEPLOY_CODE   && echo -e "  ${GREEN}✓${NC} Code (git push + remote pull)"
$DEPLOY_DB     && echo -e "  ${GREEN}✓${NC} Database (export + upload + import)"
$DEPLOY_IMAGES && echo -e "  ${GREEN}✓${NC} Images (rsync uploads/)"
echo ""

read -rp "Continue? [y/N] " confirm
[[ "$confirm" =~ ^[Yy]$ ]] || { echo "Aborted."; exit 0; }

# ── SSH authentication ─────────────────────────────────────────
header "SSH Authentication"

# Test if key-based auth works
if ssh -o BatchMode=yes -o ConnectTimeout=5 -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "echo ok" &>/dev/null; then
    success "SSH key authentication working"
else
    warn "No SSH key found — falling back to password"
    if ! command -v sshpass &>/dev/null; then
        error "sshpass is required for password auth. Install with: brew install sshpass\n\n  Or set up SSH key auth:\n    ssh-copy-id ${REMOTE_USER}@${REMOTE_HOST}"
    fi
    read -rsp "Enter SSH password for ${REMOTE_USER}@${REMOTE_HOST}: " SSHPASS
    echo ""
    export SSHPASS

    # Verify password works
    if ! sshpass -e ssh -o StrictHostKeyChecking=accept-new "${REMOTE_USER}@${REMOTE_HOST}" "echo ok" &>/dev/null; then
        error "SSH authentication failed. Check your password."
    fi
    success "Password authentication working"
fi

# ── Deploy code ────────────────────────────────────────────────
if $DEPLOY_CODE; then
    header "Deploying Code"

    info "Pushing to GitHub..."
    git push origin main
    success "Pushed to GitHub"

    info "Code pushed — pull from Cloudways dashboard or wait for auto-deploy"
    success "Code deployed"
fi

# ── Deploy database ───────────────────────────────────────────
if $DEPLOY_DB; then
    header "Deploying Database"

    info "Backing up local database..."
    ddev wp db export backup.sql
    success "Local backup saved to backup.sql"

    info "Fixing http:// URLs locally..."
    LOCAL_URL_HTTP="${LOCAL_URL/https:/http:}"
    ddev wp search-replace "$LOCAL_URL_HTTP" "$LOCAL_URL" --skip-columns=guid --quiet

    info "Exporting with URL replacement..."
    ddev wp search-replace "$LOCAL_URL" "$PROD_URL" --export=production.sql --skip-columns=guid
    success "Exported production.sql"

    info "Uploading to Cloudways..."
    scp_cmd "production.sql" "${APP_PATH}/production.sql"
    success "Uploaded production.sql"

    info "Importing database on Cloudways..."
    ssh_cmd "cd ${APP_PATH} && wp db import production.sql && rm production.sql"
    success "Database imported and cleaned up"
fi

# ── Deploy images ──────────────────────────────────────────────
if $DEPLOY_IMAGES; then
    header "Deploying Images"

    if [ -d "wp-content/uploads" ]; then
        info "Syncing uploads to Cloudways..."
        rsync_cmd "wp-content/uploads/" "${APP_PATH}/wp-content/uploads/"
        success "Images synced"
    else
        warn "No wp-content/uploads/ directory found — skipping"
    fi
fi

# ── Purge cache ───────────────────────────────────────────────
header "Purging Cache"
info "Flushing WordPress cache..."
ssh_cmd "cd ${APP_PATH} && wp cache flush --quiet"
info "Purging Varnish cache..."
ssh_cmd "cd ${APP_PATH} && wp breeze purge varnish --quiet 2>/dev/null || true"
success "Cache purged"

# ── Done ───────────────────────────────────────────────────────
header "Deploy Complete"
echo ""
$DEPLOY_CODE   && success "Code deployed"
$DEPLOY_DB     && success "Database deployed"
$DEPLOY_IMAGES && success "Images deployed"
echo ""
warn "Hard refresh your browser: Cmd + Shift + R"
echo -e "  ${BLUE}→${NC} ${PROD_URL}"
echo ""
