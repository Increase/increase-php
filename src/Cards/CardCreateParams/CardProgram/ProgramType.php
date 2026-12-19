<?php

declare(strict_types=1);

namespace Increase\Cards\CardCreateParams\CardProgram;

/**
 * The type of card to create.
 */
enum ProgramType: string
{
    case CORPORATE_CREDIT = 'corporate_credit';

    case CORPORATE_PREPAID = 'corporate_prepaid';

    case BUSINESS_CREDIT = 'business_credit';

    case BUSINESS_DEBIT = 'business_debit';

    case CONSUMER_CREDIT = 'consumer_credit';

    case CONSUMER_DEBIT = 'consumer_debit';

    case WORKPLACE_BENEFITS_PREPAID = 'workplace_benefits_prepaid';

    case FLEET = 'fleet';

    case COMMERCIAL_CHOICE_OMNI = 'commercial_choice_omni';

    case EMPLOYEE_BENEFITS_PREPAID = 'employee_benefits_prepaid';
}
