#!/usr/bin/env bash
# Select one supported Detector series for the fixture.
set -euo pipefail
directory="$1"
version="$2"
if [ "$version" = "2" ]; then
    composer --working-dir="$directory" require --no-interaction --no-update 'componenta/mimetype-detector:^2.0'
    exit 0
fi
if [ "$version" != "3" ]; then
    echo "Expected detector series 2 or 3." >&2
    exit 1
fi
composer --working-dir="$directory" require --no-interaction --no-update 'componenta/mimetype-detector:^3.0'
if [ "${3:-}" = "validation" ]; then
    composer --working-dir="$directory" require --no-interaction --no-update \
        'componenta/validation:^4.0'
fi
