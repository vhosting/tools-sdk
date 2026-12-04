<?php

namespace VHosting\ToolsSdk\Requests\Proxmox;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetVmFirewallIpsets extends Request
{
    protected Method $method = Method::GET;

    public function __construct(protected readonly int $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/proxmox/vm/%d/firewall/ipset', $this->id);
    }

    /**
     * @return string[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(strval(...), $response->json());
    }
}
