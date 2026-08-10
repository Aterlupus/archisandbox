<?php

declare(strict_types=1);

namespace Src\Shared\Infrastructure\Api\Httpbin;

use Src\Shared\Infrastructure\Api\Httpbin\Request\HttpbinGetRequest;
use Src\Shared\Infrastructure\Api\Httpbin\Request\HttpbinPostRequest;
use Src\Shared\Infrastructure\Api\Httpbin\Request\HttpbinStatusRequest;
use Src\Shared\Infrastructure\Api\Httpbin\Response\HttpbinGetResponse;
use Src\Shared\Infrastructure\Api\Httpbin\Response\HttpbinPostResponse;
use Src\Shared\Infrastructure\Api\Httpbin\Response\HttpbinStatusResponse;
use Src\Shared\Infrastructure\Http\HttpClient;
use Src\Shared\Infrastructure\Http\HttpErrorMode;

final readonly class HttpbinApiClient
{
    public function __construct(
        private HttpClient $httpClient,
        private HttpbinApiConfig $config,
        private HttpErrorMode $errorMode = HttpErrorMode::ThrowOnHttpError,
    ) {}

    public function get(HttpbinGetRequest $request): HttpbinGetResponse
    {
        $result = $this->httpClient->request(
            'GET',
            rtrim($this->config->baseUrl, '/').HttpbinApiRoutes::get($request->query),
            $this->errorMode,
        );

        return HttpbinGetResponse::fromHttp($result);
    }

    public function post(HttpbinPostRequest $request): HttpbinPostResponse
    {
        $result = $this->httpClient->request(
            'POST',
            rtrim($this->config->baseUrl, '/').HttpbinApiRoutes::POST,
            $this->errorMode,
            $request->toHttpBody(),
            ['Content-Type' => 'application/json'],
        );

        return HttpbinPostResponse::fromHttp($result);
    }

    public function status(HttpbinStatusRequest $request): HttpbinStatusResponse
    {
        $result = $this->httpClient->request(
            'GET',
            rtrim($this->config->baseUrl, '/').HttpbinApiRoutes::status($request->statusCode),
            $this->errorMode,
        );

        return HttpbinStatusResponse::fromHttp($result);
    }
}
