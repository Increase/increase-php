<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `created_oauth_connection` event, present if and only if the category is `created_oauth_connection`.
 *
 * @phpstan-type CreatedOAuthConnectionShape = array<string,mixed>
 */
final class CreatedOAuthConnection implements BaseModel
{
    /** @use SdkModel<CreatedOAuthConnectionShape> */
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
