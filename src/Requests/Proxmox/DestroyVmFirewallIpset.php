<?php

namespace VHosting\ToolsSdk\Requests\Proxmox;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DestroyVmFirewallIpset extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected readonly int $vmId,
        protected readonly string $ipset,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/proxmox/vm/%d/firewall/ipset/%s', $this->vmId, rawurlencode($this->ipset));
    }
}
