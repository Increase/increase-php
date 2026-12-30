<?php

declare(strict_types=1);

namespace Increase\Accounts\Account\Restrictions;

/**
 * The kind of money movement restricted.
 */
enum Category: string
{
    case NO_WITHDRAWALS = 'no_withdrawals';

    case NO_ACTIVITY = 'no_activity';
}
