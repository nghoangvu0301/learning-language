<?php

namespace Tests\Unit\Helpers;

use App\Services\Shared\GuestKeyService;
use PHPUnit\Framework\TestCase;
use Illuminate\Http\Request;

class GuestKeyServiceTest extends TestCase
{
    private GuestKeyService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GuestKeyService();
    }

    public function test_get_guest_key_returns_existing_cookie(): void
    {
        $request = new Request();
        $request->cookies->set('exercise_guest_key', 'existing-key-123');

        $key = $this->service->getGuestKey($request);
        $this->assertSame('existing-key-123', $key);
    }

    public function test_get_guest_key_returns_new_uuid_when_no_cookie(): void
    {
        $request = new Request();

        $key = $this->service->getGuestKey($request);
        $this->assertIsString($key);
        $this->assertGreaterThan(20, strlen($key)); // UUID is 36 chars
    }

    public function test_get_guest_key_generates_different_uuids(): void
    {
        $key1 = $this->service->getGuestKey(new Request());
        $key2 = $this->service->getGuestKey(new Request());

        $this->assertNotSame($key1, $key2);
    }
}