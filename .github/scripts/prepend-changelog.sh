#!/usr/bin/env bash
#
# Adds a GitHub release to CHANGELOG.md, above the newest release.
#
# Reads RELEASE_TAG, RELEASE_DATE (ISO 8601) and RELEASE_BODY from the
# environment, and CHANGELOG for another file. The entry is inserted as text,
# and every other line of the file is left as it was. A Markdown renderer that
# rewrites the whole file adds a blank line to each older code block on every
# release.

set -euo pipefail

changelog="${CHANGELOG:-CHANGELOG.md}"
heading="## ${RELEASE_TAG} - ${RELEASE_DATE%%T*}"

if awk -v prefix="## ${RELEASE_TAG} - " 'index($0, prefix) == 1 { found = 1 } END { exit ! found }' "$changelog"; then
    echo "${changelog} already has ${RELEASE_TAG}."
    exit 0
fi

body="${RELEASE_BODY//$'\r'/}"
body="${body%"${body##*[![:space:]]}"}"

entry="$(mktemp)"
trap 'rm -f "$entry" "$changelog.tmp"' EXIT
if [ -n "$body" ]; then
    printf '%s\n\n%s\n' "$heading" "$body" > "$entry"
else
    printf '%s\n' "$heading" > "$entry"
fi

awk -v entry="$entry" '
    ! inserted && /^## / {
        while ((getline line < entry) > 0) print line
        print ""
        inserted = 1
    }
    { print }
    END {
        if (! inserted) {
            print ""
            while ((getline line < entry) > 0) print line
        }
    }
' "$changelog" > "$changelog.tmp"

mv "$changelog.tmp" "$changelog"
