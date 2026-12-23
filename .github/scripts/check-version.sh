#!/usr/bin/env bash
# Check that every file names the same version.
#
#   .github/scripts/check-version.sh [version]
#
# Without a version, the one in the plugin header is used.
set -euo pipefail

cd "$(dirname "$0")/../.."

main="remove-wp-meta-tags.php"
version="${1:-$(sed -nE 's/^ \* Version: *([^ ]+).*/\1/p' "$main")}"
failed=0

check() { # name of the place, version found there
	if [ "$2" != "$version" ]; then
		echo "$1 says \"$2\", expected \"$version\"" >&2
		failed=1
	fi
}

check "Header of $main" "$(sed -nE 's/^ \* Version: *([^ ]+).*/\1/p' "$main")"
check "EHF_PLUGIN_VERSION" "$(sed -nE "s/^define\( 'EHF_PLUGIN_VERSION', '([^']+)' \);.*/\1/p" "$main")"
check "Stable tag in readme.txt" "$(sed -nE 's/^Stable tag: *([^ ]+).*/\1/p' readme.txt)"
check "Top of CHANGELOG.md" "$(sed -nE 's/^## +([^ ]+).*/\1/p' CHANGELOG.md | head -n 1)"
check "package.json" "$(sed -nE 's/^[[:space:]]*"version": "([^"]+)".*/\1/p' package.json | head -n 1)"

if [ "$failed" -eq 0 ]; then
	echo "Version $version everywhere."
fi
exit "$failed"
