<?php

declare(strict_types=1);

namespace Increase\CardPayments\CardPayment\Element\CardFinancial;

/**
 * Whether this financial was approved by Increase, the card network through a completion advice or through stand-in processing, or the user through a real-time decision.
 */
enum Actioner: string
{
    case USER = 'user';

    case INCREASE = 'increase';

    case NETWORK = 'network';
}
