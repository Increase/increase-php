<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram;

use Increase\Core\Attributes\Optional;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Details for a Commercial Choice Omni card. Required if `program_type` is equal to `commercial_choice_omni`.
 *
 * @phpstan-type CommercialChoiceOmniShape = array{rate?: string|null}
 */
final class CommercialChoiceOmni implements BaseModel
{
    /** @use SdkModel<CommercialChoiceOmniShape> */
    use SdkModel;

    /**
     * The interchange rate for the card as a string containing a decimal number. For example, 2.5% would be represented as "0.025". The rate must be one of the rates set up for your program, and is required if your program has more than one.
     */
    #[Optional]
    public ?string $rate;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $rate = null): self
    {
        $self = new self;

        null !== $rate && $self['rate'] = $rate;

        return $self;
    }

    /**
     * The interchange rate for the card as a string containing a decimal number. For example, 2.5% would be represented as "0.025". The rate must be one of the rates set up for your program, and is required if your program has more than one.
     */
    public function withRate(string $rate): self
    {
        $self = clone $this;
        $self['rate'] = $rate;

        return $self;
    }
}
