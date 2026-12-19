<?php

declare(strict_types=1);

namespace Increase\Entities\Entity\Corporation;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;
use Increase\Entities\Entity\Corporation\LegalIdentifier\Category;

/**
 * The legal identifier of the corporation, like an Employer Identification Number (EIN).
 *
 * @phpstan-type LegalIdentifierShape = array{
 *   category: Category|value-of<Category>, issuedOn: string|null, value: string
 * }
 */
final class LegalIdentifier implements BaseModel
{
    /** @use SdkModel<LegalIdentifierShape> */
    use SdkModel;

    /**
     * The category of the legal identifier.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * The date the legal identifier was issued.
     */
    #[Required('issued_on')]
    public ?string $issuedOn;

    /**
     * The legal identifier itself.
     */
    #[Required]
    public string $value;

    /**
     * `new LegalIdentifier()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LegalIdentifier::with(category: ..., issuedOn: ..., value: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LegalIdentifier)->withCategory(...)->withIssuedOn(...)->withValue(...)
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
    public static function with(
        Category|string $category,
        ?string $issuedOn,
        string $value
    ): self {
        $self = new self;

        $self['category'] = $category;
        $self['issuedOn'] = $issuedOn;
        $self['value'] = $value;

        return $self;
    }

    /**
     * The category of the legal identifier.
     *
     * @param Category|value-of<Category> $category
     */
    public function withCategory(Category|string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * The date the legal identifier was issued.
     */
    public function withIssuedOn(?string $issuedOn): self
    {
        $self = clone $this;
        $self['issuedOn'] = $issuedOn;

        return $self;
    }

    /**
     * The legal identifier itself.
     */
    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }
}
