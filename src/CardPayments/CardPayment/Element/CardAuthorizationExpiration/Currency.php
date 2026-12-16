<?php

declare(strict_types=1);

namespace Increase\CardPayments\CardPayment\Element\CardAuthorizationExpiration;

/**
 * The [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) code for the authorization expiration's currency.
 */
enum Currency: string
{
    case USD = 'USD';
}
