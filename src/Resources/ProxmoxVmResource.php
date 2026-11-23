<?php

namespace VHosting\ToolsSdk\Resources;

use Saloon\Http\Connector;
use VHosting\ToolsSdk\Requests\Proxmox\DestroyVmFirewallIpset;
use VHosting\ToolsSdk\Requests\Proxmox\DestroyVmFirewallIpsetContent;
use VHosting\ToolsSdk\Requests\Proxmox\GetVm;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmBackups;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewall;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmFirewallIpset;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmIps;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmRdns;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmSnapshots;
use VHosting\ToolsSdk\Requests\Proxmox\GetVmStats;
use VHosting\ToolsSdk\Requests\Proxmox\OpenVncProxy;
use VHosting\ToolsSdk\Requests\Proxmox\SetVmFirewallOptions;
use VHosting\ToolsSdk\Requests\Proxmox\StoreVmFirewallIpsetContent;
use VHosting\ToolsSdk\Requests\Proxmox\UpsertVmFirewallIpset;
use VHosting\ToolsSdk\Types\Proxmox\Firewall;
use VHosting\ToolsSdk\Types\Proxmox\FirewallIpset;
use VHosting\ToolsSdk\Types\Proxmox\Rdns;
use VHosting\ToolsSdk\Types\Proxmox\Stats;
use VHosting\ToolsSdk\Types\Proxmox\StatsTimeframe;
use VHosting\ToolsSdk\Types\Proxmox\VncProxy;
use VHosting\ToolsSdk\Types\ProxmoxBackup;
use VHosting\ToolsSdk\Types\ProxmoxIp;
use VHosting\ToolsSdk\Types\ProxmoxVm;

class ProxmoxVmResource
{
    public function __construct(protected readonly Connector $connector, protected readonly int $id)
    {
    }
    
    public function info(): ProxmoxVm
    {
        return $this->connector->send(new GetVm($this->id))->dto();
    }
    
    /**
     * @return ProxmoxIp[]
     */
    public function ips(): array
    {
        return $this->connector->send(new GetVmIps($this->id))->dto();
    }
    
    /**
     * @return ProxmoxBackup[]
     */
    public function backups(): array
    {
        return $this->connector->send(new GetVmBackups($this->id))->dto();
    }
    
    public function openVncProxy(): VncProxy
    {
        return $this->connector->send(new OpenVncProxy($this->id))->dto();
    }
    
    /**
     * @return Stats[]
     */
    public function stats(StatsTimeframe $timeframe): array
    {
        return $this->connector->send(new GetVmStats($this->id, $timeframe))->dto();
    }
    
    /**
     * @return Rdns[]
     */
    public function rdns(): array
    {
        return $this->connector->send(new GetVmRdns($this->id))->dto();
    }

    public function firewall(): Firewall
    {
        return $this->connector->send(new GetVmFirewall($this->id))->dto();
    }

    public function firewallRules(): ProxmoxVmFirewallRulesResource
    {
        return new ProxmoxVmFirewallRulesResource($this->connector, $this->id);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function setFirewallOptions(array $options): void
    {
        $this->connector->send(new SetVmFirewallOptions($this->id, $options));
    }

    /**
     * @return FirewallIpset[]
     */
    public function firewallIpset(string $ipset): array
    {
        return $this->connector->send(new GetVmFirewallIpset($this->id, $ipset))->dto();
    }

    /**
     * @param array{comment?: string|null, rename?: string|null} $options
     */
    public function firewallUpsertIpset(string $ipset, array $options = []): void
    {
        $this->connector->send(new UpsertVmFirewallIpset($this->id, $ipset, $options));
    }

    public function destroyFirewallIpset(string $ipset): void
    {
        $this->connector->send(new DestroyVmFirewallIpset($this->id, $ipset));
    }

    public function storeFirewallIpsetContent(string $ipset, string $cidr, ?string $comment = null): void
    {
        $this->connector->send(new StoreVmFirewallIpsetContent($this->id, $ipset, $cidr, $comment));
    }

    public function destroyFirewallIpsetContent(string $ipset, string $cidr): void
    {
        $this->connector->send(new DestroyVmFirewallIpsetContent($this->id, $ipset, $cidr));
    }
    
    public function iso(): ProxmoxVmIsoResource
    {
        return new ProxmoxVmIsoResource($this->connector, $this->id);
    }
    
    public function virtio(): ProxmoxVmVirtioResource
    {
        return new ProxmoxVmVirtioResource($this->connector, $this->id);
    }

    public function kickstart(): ProxmoxVmKickstartResource
    {
        return new ProxmoxVmKickstartResource($this->connector, $this->id);
    }
    
    public function snapshots(): array
    {
        return $this->connector->send(new GetVmSnapshots($this->id))->dto();
    }
}
