<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about an `updated_production_api_key_allowed_ip_addresses` event, present if and only if the category is `updated_production_api_key_allowed_ip_addresses`.
 *
 * @phpstan-type UpdatedProductionAPIKeyAllowedIPAddressesShape = array<string,mixed>
 */
final class UpdatedProductionAPIKeyAllowedIPAddresses implements BaseModel
{
    /** @use SdkModel<UpdatedProductionAPIKeyAllowedIPAddressesShape> */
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
