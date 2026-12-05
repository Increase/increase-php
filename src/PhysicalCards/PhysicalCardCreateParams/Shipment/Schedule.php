<?php

declare(strict_types=1);

namespace Increase\PhysicalCards\PhysicalCardCreateParams\Shipment;

/**
 * When this physical card should be produced by the card printer. The default timeline is the day after the card printer receives the order for `usps` cards, and the same day for all other shipping methods. To use faster production methods, please reach out to [support@increase.com](mailto:support@increase.com).
 */
enum Schedule: string
{
    case NEXT_DAY = 'next_day';

    case SAME_DAY = 'same_day';
}
