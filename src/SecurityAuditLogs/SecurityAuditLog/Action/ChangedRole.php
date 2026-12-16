<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `changed_role` event, present if and only if the category is `changed_role`.
 *
 * @phpstan-type ChangedRoleShape = array{teamMemberEmail: string}
 */
final class ChangedRole implements BaseModel
{
    /** @use SdkModel<ChangedRoleShape> */
    use SdkModel;

    /**
     * The email address of the user with an updated role.
     */
    #[Required('team_member_email')]
    public string $teamMemberEmail;

    /**
     * `new ChangedRole()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ChangedRole::with(teamMemberEmail: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ChangedRole)->withTeamMemberEmail(...)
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
     * The email address of the user with an updated role.
     */
    public function withTeamMemberEmail(string $teamMemberEmail): self
    {
        $self = clone $this;
        $self['teamMemberEmail'] = $teamMemberEmail;

        return $self;
    }
}
