<?php

namespace VHosting\ToolsSdk\Requests\Proxmox;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateVmFirewallIpsetContent extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        protected readonly int $vmId,
        protected readonly string $ipset,
        protected readonly string $cidr,
        protected readonly ?string $comment,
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

    protected function defaultBody(): array
    {
        return ['comment' => $this->comment];
    }
}
