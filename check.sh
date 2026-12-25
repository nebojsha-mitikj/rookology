#!/usr/bin/env bash
#
# Fixes what can be fixed automatically, then reports what is left and runs the tests.
# It changes files on disk but never stages them.
#
# Usage: ./check.sh

cd "$(dirname "${BASH_SOURCE[0]}")" || exit 1

failures=()

run() {
    local name="$1"
    shift

    printf '\n==> %s\n' "$name"
    "$@" || failures+=("$name")
}

run "Pint" composer lint:fix
run "ESLint" npm run lint:fix -- --max-warnings 0
run "Prettier" npm run format
run "Type check" npm run type-check
run "Larastan" composer analyse
run "Tests" docker compose exec app php artisan test --compact

echo

if [ ${#failures[@]} -gt 0 ]; then
    echo "Needs fixing by hand:"
    printf '  - %s\n' "${failures[@]}"
    exit 1
fi

echo "All checks passed. Review and stage any files that were fixed."
