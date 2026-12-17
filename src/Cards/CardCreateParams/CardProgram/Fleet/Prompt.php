<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet;

use Increase\Cards\CardCreateParams\CardProgram\Fleet\Prompt\Category;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * @phpstan-type PromptShape = array{category: Category|value-of<Category>}
 */
final class Prompt implements BaseModel
{
    /** @use SdkModel<PromptShape> */
    use SdkModel;

    /**
     * The data to prompt for. Each category can only be prompted for once, and only one of `generic_identifier`, `vehicle_identifier`, and `driver_identifier` can be prompted for.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * `new Prompt()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Prompt::with(category: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Prompt)->withCategory(...)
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
     * The data to prompt for. Each category can only be prompted for once, and only one of `generic_identifier`, `vehicle_identifier`, and `driver_identifier` can be prompted for.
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
