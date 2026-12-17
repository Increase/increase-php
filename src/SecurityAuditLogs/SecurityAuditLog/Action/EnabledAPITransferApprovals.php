<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about an `enabled_api_transfer_approvals` event, present if and only if the category is `enabled_api_transfer_approvals`.
 *
 * @phpstan-type EnabledAPITransferApprovalsShape = array{programID: string}
 */
final class EnabledAPITransferApprovals implements BaseModel
{
    /** @use SdkModel<EnabledAPITransferApprovalsShape> */
    use SdkModel;

    /**
     * The identifier of the Program with updated settings.
     */
    #[Required('program_id')]
    public string $programID;

    /**
     * `new EnabledAPITransferApprovals()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * EnabledAPITransferApprovals::with(programID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new EnabledAPITransferApprovals)->withProgramID(...)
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
    public static function with(string $programID): self
    {
        $self = new self;

        $self['programID'] = $programID;

        return $self;
    }

    /**
     * The identifier of the Program with updated settings.
     */
    public function withProgramID(string $programID): self
    {
        $self = clone $this;
        $self['programID'] = $programID;

        return $self;
    }
}
