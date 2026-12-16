<?php

declare(strict_types=1);

namespace Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails;

use Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa\Fleet;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Fields specific to the `visa` network.
 *
 * @phpstan-import-type FleetShape from \Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails\Visa\Fleet
 *
 * @phpstan-type VisaShape = array{fleet: null|Fleet|FleetShape}
 */
final class Visa implements BaseModel
{
    /** @use SdkModel<VisaShape> */
    use SdkModel;

    /**
     * Fleet and fuel details reported by the merchant once fueling completed, such as the quantity and type of fuel dispensed.
     */
    #[Required]
    public ?Fleet $fleet;

    /**
     * `new Visa()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Visa::with(fleet: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Visa)->withFleet(...)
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
     * @param Fleet|FleetShape|null $fleet
     */
    public static function with(Fleet|array|null $fleet): self
    {
        $self = new self;

        $self['fleet'] = $fleet;

        return $self;
    }

    /**
     * Fleet and fuel details reported by the merchant once fueling completed, such as the quantity and type of fuel dispensed.
     *
     * @param Fleet|FleetShape|null $fleet
     */
    public function withFleet(Fleet|array|null $fleet): self
    {
        $self = clone $this;
        $self['fleet'] = $fleet;

        return $self;
    }
}
