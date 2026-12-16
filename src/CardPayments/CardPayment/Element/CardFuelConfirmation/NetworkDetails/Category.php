<?php

declare(strict_types=1);

namespace Increase\CardPayments\CardPayment\Element\CardFuelConfirmation\NetworkDetails;

/**
 * The payment network used to process this card fuel confirmation.
 */
enum Category: string
{
    case VISA = 'visa';

    case PULSE = 'pulse';
}
