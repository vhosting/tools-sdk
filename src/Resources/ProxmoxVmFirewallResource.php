<?php

namespace VHosting\ToolsSdk\Resources;

use Saloon\Http\Connector;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewall;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewallIpsets;
use VHosting\ToolsSdk\Requests\Proxmox\SetVmFirewallOptions;
use VHosting\ToolsSdk\Types\Proxmox\Firewall;

class ProxmoxVmFirewallResource
{
    public function __construct(
        protected readonly Connector $connector,
        protected readonly int $vmId
    ) {
    }
    
    public function get(): Firewall
    {
        return $this->connector->send(new GetVmFirewall($this->vmId))->dto();
    }
    
    public function rules(): ProxmoxVmFirewallRulesResource
    {
        return new ProxmoxVmFirewallRulesResource($this->connector, $this->vmId);
    }
    
    /**
     * @return string[]
     */
    public function ipsets(): array
    {
        return $this->connector->send(new GetVmFirewallIpsets($this->vmId))->dto();
    }

    public function ipset(string $ipset): ProxmoxVmFirewallIpsetResource
    {
        return new ProxmoxVmFirewallIpsetResource($this->connector, $this->vmId, $ipset);
    }
    
    /**
     * @param array<string, mixed> $options
     */
    public function setOptions(array $options): void
    {
        $this->connector->send(new SetVmFirewallOptions($this->vmId, $options));
    }
}