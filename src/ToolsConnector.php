<?php

namespace VHosting\ToolsSdk;

use Illuminate\Validation\ValidationException;
use Saloon\Contracts\Authenticator;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\HasPagination;
use Saloon\PaginationPlugin\Paginator;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use VHosting\ToolsSdk\Requests\Checks\UpdateChecks;
use VHosting\ToolsSdk\Requests\Hosting\GetHostingAccount;
use VHosting\ToolsSdk\Requests\Servers\GetServers;
use VHosting\ToolsSdk\Requests\Task\CreateTask;
use VHosting\ToolsSdk\Resources\DomainResource;
use VHosting\ToolsSdk\Resources\OqmilterDedicatedResource;
use VHosting\ToolsSdk\Resources\ProxmoxResource;
use VHosting\ToolsSdk\Resources\S3Resource;
use VHosting\ToolsSdk\Resources\WorkflowResource;
use VHosting\ToolsSdk\Types\Enums\TaskPriority;
use VHosting\ToolsSdk\Types\Enums\TaskStatus;
use VHosting\ToolsSdk\Types\Hosting\Account;
use VHosting\ToolsSdk\Types\Server;
use Throwable;

class ToolsConnector extends Connector implements HasPagination
{
    use AcceptsJson;
    use AlwaysThrowOnErrors;
    
    protected static ?string $locale = null;
    
    public function __construct(
        protected readonly string $apiKey,
        protected readonly string $baseUrl = 'https://tools.vhosting-it.com/',
        protected readonly array $guzzleOptions = [],
    ) {
    }
    
    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }
    
    protected function defaultAuth(): ?Authenticator
    {
        return new TokenAuthenticator($this->apiKey);
    }
    
    public static function setLocale(string $locale): void
    {
        self::$locale = $locale;
    }
    
    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'X-Locale' => self::$locale ?? 'en',
        ];
    }
    
    public function defaultConfig(): array
    {
        return $this->guzzleOptions;
    }
    
    public function getRequestException(Response $response, ?Throwable $senderException): ?Throwable
    {
        if ($response->status() === 422) {
            $errors = $response->json('errors');
            
            if (! is_array($errors) || $errors === []) {
                $errors = ['message' => $response->json('message') ?? 'The given data was invalid.'];
            }
            
            return ValidationException::withMessages($errors);
        }
        
        return null;
    }
    
    public function paginate(Request $request): Paginator
    {
        return new LaravelResourcePaginator($this, $request);
    }
    
    public function workflow(): WorkflowResource
    {
        return new WorkflowResource($this);
    }
    
    public function proxmox(): ProxmoxResource
    {
        return new ProxmoxResource($this);
    }
    
    public function s3(int $id): S3Resource
    {
        return new S3Resource($this, $id);
    }
    
    public function domain(): DomainResource
    {
        return new DomainResource($this);
    }
    
    public function oqmilterDedicated(string $domain): OqmilterDedicatedResource
    {
        return new OqmilterDedicatedResource($this, $domain);
    }
    
    public function createTask(
        string $title,
        int $category_id,
        ?string $description = null,
        TaskStatus $status = TaskStatus::Pending,
        TaskPriority $priority = TaskPriority::Medium,
        ?string $expires_at = null,
        array $assignees = [],
    ): void {
        $this->send(new CreateTask(
            title: $title,
            category_id: $category_id,
            description: $description,
            status: $status,
            priority: $priority,
            expires_at: $expires_at,
            assignees: $assignees,
        ));
    }
    
    /**
     * @param int $domainId
     * @param array{id:string,result:int}[] $data
     * @return void
     */
    public function updateChecks(int $domainId, array $data): void
    {
        $this->send(new UpdateChecks($domainId, $data));
    }
    
    /**
     * @return Server[]
     */
    public function servers(): array
    {
        return $this->send(new GetServers())->dto();
    }
    
    public function hostingAccount(int $id): Account
    {
        return $this->send(new GetHostingAccount($id))->dto();
    }
}