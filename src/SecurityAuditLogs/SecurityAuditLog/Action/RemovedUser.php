<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `removed_user` event, present if and only if the category is `removed_user`.
 *
 * @phpstan-type RemovedUserShape = array{teamMemberEmail: string}
 */
final class RemovedUser implements BaseModel
{
    /** @use SdkModel<RemovedUserShape> */
    use SdkModel;

    /**
     * The email address of the user removed from the group.
     */
    #[Required('team_member_email')]
    public string $teamMemberEmail;

    /**
     * `new RemovedUser()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * RemovedUser::with(teamMemberEmail: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new RemovedUser)->withTeamMemberEmail(...)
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
    public static function with(string $teamMemberEmail): self
    {
        $self = new self;

        $self['teamMemberEmail'] = $teamMemberEmail;

        return $self;
    }

    /**
     * The email address of the user removed from the group.
     */
    public function withTeamMemberEmail(string $teamMemberEmail): self
    {
        $self = clone $this;
        $self['teamMemberEmail'] = $teamMemberEmail;

        return $self;
    }
}
