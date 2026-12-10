<?php

declare(strict_types=1);

namespace Increase\CheckTransfers\CheckTransfer;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * If the check cannot be delivered and is returned to an Increase-managed return address, this will contain additional details.
 *
 * @phpstan-type ReturnedToSenderShape = array{scanFileID: string}
 */
final class ReturnedToSender implements BaseModel
{
    /** @use SdkModel<ReturnedToSenderShape> */
    use SdkModel;

    /**
     * A scan of the returned check and its envelope. Occasionally, this will include information related to a forwarding address or alternate instructions to process the payment.
     */
    #[Required('scan_file_id')]
    public string $scanFileID;

    /**
     * `new ReturnedToSender()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ReturnedToSender::with(scanFileID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ReturnedToSender)->withScanFileID(...)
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
    public static function with(string $scanFileID): self
    {
        $self = new self;

        $self['scanFileID'] = $scanFileID;

        return $self;
    }

    /**
     * A scan of the returned check and its envelope. Occasionally, this will include information related to a forwarding address or alternate instructions to process the payment.
     */
    public function withScanFileID(string $scanFileID): self
    {
        $self = clone $this;
        $self['scanFileID'] = $scanFileID;

        return $self;
    }
}
