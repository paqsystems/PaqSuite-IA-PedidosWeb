<?php

namespace App\Support;

final class AuthErrorCodes
{
    /** Host remap (SPEC-101-27 A0): evita colisión con PaqSuiteEnvelopeCatalog (2001 ≠ credenciales SDK). */
    public const invalidCredentials = 5102;

    public const unauthenticated = 2002;

    public const noPermission = 3002;

    /** Host remap (SPEC-101-27 A0): evita colisión con 3001 unauthenticated del SDK. */
    public const noCommercialProfile = 5101;

    public const tenantInvalid = 1001;

    public const validationFailed = 1002;

    public const invalidCurrentPassword = 2003;

    public const newPasswordSameAsCurrent = 2004;

    public const accountDisabled = 2005;

    public const passwordResetTokenInvalidOrExpired = 2006;

    public const notFound = 4000;
}
