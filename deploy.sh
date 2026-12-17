#!/bin/bash
set -euo pipefail

# Deploy the IWS theme + IWS Blocks plugin to a WordPress install.
#
# Run this from a clone of the `release` branch on the server. That branch is
# built by GitHub Actions on every push to main (blocks already compiled), so the
# server needs git only: no Node, no npm.
#
# Portable, no hard-coded server paths:
#   - the repo clone is wherever this script lives;
#   - the WordPress root is $IWS_WEBROOT if set, else ~/webapps/app-iws, else the
#     only WordPress install under ~/webapps.
#
# Usage: deploy.sh [branch]        (default: release)
# IWS_SKIP_PURGE=1 skips the cache purge.
# IWS_ACTIVATE=1 also activates the theme and plugin (handy on the first deploy).

REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
BRANCH="${1:-release}"

resolve_webroot() {
	if [ -n "${IWS_WEBROOT:-}" ]; then
		echo "$IWS_WEBROOT"; return
	fi
	if [ -f "$HOME/webapps/app-iws/wp-config.php" ]; then
		echo "$HOME/webapps/app-iws"; return
	fi
	local found=() d
	for d in "$HOME"/webapps/*/; do
		[ -f "${d}wp-config.php" ] && found+=("${d%/}")
	done
	if [ "${#found[@]}" -eq 1 ]; then
		echo "${found[0]}"; return
	fi
	echo "ERROR: can't tell which WordPress install to deploy to (found ${#found[@]} under ~/webapps)." >&2
	echo "       Set IWS_WEBROOT=/path/to/webroot and re-run." >&2
	exit 1
}

# Flush the object cache and, on WPEthos hosting, the page cache + CDN, so the
# new theme/plugin isn't hidden behind cached HTML. Never fails the deploy.
purge_caches() {
	[ "${IWS_SKIP_PURGE:-0}" = "1" ] && return 0
	command -v wp >/dev/null 2>&1 || { echo "  wp-cli not found, skipping cache purge."; return 0; }
	local wp=(wp --path="$WEBROOT" --skip-plugins --skip-themes --quiet) token api ep
	echo "Purging caches..."
	"${wp[@]}" cache flush >/dev/null 2>&1 && echo "  Object cache flushed." || true
	token="$("${wp[@]}" option get wpethos_purge_token 2>/dev/null || true)"
	[ -n "$token" ] || return 0   # not a WPEthos site
	api="$("${wp[@]}" option get wpethos_api_base 2>/dev/null || true)"
	api="${api:-https://portal.wpethos.com}"
	for ep in purge purge-cdn; do
		if curl -fsS -m 60 -X POST "${api%/}/api/cache/${ep}/${token}" >/dev/null 2>&1; then
			echo "  WPEthos ${ep}: done."
		else
			echo "  WARN: WPEthos ${ep} failed, use Purge Cache in the portal."
		fi
	done
}

# Copy a folder into place by staging it next to the target and swapping, so the
# live site never sees a half-copied theme or plugin.
swap_in() {
	local src="$1" dest="$2" stage="$2.deploying" old="$2.previous"
	rm -rf "$stage" "$old"
	cp -r "$src" "$stage"
	[ -e "$dest" ] && mv "$dest" "$old"
	mv "$stage" "$dest"
	rm -rf "$old"
}

WEBROOT="$(resolve_webroot)"
THEMES_DIR="$WEBROOT/wp-content/themes"
PLUGINS_DIR="$WEBROOT/wp-content/plugins"
[ -d "$THEMES_DIR" ] || { echo "ERROR: $THEMES_DIR not found." >&2; exit 1; }
[ -d "$PLUGINS_DIR" ] || { echo "ERROR: $PLUGINS_DIR not found." >&2; exit 1; }

cd "$REPO_DIR"

echo "Fetching and checking out $BRANCH..."
git fetch origin "$BRANCH"
git checkout -q "$BRANCH"
# Match the remote branch exactly, discarding any local drift on the server clone.
git reset -q --hard "origin/$BRANCH"

if [ ! -f "$REPO_DIR/plugin/build/blocks-manifest.php" ]; then
	echo "ERROR: plugin/build is missing on '$BRANCH'. Deploy the 'release' branch (built by CI)," >&2
	echo "       or run 'npm ci && npm run build' in this clone first." >&2
	exit 1
fi

echo "Deploying theme -> $THEMES_DIR/iws ..."
swap_in "$REPO_DIR/theme" "$THEMES_DIR/iws"

echo "Deploying plugin -> $PLUGINS_DIR/iws-blocks ..."
swap_in "$REPO_DIR/plugin" "$PLUGINS_DIR/iws-blocks"

# Temporary content sync from the old live site (remove after launch).
if [ -d "$REPO_DIR/sync" ]; then
	echo "Deploying sync plugin -> $PLUGINS_DIR/iws-sync ..."
	swap_in "$REPO_DIR/sync" "$PLUGINS_DIR/iws-sync"
fi

if [ "${IWS_ACTIVATE:-0}" = "1" ] && command -v wp >/dev/null 2>&1; then
	echo "Activating..."
	wp --path="$WEBROOT" plugin activate iws-blocks --quiet && echo "  IWS Blocks active."
	wp --path="$WEBROOT" theme activate iws --quiet && echo "  IWS theme active."
fi

purge_caches

echo "Done. Deployed $BRANCH ($(git rev-parse --short HEAD))."
