<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about an `authorized_oauth_application` event, present if and only if the category is `authorized_oauth_application`.
 *
 * @phpstan-type AuthorizedOAuthApplicationShape = array<string,mixed>
 */
final class AuthorizedOAuthApplication implements BaseModel
{
    /** @use SdkModel<AuthorizedOAuthApplicationShape> */
    use SdkModel;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }
}
