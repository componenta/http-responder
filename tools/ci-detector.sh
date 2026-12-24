#!/usr/bin/env bash
set -euo pipefail

php -r '
    $detector = "componenta/mimetype-detector";
    $root = json_decode(file_get_contents("composer.json"), true, flags: JSON_THROW_ON_ERROR);
    $fixture = json_decode(file_get_contents($argv[1] . "/composer.json"), true, flags: JSON_THROW_ON_ERROR);
    $constraint = $root["require"][$detector] ?? null;
    if ($constraint === null || ($fixture["require"][$detector] ?? null) !== $constraint) {
        throw new RuntimeException("Detector constraints differ between HTTP Responder and " . $argv[1]);
    }
' "$1"
