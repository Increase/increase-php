<?php

declare(strict_types=1);

namespace Increase\FednowTransfers\FednowTransfer;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * The creditor's address.
 *
 * @phpstan-type CreditorAddressShape = array{
 *   city: string|null,
 *   country: string|null,
 *   line1: string|null,
 *   postalCode: string|null,
 *   state: string|null,
 * }
 */
final class CreditorAddress implements BaseModel
{
    /** @use SdkModel<CreditorAddressShape> */
    use SdkModel;

    /**
     * The city, district, town, or village of the address.
     */
    #[Required]
    public ?string $city;

    /**
     * The ISO 3166, Alpha-2 country code.
     */
    #[Required]
    public ?string $country;

    /**
     * The first line of the address.
     */
    #[Required]
    public ?string $line1;

    /**
     * The postal code of the address.
     */
    #[Required('postal_code')]
    public ?string $postalCode;

    /**
     * The state, province, or other subdivision of the address.
     */
    #[Required]
    public ?string $state;

    /**
     * `new CreditorAddress()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditorAddress::with(
     *   city: ..., country: ..., line1: ..., postalCode: ..., state: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditorAddress)
     *   ->withCity(...)
     *   ->withCountry(...)
     *   ->withLine1(...)
     *   ->withPostalCode(...)
     *   ->withState(...)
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
     */
    public static function with(
        ?string $city,
        ?string $country,
        ?string $line1,
        ?string $postalCode,
        ?string $state,
    ): self {
        $self = new self;

        $self['city'] = $city;
        $self['country'] = $country;
        $self['line1'] = $line1;
        $self['postalCode'] = $postalCode;
        $self['state'] = $state;

        return $self;
    }

    /**
     * The city, district, town, or village of the address.
     */
    public function withCity(?string $city): self
    {
        $self = clone $this;
        $self['city'] = $city;

        return $self;
    }

    /**
     * The ISO 3166, Alpha-2 country code.
     */
    public function withCountry(?string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    /**
     * The first line of the address.
     */
    public function withLine1(?string $line1): self
    {
        $self = clone $this;
        $self['line1'] = $line1;

        return $self;
    }

    /**
     * The postal code of the address.
     */
    public function withPostalCode(?string $postalCode): self
    {
        $self = clone $this;
        $self['postalCode'] = $postalCode;

        return $self;
    }

    /**
     * The state, province, or other subdivision of the address.
     */
    public function withState(?string $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }
}
