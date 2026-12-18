<?php

namespace VHosting\ToolsSdk\Requests\Hosting;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetHostingLoginUrl extends Request
{
    protected Method $method = Method::GET;
    
    public function __construct(public readonly int $id)
    {
    }
    
    public function resolveEndpoint(): string
    {
        return sprintf('/api/hosting/%d/login', $this->id);
    }
    
    public function createDtoFromResponse(Response $response): string
    {
        return $response->json('url');
    }
}
