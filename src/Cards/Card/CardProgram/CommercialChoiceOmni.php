<?php

declare(strict_types=1);

namespace Increase\Cards\Card\CardProgram;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Details for a Commercial Choice Omni card. Present if and only if `program_type` is equal to `commercial_choice_omni`.
 *
 * @phpstan-type CommercialChoiceOmniShape = array{rate: string|null}
 */
final class CommercialChoiceOmni implements BaseModel
{
    /** @use SdkModel<CommercialChoiceOmniShape> */
    use SdkModel;

    /**
     * The interchange rate for the card as a string containing a decimal number. For example, 2.5% would be represented as "0.025".
     */
    #[Required]
    public ?string $rate;

    /**
     * `new CommercialChoiceOmni()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CommercialChoiceOmni::with(rate: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CommercialChoiceOmni)->withRate(...)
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
    public static function with(?string $rate): self
    {
        $self = new self;

        $self['rate'] = $rate;

        return $self;
    }

    /**
     * The interchange rate for the card as a string containing a decimal number. For example, 2.5% would be represented as "0.025".
     */
    public function withRate(?string $rate): self
    {
        $self = clone $this;
        $self['rate'] = $rate;

        return $self;
    }
}
