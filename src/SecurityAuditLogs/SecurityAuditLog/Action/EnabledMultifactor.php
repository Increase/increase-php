<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about an `enabled_multifactor` event, present if and only if the category is `enabled_multifactor`.
 *
 * @phpstan-type EnabledMultifactorShape = array<string,mixed>
 */
final class EnabledMultifactor implements BaseModel
{
    /** @use SdkModel<EnabledMultifactorShape> */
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
