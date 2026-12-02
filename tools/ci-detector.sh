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
# First releases may need to be discovered from their official GitHub tags.
for repository in mimetype-detector mime-type resource-stream-reader file-reader stream-reader; do
    composer --working-dir="$directory" config "repositories.$repository" vcs "https://github.com/componenta/$repository"
done
composer --working-dir="$directory" require --no-interaction --no-update 'componenta/mimetype-detector:^3.0'
if [ "${3:-}" = "validation" ]; then
    composer --working-dir="$directory" config repositories.validation vcs https://github.com/componenta/validation
    composer --working-dir="$directory" require --no-interaction --no-update \
        'componenta/validation:dev-compat/mimetype-detector-v3#17647e254a1f7919c3faddc9e4982e710df89f4a as 3.3.0'
fi
