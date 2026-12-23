#!/usr/bin/env bash
# Run phpcbf with the project's phpcs.xml: tools/phpcbf.sh [files…]
# phpcbf exits with 1 when it fixed everything it found; report that as success.
cd "$(dirname "$0")/.." || exit 1
status=0
tools/vendor/bin/phpcbf "$@" || status=$?
[ "$status" -eq 1 ] && status=0
exit "$status"
