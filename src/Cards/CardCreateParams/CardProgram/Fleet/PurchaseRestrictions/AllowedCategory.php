<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions;

use Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedCategory\Category;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * @phpstan-type AllowedCategoryShape = array{
 *   category: Category|value-of<Category>
 * }
 */
final class AllowedCategory implements BaseModel
{
    /** @use SdkModel<AllowedCategoryShape> */
    use SdkModel;

    /**
     * The category that is allowed.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * `new AllowedCategory()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AllowedCategory::with(category: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AllowedCategory)->withCategory(...)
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
     * @param Category|value-of<Category> $category
     */
    public static function with(Category|string $category): self
    {
        $self = new self;

        $self['category'] = $category;

        return $self;
    }

    /**
     * The category that is allowed.
     *
     * @param Category|value-of<Category> $category
     */
    public function withCategory(Category|string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }
}
