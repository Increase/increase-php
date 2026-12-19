<?php

declare(strict_types=1);

namespace Increase\PendingTransactions\PendingTransaction\Source\CardAuthorization\NetworkDetails\Visa;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;
use Increase\PendingTransactions\PendingTransaction\Source\CardAuthorization\NetworkDetails\Visa\Fleet\NonFuelProductCode;

/**
 * Fleet details reported by the merchant with the authorization request. The quantity and type of fuel are not known until fueling completes and are reported on the Card Fuel Confirmation and Card Settlement.
 *
 * @phpstan-type FleetShape = array{
 *   driverOrVehicleIdentifier: string|null,
 *   nonFuelProductCodes: list<NonFuelProductCode|value-of<NonFuelProductCode>>|null,
 *   odometerReading: int|null,
 * }
 */
final class Fleet implements BaseModel
{
    /** @use SdkModel<FleetShape> */
    use SdkModel;

    /**
     * The driver or vehicle identifier entered at the terminal.
     */
    #[Required('driver_or_vehicle_identifier')]
    public ?string $driverOrVehicleIdentifier;

    /**
     * The non-fuel products and services in the purchase, as reported by the merchant.
     *
     * @var list<value-of<NonFuelProductCode>>|null $nonFuelProductCodes
     */
    #[Required('non_fuel_product_codes', list: NonFuelProductCode::class)]
    public ?array $nonFuelProductCodes;

    /**
     * The odometer reading entered at the terminal.
     */
    #[Required('odometer_reading')]
    public ?int $odometerReading;

    /**
     * `new Fleet()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Fleet::with(
     *   driverOrVehicleIdentifier: ..., nonFuelProductCodes: ..., odometerReading: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Fleet)
     *   ->withDriverOrVehicleIdentifier(...)
     *   ->withNonFuelProductCodes(...)
     *   ->withOdometerReading(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<NonFuelProductCode|value-of<NonFuelProductCode>>|null $nonFuelProductCodes
     */
    public static function with(
        ?string $driverOrVehicleIdentifier,
        ?array $nonFuelProductCodes,
        ?int $odometerReading,
    ): self {
        $self = new self;

        $self['driverOrVehicleIdentifier'] = $driverOrVehicleIdentifier;
        $self['nonFuelProductCodes'] = $nonFuelProductCodes;
        $self['odometerReading'] = $odometerReading;

        return $self;
    }

    /**
     * The driver or vehicle identifier entered at the terminal.
     */
    public function withDriverOrVehicleIdentifier(
        ?string $driverOrVehicleIdentifier
    ): self {
        $self = clone $this;
        $self['driverOrVehicleIdentifier'] = $driverOrVehicleIdentifier;

        return $self;
    }

    /**
     * The non-fuel products and services in the purchase, as reported by the merchant.
     *
     * @param list<NonFuelProductCode|value-of<NonFuelProductCode>>|null $nonFuelProductCodes
     */
    public function withNonFuelProductCodes(?array $nonFuelProductCodes): self
    {
        $self = clone $this;
        $self['nonFuelProductCodes'] = $nonFuelProductCodes;

        return $self;
    }

    /**
     * The odometer reading entered at the terminal.
     */
    public function withOdometerReading(?int $odometerReading): self
    {
        $self = clone $this;
        $self['odometerReading'] = $odometerReading;

        return $self;
    }
}
