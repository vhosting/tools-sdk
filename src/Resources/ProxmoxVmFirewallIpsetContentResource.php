<?php

namespace VHosting\ToolsSdk\Resources;

use Saloon\Http\Connector;
use VHosting\ToolsSdk\Requests\Proxmox\DestroyVmFirewallIpset;
use VHosting\ToolsSdk\Requests\Proxmox\DestroyVmFirewallIpsetContent;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewall;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewallIpset;
use VHosting\ToolsSdk\Requests\Proxmox\SetVmFirewallOptions;
use VHosting\ToolsSdk\Requests\Proxmox\StoreVmFirewallIpsetContent;
use VHosting\ToolsSdk\Requests\Proxmox\UpsertVmFirewallIpset;
use VHosting\ToolsSdk\Types\Proxmox\Firewall;
use VHosting\ToolsSdk\Types\Proxmox\FirewallIpset;

class ProxmoxVmFirewallIpsetContentResource
{
    public function __construct(
        protected readonly Connector $connector,
        protected readonly int $vmId,
        protected readonly string $ipset,
    ) {
    }
    
    /**
     * @return FirewallIpset[]
     */
    public function get(): array
    {
        return $this->connector->send(new GetVmFirewallIpset($this->vmId, $this->ipset))->dto();
    }
    
    public function store(string $cidr, ?string $comment = null): void
    {
        $this->connector->send(new StoreVmFirewallIpsetContent($this->vmId, $this->ipset, $cidr, $comment));
    }
    
    public function destroy(string $cidr): void
    {
        $this->connector->send(new DestroyVmFirewallIpsetContent($this->vmId, $this->ipset, $cidr));
    }
}