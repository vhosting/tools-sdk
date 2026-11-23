<?php

namespace VHosting\ToolsSdk\Requests\Proxmox;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class StoreVmFirewallIpsetContent extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly int $vmId,
        protected readonly string $ipset,
        protected readonly string $cidr,
        protected readonly ?string $comment = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/proxmox/vm/%d/firewall/ipset/%s/content', $this->vmId, rawurlencode($this->ipset));
    }

    protected function defaultBody(): array
    {
        $body = ['cidr' => $this->cidr];

        if ($this->comment !== null) {
            $body['comment'] = $this->comment;
        }

        return $body;
    }
}
