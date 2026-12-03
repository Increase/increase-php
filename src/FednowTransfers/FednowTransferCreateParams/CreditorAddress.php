<?php

declare(strict_types=1);

namespace Increase\FednowTransfers\FednowTransferCreateParams;

use Increase\Core\Attributes\Optional;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * The creditor's address.
 *
 * @phpstan-type CreditorAddressShape = array{
 *   city: string,
 *   country: string,
 *   postalCode: string,
 *   state: string,
 *   line1?: string|null,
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
    public string $city;

    /**
     * The ISO 3166, Alpha-2 country code.
     *
     * Defaults to `US`.
     */
    #[Required]
    public string $country;

    /**
     * The postal code of the address. For an address in the US, the 5 or 9-digit ZIP code.
     */
    #[Required('postal_code')]
    public string $postalCode;

    /**
     * The state, province, or other subdivision of the address. For an address in the US, the two-letter state code.
     */
    #[Required]
    public string $state;

    /**
     * The first line of the address. This is usually the street number and street.
     */
    #[Optional]
    public ?string $line1;

    /**
     * `new CreditorAddress()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditorAddress::with(city: ..., country: ..., postalCode: ..., state: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditorAddress)
     *   ->withCity(...)
     *   ->withCountry(...)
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
        string $city,
        string $postalCode,
        string $state,
        string $country = 'US',
        ?string $line1 = null,
    ): self {
        $self = new self;

        $self['city'] = $city;
        $self['country'] = $country;
        $self['postalCode'] = $postalCode;
        $self['state'] = $state;

        null !== $line1 && $self['line1'] = $line1;

        return $self;
    }

    /**
     * The city, district, town, or village of the address.
     */
    public function withCity(string $city): self
    {
        $self = clone $this;
        $self['city'] = $city;

        return $self;
    }

    /**
     * The ISO 3166, Alpha-2 country code.
     *
     * Defaults to `US`.
     */
    public function withCountry(string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    /**
     * The postal code of the address. For an address in the US, the 5 or 9-digit ZIP code.
     */
    public function withPostalCode(string $postalCode): self
    {
        $self = clone $this;
        $self['postalCode'] = $postalCode;

        return $self;
    }

    /**
     * The state, province, or other subdivision of the address. For an address in the US, the two-letter state code.
     */
    public function withState(string $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }

    /**
     * The first line of the address. This is usually the street number and street.
     */
    public function withLine1(string $line1): self
    {
        $self = clone $this;
        $self['line1'] = $line1;

        return $self;
    }
}
