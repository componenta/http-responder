<?php

declare(strict_types=1);

namespace Componenta\Http\Benchmarks;

use Componenta\Detector\MimeMap;
use Componenta\Detector\MimeTypeDetectorInterface;
use Componenta\Http\Responder;
use Componenta\Mime\MimeType;
use LogicException;
use Nyholm\Psr7\Factory\Psr17Factory;
use PhpBench\Attributes as Bench;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

#[Bench\BeforeMethods('setUp')]
#[Bench\Iterations(5)]
#[Bench\Revs(1000)]
final class ResponderBench
{
    private Psr17Factory $factory;
    private Responder $responder;
    private MimeTypeDetectorInterface $detector;
    private MimeMap $map;
    private array $payload;
    private string $file;

    public function setUp(): void
    {
        $this->factory = new Psr17Factory();
        $this->detector = new class(new MimeType('text/plain')) implements MimeTypeDetectorInterface {
            public function __construct(private readonly MimeType $type) {}
            public function detectMimeType(string|StreamInterface $content): ?MimeType { return $this->type; }
        };
        $this->map = new MimeMap();
        $this->responder = new Responder($this->factory, $this->factory, $this->detector, $this->map);
        $this->payload = array_fill(0, 100, ['id' => 1, 'name' => 'example']);
        $this->file = str_repeat('x', 65536);

        $text = 'response body';
        $this->verifyResponse($this->benchConstruction()->text($text), 200, $text);
        $this->verifyResponse($this->benchText(), 200, $text, ['Content-Type' => 'text/plain; charset=utf-8']);
        $json = '[' . implode(',', array_fill(0, 100, '{"id":1,"name":"example"}')) . ']';
        $this->verifyResponse($this->benchJson(), 200, $json, ['Content-Type' => 'application/json; charset=utf-8']);
        $this->verifyResponse($this->benchDispatch(), 200, $text, ['Content-Type' => 'text/plain']);
        $this->verifyResponse($this->benchBack(), 302, '', ['Location' => 'https://shop.example/account']);
        $this->verifyResponse($this->benchDownload64KiB(), 200, $this->file, [
            'Content-Length' => '65536',
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => "attachment; filename=\"_____.bin\"; filename*=UTF-8''" . rawurlencode('отчёт.bin'),
        ]);
        $this->verifyResponse($this->benchNoContent(), 204, '');
        $this->verifyResponse($this->benchCacheHeaders(), 200, $text, [
            'Cache-Control' => 'public, max-age=60, s-maxage=120, immutable',
        ]);
    }

    /** @param array<string, string> $headers */
    private function verifyResponse(ResponseInterface $response, int $status, string $body, array $headers = []): void
    {
        if ($response->getStatusCode() !== $status || (string) $response->getBody() !== $body) {
            throw new LogicException("Unexpected status or body for the HTTP {$status} benchmark response.");
        }
        foreach ($headers as $name => $value) {
            if ($response->getHeaderLine($name) !== $value) {
                throw new LogicException("Unexpected {$name} for the HTTP {$status} benchmark response.");
            }
        }
    }

    public function benchConstruction(): Responder { return new Responder($this->factory, $this->factory, $this->detector, $this->map); }
    public function benchText(): ResponseInterface { return $this->responder->text('response body'); }
    public function benchJson(): ResponseInterface { return $this->responder->json($this->payload); }
    public function benchDispatch(): ResponseInterface { return $this->responder->respond(content: 'response body'); }
    public function benchBack(): ResponseInterface { return $this->responder->back('https://shop.example/account', '/', 'https://shop.example'); }
    public function benchDownload64KiB(): ResponseInterface { return $this->responder->download($this->file, 'отчёт.bin', 'application/octet-stream'); }
    public function benchNoContent(): ResponseInterface { return $this->responder->empty(); }
    public function benchCacheHeaders(): ResponseInterface { return $this->responder->withCache($this->responder->text('response body'), 60, true, true, 120); }
}
