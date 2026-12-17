<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions;

use Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedGasolineGrade\Grade;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * @phpstan-type AllowedGasolineGradeShape = array{grade: Grade|value-of<Grade>}
 */
final class AllowedGasolineGrade implements BaseModel
{
    /** @use SdkModel<AllowedGasolineGradeShape> */
    use SdkModel;

    /**
     * The grade of gasoline that is allowed.
     *
     * @var value-of<Grade> $grade
     */
    #[Required(enum: Grade::class)]
    public string $grade;

    /**
     * `new AllowedGasolineGrade()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AllowedGasolineGrade::with(grade: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AllowedGasolineGrade)->withGrade(...)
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
     * @param Grade|value-of<Grade> $grade
     */
    public static function with(Grade|string $grade): self
    {
        $self = new self;

        $self['grade'] = $grade;

        return $self;
    }

    /**
     * The grade of gasoline that is allowed.
     *
     * @param Grade|value-of<Grade> $grade
     */
    public function withGrade(Grade|string $grade): self
    {
        $self = clone $this;
        $self['grade'] = $grade;

        return $self;
    }
}
