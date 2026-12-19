<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Actor;

/**
 * The only presently supported value is `user`. Your code should handle potential future types of actors.
 */
enum Category: string
{
    case USER = 'user';
}
