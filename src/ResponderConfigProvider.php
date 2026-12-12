<?php

declare(strict_types=1);

namespace Componenta\Http;

use Componenta\Config\ContainerValue;
use Componenta\Detector\ConfigProvider as DetectorConfigProvider;
use Componenta\Detector\MimeTypeDetectorInterface;
use Componenta\Detector\MimeMapInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/** Adds the responder to the MIME detector's registrations. */
class ResponderConfigProvider extends DetectorConfigProvider
{
    protected function getFactories(): array
    {
        return [
            ...parent::getFactories(),
            Responder::class => static fn (ContainerValue $container): Responder => new Responder(
                $container->service(ResponseFactoryInterface::class),
                $container->service(StreamFactoryInterface::class),
                $container->service(MimeTypeDetectorInterface::class),
                $container->service(MimeMapInterface::class),
            ),
        ];
    }
}
