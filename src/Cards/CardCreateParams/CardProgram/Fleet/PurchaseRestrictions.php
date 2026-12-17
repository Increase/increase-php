<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet;

use Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedCategory;
use Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedGasolineGrade;
use Increase\Core\Attributes\Optional;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Restricts what the card can be used to purchase at fuel merchants. The restrictions are enforced by terminals that support Visa Fleet chip cards. If not provided, the card is not restricted.
 *
 * @phpstan-import-type AllowedCategoryShape from \Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedCategory
 * @phpstan-import-type AllowedGasolineGradeShape from \Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedGasolineGrade
 *
 * @phpstan-type PurchaseRestrictionsShape = array{
 *   allowedCategories: list<AllowedCategory|AllowedCategoryShape>,
 *   allowedGasolineGrades?: list<AllowedGasolineGrade|AllowedGasolineGradeShape>|null,
 * }
 */
final class PurchaseRestrictions implements BaseModel
{
    /** @use SdkModel<PurchaseRestrictionsShape> */
    use SdkModel;

    /**
     * The categories of products and services the card can be used to purchase. Purchases in every other category are restricted.
     *
     * @var list<AllowedCategory> $allowedCategories
     */
    #[Required('allowed_categories', list: AllowedCategory::class)]
    public array $allowedCategories;

    /**
     * The grades of gasoline the card can be used to purchase. Requires `gasoline` to be an allowed category. If not provided, every grade is allowed.
     *
     * @var list<AllowedGasolineGrade>|null $allowedGasolineGrades
     */
    #[Optional('allowed_gasoline_grades', list: AllowedGasolineGrade::class)]
    public ?array $allowedGasolineGrades;

    /**
     * `new PurchaseRestrictions()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PurchaseRestrictions::with(allowedCategories: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PurchaseRestrictions)->withAllowedCategories(...)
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
     * @param list<AllowedCategory|AllowedCategoryShape> $allowedCategories
     * @param list<AllowedGasolineGrade|AllowedGasolineGradeShape>|null $allowedGasolineGrades
     */
    public static function with(
        array $allowedCategories,
        ?array $allowedGasolineGrades = null
    ): self {
        $self = new self;

        $self['allowedCategories'] = $allowedCategories;

        null !== $allowedGasolineGrades && $self['allowedGasolineGrades'] = $allowedGasolineGrades;

        return $self;
    }

    /**
     * The categories of products and services the card can be used to purchase. Purchases in every other category are restricted.
     *
     * @param list<AllowedCategory|AllowedCategoryShape> $allowedCategories
     */
    public function withAllowedCategories(array $allowedCategories): self
    {
        $self = clone $this;
        $self['allowedCategories'] = $allowedCategories;

        return $self;
    }

    /**
     * The grades of gasoline the card can be used to purchase. Requires `gasoline` to be an allowed category. If not provided, every grade is allowed.
     *
     * @param list<AllowedGasolineGrade|AllowedGasolineGradeShape> $allowedGasolineGrades
     */
    public function withAllowedGasolineGrades(
        array $allowedGasolineGrades
    ): self {
        $self = clone $this;
        $self['allowedGasolineGrades'] = $allowedGasolineGrades;

        return $self;
    }
}
