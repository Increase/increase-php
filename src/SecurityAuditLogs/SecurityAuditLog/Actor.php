<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;
use Increase\SecurityAuditLogs\SecurityAuditLog\Actor\Category;
use Increase\SecurityAuditLogs\SecurityAuditLog\Actor\User;

/**
 * The user or process performing the action.
 *
 * @phpstan-import-type UserShape from \Increase\SecurityAuditLogs\SecurityAuditLog\Actor\User
 *
 * @phpstan-type ActorShape = array{
 *   category: Category|value-of<Category>, user: null|User|UserShape
 * }
 */
final class Actor implements BaseModel
{
    /** @use SdkModel<ActorShape> */
    use SdkModel;

    /**
     * The only presently supported value is `user`. Your code should handle potential future types of actors.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * Details about the user actor, present if and only if the category is `user`.
     */
    #[Required]
    public ?User $user;

    /**
     * `new Actor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Actor::with(category: ..., user: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Actor)->withCategory(...)->withUser(...)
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
     * @param User|UserShape|null $user
     */
    public static function with(
        Category|string $category,
        User|array|null $user
    ): self {
        $self = new self;

        $self['category'] = $category;
        $self['user'] = $user;

        return $self;
    }

    /**
     * The only presently supported value is `user`. Your code should handle potential future types of actors.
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
     * Details about the user actor, present if and only if the category is `user`.
     *
     * @param User|UserShape|null $user
     */
    public function withUser(User|array|null $user): self
    {
        $self = clone $this;
        $self['user'] = $user;

        return $self;
    }
}
