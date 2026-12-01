#!/bin/sh
# Copies the built nm-title-style rules into vendor/ at a given tag.
# Usage: bin/update-title-style.sh v0.1.0
# Then set NM_TITLE_STYLE_VERSION in novaramedia-title-tool.php to match.
set -eu
tag="${1:?usage: bin/update-title-style.sh <tag, e.g. v0.1.0>}"
cd "$(dirname "$0")/.."
curl -fsSL "https://raw.githubusercontent.com/novaramedia/nm-title-style/${tag}/dist/nm-title-style.global.js" -o vendor/nm-title-style.global.js
head -1 vendor/nm-title-style.global.js
