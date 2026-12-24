<?php

declare(strict_types=1);

namespace Increase\Transactions\Transaction\Source;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * An UK Faster Payment System Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `uk_faster_payment_system_transfer_return`. A UK Faster Payment System Transfer Return is created when a UK Faster Payment System Transfer sent from Increase is returned by the recipient's bank after it was accepted.
 *
 * @phpstan-type UkFasterPaymentSystemTransferReturnShape = array{
 *   returnedAt: \DateTimeInterface, settlementAmount: int
 * }
 */
final class UkFasterPaymentSystemTransferReturn implements BaseModel
{
    /** @use SdkModel<UkFasterPaymentSystemTransferReturnShape> */
    use SdkModel;

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the recipient's bank returned the transfer.
     */
    #[Required('returned_at')]
    public \DateTimeInterface $returnedAt;

    /**
     * The returned amount in USD cents.
     */
    #[Required('settlement_amount')]
    public int $settlementAmount;

    /**
     * `new UkFasterPaymentSystemTransferReturn()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UkFasterPaymentSystemTransferReturn::with(
     *   returnedAt: ..., settlementAmount: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UkFasterPaymentSystemTransferReturn)
     *   ->withReturnedAt(...)
     *   ->withSettlementAmount(...)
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
    public static function with(
        \DateTimeInterface $returnedAt,
        int $settlementAmount
    ): self {
        $self = new self;

        $self['returnedAt'] = $returnedAt;
        $self['settlementAmount'] = $settlementAmount;

        return $self;
    }

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the recipient's bank returned the transfer.
     */
    public function withReturnedAt(\DateTimeInterface $returnedAt): self
    {
        $self = clone $this;
        $self['returnedAt'] = $returnedAt;

        return $self;
    }

    /**
     * The returned amount in USD cents.
     */
    public function withSettlementAmount(int $settlementAmount): self
    {
        $self = clone $this;
        $self['settlementAmount'] = $settlementAmount;

        return $self;
    }
}
