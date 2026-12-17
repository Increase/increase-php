<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog;

/**
 * A constant representing the object's type. For this resource it will always be `security_audit_log`.
 */
enum Type: string
{
    case SECURITY_AUDIT_LOG = 'security_audit_log';
}
