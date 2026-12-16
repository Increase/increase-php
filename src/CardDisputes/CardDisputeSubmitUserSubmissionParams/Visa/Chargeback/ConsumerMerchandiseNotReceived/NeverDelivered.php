<?php

declare(strict_types=1);

namespace Increase\CardDisputes\CardDisputeSubmitUserSubmissionParams\Visa\Chargeback\ConsumerMerchandiseNotReceived;

use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Never delivered. Required if and only if `delivery_issue` is `never_delivered`.
 *
 * @phpstan-type NeverDeliveredShape = array<string,mixed>
 */
final class NeverDelivered implements BaseModel
{
    /** @use SdkModel<NeverDeliveredShape> */
    use SdkModel;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }
}
