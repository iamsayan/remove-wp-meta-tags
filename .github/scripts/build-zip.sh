#!/usr/bin/env bash
# Build an installable plugin zip: dist/remove-wp-meta-tags.zip.
#
#   .github/scripts/build-zip.sh [version]
#
# Run `npm run build` first. The zip holds the files that wordpress.org gets
# (everything not in .distignore) in a `remove-wp-meta-tags` folder, so
# "Upload Plugin" replaces the installed copy. With a version (for example
# 4.0.1-dev.ee7994a), the plugin header and EHF_PLUGIN_VERSION are set to it.
set -euo pipefail

cd "$(dirname "$0")/../.."

slug="remove-wp-meta-tags"
version="${1:-}"

for built in assets/css/admin.min.css assets/js/admin.min.js; do
	if [ ! -e "$built" ]; then
		echo "Missing $built. Run: npm ci && npm run build" >&2
		exit 1
	fi
done

stage="$(mktemp -d)"
trap 'rm -rf "$stage"' EXIT

rsync -a --exclude-from=.distignore --exclude=/dist --exclude=/node_modules --exclude=/tools --exclude=.DS_Store ./ "$stage/$slug/"

if [ -n "$version" ]; then
	main="$stage/$slug/$slug.php"
	sed -i.bak -E \
		-e "s/^( \* Version: ).*/\1$version/" \
		-e "s/(define\( 'EHF_PLUGIN_VERSION', ')[^']*(' \);)/\1$version\2/" \
		"$main"
	rm -f "$main.bak"
	grep -q "Version: $version" "$main" && grep -q "'EHF_PLUGIN_VERSION', '$version'" "$main" || {
		echo "Could not set the version to $version" >&2
		exit 1
	}
fi

mkdir -p dist
rm -f "dist/$slug.zip"
( cd "$stage" && zip -qr - "$slug" ) > "dist/$slug.zip"

echo "dist/$slug.zip"
