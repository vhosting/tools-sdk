<?php

namespace VHosting\ToolsSdk\Facades;

use Illuminate\Support\Facades\Facade;
use Saloon\Laravel\Facades\Saloon;
use VHosting\ToolsSdk\Resources\DomainResource;
use VHosting\ToolsSdk\Resources\HostingResource;
use VHosting\ToolsSdk\Resources\OqmilterDedicatedResource;
use VHosting\ToolsSdk\Resources\ProxmoxResource;
use VHosting\ToolsSdk\Resources\S3Resource;
use VHosting\ToolsSdk\Resources\WorkflowResource;
use VHosting\ToolsSdk\ToolsConnector;
use VHosting\ToolsSdk\Types\Server;

/**
 * @method static WorkflowResource workflow()
 * @method static ProxmoxResource proxmox()
 * @method static S3Resource s3(int $id)
 * @method static DomainResource domain()
 * @method static void updateChecks(int $domainId, array $data)
 * @method static Server[] servers()
 * @method static OqmilterDedicatedResource oqmilterDedicated(string $domain)
 * @method static HostingResource hosting(int $id)
 * @see \VHosting\ToolsSdk\ToolsConnector
 */
class ToolsSdk extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ToolsConnector::class;
    }
    
    public static function fake(array $responses): void
    {
        config(['tools-sdk.mock' => false]);
        
        Saloon::fake($responses);
    }
}