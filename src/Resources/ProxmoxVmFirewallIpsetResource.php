<?php

namespace VHosting\ToolsSdk\Resources;

use Saloon\Http\Connector;
use VHosting\ToolsSdk\Requests\Proxmox\DestroyVmFirewallIpset;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewall;
use VHosting\ToolsSdk\Requests\Proxmox\SetVmFirewallOptions;
use VHosting\ToolsSdk\Requests\Proxmox\UpsertVmFirewallIpset;
use VHosting\ToolsSdk\Types\Proxmox\Firewall;

class ProxmoxVmFirewallIpsetResource
{
    public function __construct(
        protected readonly Connector $connector,
        protected readonly int $vmId,
        protected readonly string $ipset,
    ) {
    }
    
    /**
     * @param array{comment?: string|null, rename?: string|null} $options
     */
    public function upsert(array $options = []): void
    {
        $this->connector->send(new UpsertVmFirewallIpset($this->vmId, $this->ipset, $options));
    }
    
    public function destroy(): void
    {
        $this->connector->send(new DestroyVmFirewallIpset($this->vmId, $this->ipset));
    }
    
    public function content(): ProxmoxVmFirewallIpsetContentResource
    {
        return new ProxmoxVmFirewallIpsetContentResource($this->connector, $this->vmId, $this->ipset);
    }
    
}