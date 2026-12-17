<?php

declare(strict_types=1);

namespace Increase\Services;

use Increase\Client;
use Increase\Core\Exceptions\APIException;
use Increase\Core\Util;
use Increase\Page;
use Increase\RequestOptions;
use Increase\SecurityAuditLogs\SecurityAuditLog;
use Increase\ServiceContracts\SecurityAuditLogsContract;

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
     * Retrieve a Security Audit Log
     *
     * @param string $securityAuditLogID the identifier of the Security Audit Log
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $securityAuditLogID,
        RequestOptions|array|null $requestOptions = null
    ): SecurityAuditLog {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($securityAuditLogID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List Security Audit Logs
     *
     * @param string $cursor return the page of entries after this one
     * @param int $limit Limit the size of the list that is returned. The default (and maximum) is 100 objects.
     *
     * Defaults to `100`.
     * @param RequestOpts|null $requestOptions
     *
     * @return Page<SecurityAuditLog>
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        int $limit = 100,
        RequestOptions|array|null $requestOptions = null,
    ): Page {
        $params = Util::removeNulls(['cursor' => $cursor, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
