<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `transferred_group_ownership` event, present if and only if the category is `transferred_group_ownership`.
 *
 * @phpstan-type TransferredGroupOwnershipShape = array{teamMemberEmail: string}
 */
final class TransferredGroupOwnership implements BaseModel
{
    /** @use SdkModel<TransferredGroupOwnershipShape> */
    use SdkModel;

    /**
     * The email address of the new owner.
     */
    #[Required('team_member_email')]
    public string $teamMemberEmail;

    /**
     * `new TransferredGroupOwnership()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TransferredGroupOwnership::with(teamMemberEmail: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TransferredGroupOwnership)->withTeamMemberEmail(...)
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
     * The email address of the new owner.
     */
    public function withTeamMemberEmail(string $teamMemberEmail): self
    {
        $self = clone $this;
        $self['teamMemberEmail'] = $teamMemberEmail;

        return $self;
    }
}
