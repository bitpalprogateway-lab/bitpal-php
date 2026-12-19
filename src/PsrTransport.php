<?php

declare(strict_types=1);

namespace BitPal\Sdk;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/** Supply an HTTP client configured with timeouts and without automatic redirects or retries. */
final class PsrTransport
{
    public function __construct(
        private ClientInterface $http,
        private RequestFactoryInterface $requests,
        private StreamFactoryInterface $streams,
    ) {}

    public function __invoke(string $method, string $url, array $headers, ?string $body): array
    {
        $request = $this->requests->createRequest($method, $url);
        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }
        if ($body !== null) {
            $request = $request->withBody($this->streams->createStream($body));
        }
        $response = $this->http->sendRequest($request);

        return [$response->getStatusCode(), (string) $response->getBody()];
    }
}
