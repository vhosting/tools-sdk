<?php

namespace VHosting\ToolsSdk\Requests\Proxmox;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DestroyVmFirewallIpsetContent extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $vmId,
        protected readonly string $ipset,
        protected readonly string $cidr,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf(
            '/api/proxmox/vm/%d/firewall/ipset/%s/content/%s',
            $this->vmId,
            rawurlencode($this->ipset),
            rawurlencode($this->cidr),
        );
    }
}
