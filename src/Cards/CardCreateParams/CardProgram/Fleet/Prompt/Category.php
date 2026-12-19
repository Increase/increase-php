<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet\Prompt;

/**
 * The data to prompt for. Each category can only be prompted for once, and only one of `generic_identifier`, `vehicle_identifier`, and `driver_identifier` can be prompted for.
 */
enum Category: string
{
    case GENERIC_IDENTIFIER = 'generic_identifier';

    case VEHICLE_IDENTIFIER = 'vehicle_identifier';

    case DRIVER_IDENTIFIER = 'driver_identifier';

    case ODOMETER_READING = 'odometer_reading';

    case TRAILER_NUMBER = 'trailer_number';

    case EMPLOYEE_NUMBER = 'employee_number';

    case WORK_ORDER_OR_PURCHASE_ORDER_NUMBER = 'work_order_or_purchase_order_number';
}
