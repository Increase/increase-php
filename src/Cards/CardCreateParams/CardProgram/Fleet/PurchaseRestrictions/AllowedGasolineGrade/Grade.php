<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram\Fleet\PurchaseRestrictions\AllowedGasolineGrade;

/**
 * The grade of gasoline that is allowed.
 */
enum Grade: string
{
    case REGULAR = 'regular';

    case MID_OR_PLUS = 'mid_or_plus';

    case PREMIUM_OR_SUPER = 'premium_or_super';
}
