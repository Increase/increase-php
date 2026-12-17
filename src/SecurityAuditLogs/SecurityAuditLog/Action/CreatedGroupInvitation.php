<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `created_group_invitation` event, present if and only if the category is `created_group_invitation`.
 *
 * @phpstan-type CreatedGroupInvitationShape = array<string,mixed>
 */
final class CreatedGroupInvitation implements BaseModel
{
    /** @use SdkModel<CreatedGroupInvitationShape> */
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
