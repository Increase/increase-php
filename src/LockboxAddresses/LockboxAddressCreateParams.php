<?php

declare(strict_types=1);

namespace Increase\LockboxAddresses;

use Increase\Core\Attributes\Optional;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Concerns\SdkParams;
use Increase\Core\Contracts\BaseModel;
use Increase\LockboxAddresses\LockboxAddressCreateParams\State;

/**
 * The Lockbox Address starts with a `pending` status and a null `address`. Shortly after creation, Increase generates the mailing address and the status becomes `active`. You can only create Lockbox Recipients for an `active` Lockbox Address.
 *
 * @see Increase\Services\LockboxAddressesService::create()
 *
 * @phpstan-type LockboxAddressCreateParamsShape = array{
 *   description?: string|null, state?: null|State|value-of<State>
 * }
 */
final class LockboxAddressCreateParams implements BaseModel
{
    /** @use SdkModel<LockboxAddressCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The description you choose for the Lockbox Address.
     */
    #[Optional]
    public ?string $description;

    /**
     * The two-letter United States Postal Service (USPS) abbreviation for the state the Lockbox Address should be located in.
     *
     * Defaults to `TX`.
     *
     * @var value-of<State>|null $state
     */
    #[Optional(enum: State::class)]
    public ?string $state;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param State|value-of<State>|null $state
     */
    public static function with(
        ?string $description = null,
        State|string|null $state = null
    ): self {
        $self = new self;

        null !== $description && $self['description'] = $description;
        null !== $state && $self['state'] = $state;

        return $self;
    }

    /**
     * The description you choose for the Lockbox Address.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The two-letter United States Postal Service (USPS) abbreviation for the state the Lockbox Address should be located in.
     *
     * Defaults to `TX`.
     *
     * @param State|value-of<State> $state
     */
    public function withState(State|string $state): self
    {
        $self = clone $this;
        $self['state'] = $state;

        return $self;
    }
}
