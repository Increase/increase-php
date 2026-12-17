<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `created_group` event, present if and only if the category is `created_group`.
 *
 * @phpstan-type CreatedGroupShape = array<string,mixed>
 */
final class CreatedGroup implements BaseModel
{
    /** @use SdkModel<CreatedGroupShape> */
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
