<?php

declare(strict_types=1);

namespace Increase\Services\Simulations;

use Increase\Client;
use Increase\Core\Exceptions\APIException;
use Increase\RequestOptions;
use Increase\SecurityAuditLogs\SecurityAuditLog;
use Increase\ServiceContracts\Simulations\SecurityAuditLogsContract;

/**
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
final class SecurityAuditLogsService implements SecurityAuditLogsContract
{
    /**
     * @api
     */
    public SecurityAuditLogsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new SecurityAuditLogsRawService($client);
    }

    /**
     * @api
     *
     * Simulate a [Security Audit Log](#security-audit-logs) in Sandbox, which are otherwise not created in that environment. This creates a `changed_password` audit log. It does not actually change any user's password.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        RequestOptions|array|null $requestOptions = null
    ): SecurityAuditLog {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(requestOptions: $requestOptions);

        return $response->parse();
    }
}
