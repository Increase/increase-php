<?php

declare(strict_types=1);

namespace Increase\Accounts\Account;

use Increase\Accounts\Account\Restrictions\Category;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Restrictions on money movement for the Account.
 *
 * @phpstan-type RestrictionsShape = array{
 *   category: Category|value-of<Category>, restrictedAt: \DateTimeInterface
 * }
 */
final class Restrictions implements BaseModel
{
    /** @use SdkModel<RestrictionsShape> */
    use SdkModel;

    /**
     * The kind of money movement restricted.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) time at which the restriction was put in place.
     */
    #[Required('restricted_at')]
    public \DateTimeInterface $restrictedAt;

    /**
     * `new Restrictions()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Restrictions::with(category: ..., restrictedAt: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Restrictions)->withCategory(...)->withRestrictedAt(...)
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
        \DateTimeInterface $restrictedAt
    ): self {
        $self = new self;

        $self['category'] = $category;
        $self['restrictedAt'] = $restrictedAt;

        return $self;
    }

    /**
     * The kind of money movement restricted.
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
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) time at which the restriction was put in place.
     */
    public function withRestrictedAt(\DateTimeInterface $restrictedAt): self
    {
        $self = clone $this;
        $self['restrictedAt'] = $restrictedAt;

        return $self;
    }
}
