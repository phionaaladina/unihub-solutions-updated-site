#!/usr/bin/env bash
# Updates the live site from GitHub. Run on the server, inside the project folder:
#   bash deploy.sh
# First-time setup is explained in DEPLOY.md.
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")"

fail() { echo "STOPPED: $1" >&2; exit 1; }

is_recent_php() { "$1" -r 'exit(PHP_VERSION_ID >= 80300 && PHP_SAPI === "cli" ? 0 : 1);' >/dev/null 2>&1; }

# The terminal's default PHP is often older than the one the website uses
find_php() {
    local candidate
    for candidate in "${PHP:-}" php /opt/cpanel/ea-php8{5,4,3}/root/usr/bin/php /opt/alt/php8{5,4,3}/usr/bin/php; do
        [ -n "$candidate" ] && is_recent_php "$candidate" && { command -v "$candidate"; return; }
    done
    return 1
}

find_composer() {
    local candidate
    for candidate in composer.phar "$(command -v composer || true)" /opt/cpanel/composer/bin/composer; do
        [ -f "$candidate" ] && { echo "$candidate"; return; }
    done
    return 1
}

# In a function, so the whole script is loaded before "git pull" can replace this file
main() {
    local php composer
    php="$(find_php)" || fail "PHP 8.3 or newer was not found. Run it as: PHP=/path/to/php bash deploy.sh"
    composer="$(find_composer)" || fail "Composer was not found. See 'Composer is missing' in DEPLOY.md"
    [ -f .env ] || fail ".env is missing. See step 4 in DEPLOY.md"
    grep -q '^APP_KEY=base64:' .env || fail "APP_KEY is empty in .env. See step 4 in DEPLOY.md"
    echo "Using $("$php" -r 'echo "PHP ", PHP_VERSION;')"

    echo "1/4 Getting the latest code"
    git config core.fileMode false
    git pull --ff-only

    # Show a short "back soon" page during the update, and always bring the site back
    if [ -f vendor/autoload.php ]; then
        trap '"'"$php"'" artisan up >/dev/null 2>&1 || true' EXIT
        "$php" artisan down --retry=30 >/dev/null 2>&1 || true
    fi

    echo "2/4 Installing PHP packages"
    "$php" "$composer" install --no-dev --optimize-autoloader --no-interaction --no-progress --quiet

    echo "3/4 Updating the database"
    "$php" artisan config:clear --quiet
    "$php" artisan migrate --force

    echo "4/4 Refreshing caches"
    "$php" artisan optimize --quiet

    echo "DONE. Live version: $(git log -1 --format='%h %s')"
}

main "$@"
exit
