<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `changed_password` event, present if and only if the category is `changed_password`.
 *
 * @phpstan-type ChangedPasswordShape = array<string,mixed>
 */
final class ChangedPassword implements BaseModel
{
    /** @use SdkModel<ChangedPasswordShape> */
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
