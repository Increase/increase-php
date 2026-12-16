<?php

declare(strict_types=1);

namespace Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa;

use Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa\Fleet\FuelType;
use Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa\Fleet\FuelUnitOfMeasure;
use Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa\Fleet\PurchaseType;
use Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa\Fleet\ServiceType;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Fleet and fuel details reported by the merchant once fueling completed, such as the quantity and type of fuel dispensed.
 *
 * @phpstan-type FleetShape = array{
 *   driverOrVehicleIdentifier: string|null,
 *   fuelQuantity: string|null,
 *   fuelType: null|FuelType|value-of<FuelType>,
 *   fuelUnitCostAmount: int|null,
 *   fuelUnitCostCurrency: string|null,
 *   fuelUnitOfMeasure: null|FuelUnitOfMeasure|value-of<FuelUnitOfMeasure>,
 *   grossFuelPriceAmount: int|null,
 *   grossFuelPriceCurrency: string|null,
 *   grossNonFuelPriceAmount: int|null,
 *   grossNonFuelPriceCurrency: string|null,
 *   netNonFuelPriceAmount: int|null,
 *   netNonFuelPriceCurrency: string|null,
 *   odometerReading: int|null,
 *   purchaseType: null|PurchaseType|value-of<PurchaseType>,
 *   serviceType: null|ServiceType|value-of<ServiceType>,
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
     * The quantity of fuel purchased, given as a string containing a decimal number in the indicated unit of measure.
     */
    #[Required('fuel_quantity')]
    public ?string $fuelQuantity;

    /**
     * The type of fuel purchased.
     *
     * @var value-of<FuelType>|null $fuelType
     */
    #[Required('fuel_type', enum: FuelType::class)]
    public ?string $fuelType;

    /**
     * The cost per unit of fuel in minor units.
     */
    #[Required('fuel_unit_cost_amount')]
    public ?int $fuelUnitCostAmount;

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the fuel unit cost.
     */
    #[Required('fuel_unit_cost_currency')]
    public ?string $fuelUnitCostCurrency;

    /**
     * The unit of measure for the fuel quantity.
     *
     * @var value-of<FuelUnitOfMeasure>|null $fuelUnitOfMeasure
     */
    #[Required('fuel_unit_of_measure', enum: FuelUnitOfMeasure::class)]
    public ?string $fuelUnitOfMeasure;

    /**
     * The gross fuel price in minor units.
     */
    #[Required('gross_fuel_price_amount')]
    public ?int $grossFuelPriceAmount;

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the gross fuel price.
     */
    #[Required('gross_fuel_price_currency')]
    public ?string $grossFuelPriceCurrency;

    /**
     * The gross non-fuel price in minor units.
     */
    #[Required('gross_non_fuel_price_amount')]
    public ?int $grossNonFuelPriceAmount;

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the gross non-fuel price.
     */
    #[Required('gross_non_fuel_price_currency')]
    public ?string $grossNonFuelPriceCurrency;

    /**
     * The net non-fuel price in minor units.
     */
    #[Required('net_non_fuel_price_amount')]
    public ?int $netNonFuelPriceAmount;

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the net non-fuel price.
     */
    #[Required('net_non_fuel_price_currency')]
    public ?string $netNonFuelPriceCurrency;

    /**
     * The odometer reading reported by the merchant.
     */
    #[Required('odometer_reading')]
    public ?int $odometerReading;

    /**
     * The type of fleet purchase.
     *
     * @var value-of<PurchaseType>|null $purchaseType
     */
    #[Required('purchase_type', enum: PurchaseType::class)]
    public ?string $purchaseType;

    /**
     * The type of service provided.
     *
     * @var value-of<ServiceType>|null $serviceType
     */
    #[Required('service_type', enum: ServiceType::class)]
    public ?string $serviceType;

    /**
     * `new Fleet()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Fleet::with(
     *   driverOrVehicleIdentifier: ...,
     *   fuelQuantity: ...,
     *   fuelType: ...,
     *   fuelUnitCostAmount: ...,
     *   fuelUnitCostCurrency: ...,
     *   fuelUnitOfMeasure: ...,
     *   grossFuelPriceAmount: ...,
     *   grossFuelPriceCurrency: ...,
     *   grossNonFuelPriceAmount: ...,
     *   grossNonFuelPriceCurrency: ...,
     *   netNonFuelPriceAmount: ...,
     *   netNonFuelPriceCurrency: ...,
     *   odometerReading: ...,
     *   purchaseType: ...,
     *   serviceType: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Fleet)
     *   ->withDriverOrVehicleIdentifier(...)
     *   ->withFuelQuantity(...)
     *   ->withFuelType(...)
     *   ->withFuelUnitCostAmount(...)
     *   ->withFuelUnitCostCurrency(...)
     *   ->withFuelUnitOfMeasure(...)
     *   ->withGrossFuelPriceAmount(...)
     *   ->withGrossFuelPriceCurrency(...)
     *   ->withGrossNonFuelPriceAmount(...)
     *   ->withGrossNonFuelPriceCurrency(...)
     *   ->withNetNonFuelPriceAmount(...)
     *   ->withNetNonFuelPriceCurrency(...)
     *   ->withOdometerReading(...)
     *   ->withPurchaseType(...)
     *   ->withServiceType(...)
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
     * @param FuelType|value-of<FuelType>|null $fuelType
     * @param FuelUnitOfMeasure|value-of<FuelUnitOfMeasure>|null $fuelUnitOfMeasure
     * @param PurchaseType|value-of<PurchaseType>|null $purchaseType
     * @param ServiceType|value-of<ServiceType>|null $serviceType
     */
    public static function with(
        ?string $driverOrVehicleIdentifier,
        ?string $fuelQuantity,
        FuelType|string|null $fuelType,
        ?int $fuelUnitCostAmount,
        ?string $fuelUnitCostCurrency,
        FuelUnitOfMeasure|string|null $fuelUnitOfMeasure,
        ?int $grossFuelPriceAmount,
        ?string $grossFuelPriceCurrency,
        ?int $grossNonFuelPriceAmount,
        ?string $grossNonFuelPriceCurrency,
        ?int $netNonFuelPriceAmount,
        ?string $netNonFuelPriceCurrency,
        ?int $odometerReading,
        PurchaseType|string|null $purchaseType,
        ServiceType|string|null $serviceType,
    ): self {
        $self = new self;

        $self['driverOrVehicleIdentifier'] = $driverOrVehicleIdentifier;
        $self['fuelQuantity'] = $fuelQuantity;
        $self['fuelType'] = $fuelType;
        $self['fuelUnitCostAmount'] = $fuelUnitCostAmount;
        $self['fuelUnitCostCurrency'] = $fuelUnitCostCurrency;
        $self['fuelUnitOfMeasure'] = $fuelUnitOfMeasure;
        $self['grossFuelPriceAmount'] = $grossFuelPriceAmount;
        $self['grossFuelPriceCurrency'] = $grossFuelPriceCurrency;
        $self['grossNonFuelPriceAmount'] = $grossNonFuelPriceAmount;
        $self['grossNonFuelPriceCurrency'] = $grossNonFuelPriceCurrency;
        $self['netNonFuelPriceAmount'] = $netNonFuelPriceAmount;
        $self['netNonFuelPriceCurrency'] = $netNonFuelPriceCurrency;
        $self['odometerReading'] = $odometerReading;
        $self['purchaseType'] = $purchaseType;
        $self['serviceType'] = $serviceType;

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
     * The quantity of fuel purchased, given as a string containing a decimal number in the indicated unit of measure.
     */
    public function withFuelQuantity(?string $fuelQuantity): self
    {
        $self = clone $this;
        $self['fuelQuantity'] = $fuelQuantity;

        return $self;
    }

    /**
     * The type of fuel purchased.
     *
     * @param FuelType|value-of<FuelType>|null $fuelType
     */
    public function withFuelType(FuelType|string|null $fuelType): self
    {
        $self = clone $this;
        $self['fuelType'] = $fuelType;

        return $self;
    }

    /**
     * The cost per unit of fuel in minor units.
     */
    public function withFuelUnitCostAmount(?int $fuelUnitCostAmount): self
    {
        $self = clone $this;
        $self['fuelUnitCostAmount'] = $fuelUnitCostAmount;

        return $self;
    }

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the fuel unit cost.
     */
    public function withFuelUnitCostCurrency(
        ?string $fuelUnitCostCurrency
    ): self {
        $self = clone $this;
        $self['fuelUnitCostCurrency'] = $fuelUnitCostCurrency;

        return $self;
    }

    /**
     * The unit of measure for the fuel quantity.
     *
     * @param FuelUnitOfMeasure|value-of<FuelUnitOfMeasure>|null $fuelUnitOfMeasure
     */
    public function withFuelUnitOfMeasure(
        FuelUnitOfMeasure|string|null $fuelUnitOfMeasure
    ): self {
        $self = clone $this;
        $self['fuelUnitOfMeasure'] = $fuelUnitOfMeasure;

        return $self;
    }

    /**
     * The gross fuel price in minor units.
     */
    public function withGrossFuelPriceAmount(?int $grossFuelPriceAmount): self
    {
        $self = clone $this;
        $self['grossFuelPriceAmount'] = $grossFuelPriceAmount;

        return $self;
    }

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the gross fuel price.
     */
    public function withGrossFuelPriceCurrency(
        ?string $grossFuelPriceCurrency
    ): self {
        $self = clone $this;
        $self['grossFuelPriceCurrency'] = $grossFuelPriceCurrency;

        return $self;
    }

    /**
     * The gross non-fuel price in minor units.
     */
    public function withGrossNonFuelPriceAmount(
        ?int $grossNonFuelPriceAmount
    ): self {
        $self = clone $this;
        $self['grossNonFuelPriceAmount'] = $grossNonFuelPriceAmount;

        return $self;
    }

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the gross non-fuel price.
     */
    public function withGrossNonFuelPriceCurrency(
        ?string $grossNonFuelPriceCurrency
    ): self {
        $self = clone $this;
        $self['grossNonFuelPriceCurrency'] = $grossNonFuelPriceCurrency;

        return $self;
    }

    /**
     * The net non-fuel price in minor units.
     */
    public function withNetNonFuelPriceAmount(?int $netNonFuelPriceAmount): self
    {
        $self = clone $this;
        $self['netNonFuelPriceAmount'] = $netNonFuelPriceAmount;

        return $self;
    }

    /**
     * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the net non-fuel price.
     */
    public function withNetNonFuelPriceCurrency(
        ?string $netNonFuelPriceCurrency
    ): self {
        $self = clone $this;
        $self['netNonFuelPriceCurrency'] = $netNonFuelPriceCurrency;

        return $self;
    }

    /**
     * The odometer reading reported by the merchant.
     */
    public function withOdometerReading(?int $odometerReading): self
    {
        $self = clone $this;
        $self['odometerReading'] = $odometerReading;

        return $self;
    }

    /**
     * The type of fleet purchase.
     *
     * @param PurchaseType|value-of<PurchaseType>|null $purchaseType
     */
    public function withPurchaseType(
        PurchaseType|string|null $purchaseType
    ): self {
        $self = clone $this;
        $self['purchaseType'] = $purchaseType;

        return $self;
    }

    /**
     * The type of service provided.
     *
     * @param ServiceType|value-of<ServiceType>|null $serviceType
     */
    public function withServiceType(ServiceType|string|null $serviceType): self
    {
        $self = clone $this;
        $self['serviceType'] = $serviceType;

        return $self;
    }
}
