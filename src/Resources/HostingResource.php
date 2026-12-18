<?php

namespace VHosting\ToolsSdk\Resources;

use Saloon\Http\Connector;
use VHosting\ToolsSdk\Requests\Hosting\GetHostingAccount;
use VHosting\ToolsSdk\Requests\Hosting\GetHostingLoginUrl;
use VHosting\ToolsSdk\Types\Hosting\Account;

class HostingResource
{
    public function __construct(protected readonly Connector $connector, protected readonly int $id)
    {
    }
    
    /**
     * Get account information
     */
    public function info(): Account
    {
        return $this->connector->send(new GetHostingAccount($this->id))->dto();
    }
    
    /**
     * Generate a one-time login url
     */
    public function login(): string
    {
        return $this->connector->send(new GetHostingLoginUrl($this->id))->dto();
    }
}
