<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Extra details about a `disabled_api_transfer_approvals` event, present if and only if the category is `disabled_api_transfer_approvals`.
 *
 * @phpstan-type DisabledAPITransferApprovalsShape = array{programID: string}
 */
final class DisabledAPITransferApprovals implements BaseModel
{
    /** @use SdkModel<DisabledAPITransferApprovalsShape> */
    use SdkModel;

    /**
     * The identifier of the Program with updated settings.
     */
    #[Required('program_id')]
    public string $programID;

    /**
     * `new DisabledAPITransferApprovals()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DisabledAPITransferApprovals::with(programID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DisabledAPITransferApprovals)->withProgramID(...)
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
