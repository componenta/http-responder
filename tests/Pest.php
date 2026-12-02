<?php

declare(strict_types=1);

namespace Componenta\Http\Tests;

use Componenta\Detector\MimeType as LegacyMimeType;
use Componenta\Mime\MimeType;

function mimeValueForDetector(string $value): LegacyMimeType|MimeType
{
    return class_exists(LegacyMimeType::class) ? new LegacyMimeType($value) : new MimeType($value);
}
