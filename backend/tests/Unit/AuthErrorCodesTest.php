<?php

namespace Tests\Unit;

use App\Support\AuthErrorCodes;
use PHPUnit\Framework\TestCase;

final class AuthErrorCodesTest extends TestCase
{
    public function testAuthRemapCodesDoNotCollideWithSdkCatalog(): void
    {
        $this->assertSame(5101, AuthErrorCodes::noCommercialProfile);
        $this->assertSame(5102, AuthErrorCodes::invalidCredentials);
        $this->assertNotSame(3001, AuthErrorCodes::noCommercialProfile);
        $this->assertNotSame(2001, AuthErrorCodes::invalidCredentials);
    }
}