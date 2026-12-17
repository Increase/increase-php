<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams;

use Increase\Cards\CardCreateParams\CardProgram\CommercialChoiceOmni;
use Increase\Cards\CardCreateParams\CardProgram\Fleet;
use Increase\Cards\CardCreateParams\CardProgram\ProgramType;
use Increase\Core\Attributes\Optional;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Details about the specific type of card program being created.
 *
 * @phpstan-import-type CommercialChoiceOmniShape from \Increase\Cards\CardCreateParams\CardProgram\CommercialChoiceOmni
 * @phpstan-import-type FleetShape from \Increase\Cards\CardCreateParams\CardProgram\Fleet
 *
 * @phpstan-type CardProgramShape = array{
 *   programType: ProgramType|value-of<ProgramType>,
 *   commercialChoiceOmni?: null|CommercialChoiceOmni|CommercialChoiceOmniShape,
 *   fleet?: null|Fleet|FleetShape,
 * }
 */
final class CardProgram implements BaseModel
{
    /** @use SdkModel<CardProgramShape> */
    use SdkModel;

    /**
     * The type of card to create.
     *
     * @var value-of<ProgramType> $programType
     */
    #[Required('program_type', enum: ProgramType::class)]
    public string $programType;

    /**
     * Details for a Commercial Choice Omni card. Required if `program_type` is equal to `commercial_choice_omni`.
     */
    #[Optional('commercial_choice_omni')]
    public ?CommercialChoiceOmni $commercialChoiceOmni;

    /**
     * Details for a fleet card. Required if `program_type` is equal to `fleet`.
     */
    #[Optional]
    public ?Fleet $fleet;

    /**
     * `new CardProgram()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CardProgram::with(programType: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CardProgram)->withProgramType(...)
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
     * @param ProgramType|value-of<ProgramType> $programType
     * @param CommercialChoiceOmni|CommercialChoiceOmniShape|null $commercialChoiceOmni
     * @param Fleet|FleetShape|null $fleet
     */
    public static function with(
        ProgramType|string $programType,
        CommercialChoiceOmni|array|null $commercialChoiceOmni = null,
        Fleet|array|null $fleet = null,
    ): self {
        $self = new self;

        $self['programType'] = $programType;

        null !== $commercialChoiceOmni && $self['commercialChoiceOmni'] = $commercialChoiceOmni;
        null !== $fleet && $self['fleet'] = $fleet;

        return $self;
    }

    /**
     * The type of card to create.
     *
     * @param ProgramType|value-of<ProgramType> $programType
     */
    public function withProgramType(ProgramType|string $programType): self
    {
        $self = clone $this;
        $self['programType'] = $programType;

        return $self;
    }

    /**
     * Details for a Commercial Choice Omni card. Required if `program_type` is equal to `commercial_choice_omni`.
     *
     * @param CommercialChoiceOmni|CommercialChoiceOmniShape $commercialChoiceOmni
     */
    public function withCommercialChoiceOmni(
        CommercialChoiceOmni|array $commercialChoiceOmni
    ): self {
        $self = clone $this;
        $self['commercialChoiceOmni'] = $commercialChoiceOmni;

        return $self;
    }

    /**
     * Details for a fleet card. Required if `program_type` is equal to `fleet`.
     *
     * @param Fleet|FleetShape $fleet
     */
    public function withFleet(Fleet|array $fleet): self
    {
        $self = clone $this;
        $self['fleet'] = $fleet;

        return $self;
    }
}
