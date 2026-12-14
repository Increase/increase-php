<?php

declare(strict_types=1);

namespace Increase\Transactions\Transaction\Source\LoanDistribution;

/**
 * A constant representing the object's type. For this resource it will always be `loan_distribution`.
 */
enum Type: string
{
    case LOAN_DISTRIBUTION = 'loan_distribution';
}
