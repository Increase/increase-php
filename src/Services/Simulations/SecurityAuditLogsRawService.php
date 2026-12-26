<?php

declare(strict_types=1);

namespace Increase\Services\Simulations;

use Increase\Client;
use Increase\Core\Contracts\BaseResponse;
use Increase\Core\Exceptions\APIException;
use Increase\RequestOptions;
use Increase\SecurityAuditLogs\SecurityAuditLog;
use Increase\ServiceContracts\Simulations\SecurityAuditLogsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
final class SecurityAuditLogsRawService implements SecurityAuditLogsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Simulate a [Security Audit Log](#security-audit-logs) in Sandbox, which are otherwise not created in that environment. This creates a `changed_password` audit log. It does not actually change any user's password.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SecurityAuditLog>
     *
     * @throws APIException
     */
    public function create(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'simulations/security_audit_logs',
            options: $requestOptions,
            convert: SecurityAuditLog::class,
        );
    }
}
