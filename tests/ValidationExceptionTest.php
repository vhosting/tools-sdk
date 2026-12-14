<?php

use Illuminate\Validation\ValidationException;
use Orchestra\Testbench\TestCase;
use Saloon\Exceptions\Request\Statuses\NotFoundException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use VHosting\ToolsSdk\ToolsConnector;

class ValidationExceptionTest extends TestCase
{
    public function test_unprocessable_entity_is_converted_to_validation_exception(): void
    {
        $mock = new MockClient([MockResponse::make([
            'message' => 'The name field is required.',
            'errors' => ['name' => ['The name field is required.']],
        ], 422)]);
        $connector = (new ToolsConnector('test-token'))->withMockClient($mock);

        try {
            $connector->servers();
            $this->fail('ValidationException not thrown');
        } catch (ValidationException $e) {
            $this->assertSame(['name' => ['The name field is required.']], $e->errors());
        }
    }

    public function test_unprocessable_entity_without_errors_uses_message(): void
    {
        $mock = new MockClient([MockResponse::make(['message' => 'Invalid.'], 422)]);
        $connector = (new ToolsConnector('test-token'))->withMockClient($mock);

        try {
            $connector->servers();
            $this->fail('ValidationException not thrown');
        } catch (ValidationException $e) {
            $this->assertSame(['message' => ['Invalid.']], $e->errors());
        }
    }

    public function test_other_errors_keep_default_saloon_exceptions(): void
    {
        $mock = new MockClient([MockResponse::make([], 404)]);
        $connector = (new ToolsConnector('test-token'))->withMockClient($mock);

        $this->expectException(NotFoundException::class);
        $connector->servers();
    }
}
