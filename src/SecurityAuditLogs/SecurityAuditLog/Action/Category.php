<?php

declare(strict_types=1);

namespace Increase\SecurityAuditLogs\SecurityAuditLog\Action;

/**
 * The type of activity.
 */
enum Category: string
{
    case CHANGED_PASSWORD = 'changed_password';

    case CREATED_GROUP = 'created_group';

    case LEFT_GROUP = 'left_group';

    case JOINED_GROUP = 'joined_group';

    case ENABLED_MULTIFACTOR = 'enabled_multifactor';

    case DISABLED_MULTIFACTOR = 'disabled_multifactor';

    case CREATED_GROUP_INVITATION = 'created_group_invitation';

    case CREATED_PRODUCTION_API_KEY = 'created_production_api_key';

    case DELETED_PRODUCTION_API_KEY = 'deleted_production_api_key';

    case UPDATED_PRODUCTION_API_KEY_ALLOWED_IP_ADDRESSES = 'updated_production_api_key_allowed_ip_addresses';

    case TRANSFERRED_GROUP_OWNERSHIP = 'transferred_group_ownership';

    case ENABLED_API_TRANSFER_APPROVALS = 'enabled_api_transfer_approvals';

    case DISABLED_API_TRANSFER_APPROVALS = 'disabled_api_transfer_approvals';

    case ENABLED_DASHBOARD_TRANSFER_APPROVALS = 'enabled_dashboard_transfer_approvals';

    case DISABLED_DASHBOARD_TRANSFER_APPROVALS = 'disabled_dashboard_transfer_approvals';

    case CHANGED_ROLE = 'changed_role';

    case REMOVED_USER = 'removed_user';

    case CREATED_OAUTH_CONNECTION = 'created_oauth_connection';

    case DEACTIVATED_OAUTH_CONNECTION = 'deactivated_oauth_connection';

    case AUTHORIZED_OAUTH_APPLICATION = 'authorized_oauth_application';
}
