<?php

declare(strict_types=1);

namespace Increase\Cards\Card;

use Increase\Cards\Card\CardProgram\CommercialChoiceOmni;
use Increase\Cards\Card\CardProgram\Fleet;
use Increase\Cards\Card\CardProgram\ProgramType;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Details about the specific type of card program the Card was created with.
 *
 * @phpstan-import-type CommercialChoiceOmniShape from \Increase\Cards\Card\CardProgram\CommercialChoiceOmni
 * @phpstan-import-type FleetShape from \Increase\Cards\Card\CardProgram\Fleet
 *
 * @phpstan-type CardProgramShape = array{
 *   commercialChoiceOmni: null|CommercialChoiceOmni|CommercialChoiceOmniShape,
 *   fleet: null|Fleet|FleetShape,
 *   programType: ProgramType|value-of<ProgramType>,
 * }
 */
final class CardProgram implements BaseModel
{
    /** @use SdkModel<CardProgramShape> */
    use SdkModel;

    /**
     * Details for a Commercial Choice Omni card. Present if and only if `program_type` is equal to `commercial_choice_omni`.
     */
    #[Required('commercial_choice_omni')]
    public ?CommercialChoiceOmni $commercialChoiceOmni;

    /**
     * Details for a fleet card. Present if and only if `program_type` is equal to `fleet`.
     */
    #[Required]
    public ?Fleet $fleet;

    /**
     * The type of card.
     *
     * @var value-of<ProgramType> $programType
     */
    #[Required('program_type', enum: ProgramType::class)]
    public string $programType;

    /**
     * `new CardProgram()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CardProgram::with(commercialChoiceOmni: ..., fleet: ..., programType: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CardProgram)
     *   ->withCommercialChoiceOmni(...)
     *   ->withFleet(...)
     *   ->withProgramType(...)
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
     * @param CommercialChoiceOmni|CommercialChoiceOmniShape|null $commercialChoiceOmni
     * @param Fleet|FleetShape|null $fleet
     * @param ProgramType|value-of<ProgramType> $programType
     */
    public static function with(
        CommercialChoiceOmni|array|null $commercialChoiceOmni,
        Fleet|array|null $fleet,
        ProgramType|string $programType,
    ): self {
        $self = new self;

        $self['commercialChoiceOmni'] = $commercialChoiceOmni;
        $self['fleet'] = $fleet;
        $self['programType'] = $programType;

        return $self;
    }

    /**
     * Details for a Commercial Choice Omni card. Present if and only if `program_type` is equal to `commercial_choice_omni`.
     *
     * @param CommercialChoiceOmni|CommercialChoiceOmniShape|null $commercialChoiceOmni
     */
    public function withCommercialChoiceOmni(
        CommercialChoiceOmni|array|null $commercialChoiceOmni
    ): self {
        $self = clone $this;
        $self['commercialChoiceOmni'] = $commercialChoiceOmni;

        return $self;
    }

    /**
     * Details for a fleet card. Present if and only if `program_type` is equal to `fleet`.
     *
     * @param Fleet|FleetShape|null $fleet
     */
    public function withFleet(Fleet|array|null $fleet): self
    {
        $self = clone $this;
        $self['fleet'] = $fleet;

        return $self;
    }

    /**
     * The type of card.
     *
     * @param ProgramType|value-of<ProgramType> $programType
     */
    public function withProgramType(ProgramType|string $programType): self
    {
        $self = clone $this;
        $self['programType'] = $programType;

        return $self;
    }
}
