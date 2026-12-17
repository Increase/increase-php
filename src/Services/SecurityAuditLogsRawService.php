<?php

declare(strict_types=1);

namespace Increase\Services;

use Increase\Client;
use Increase\Core\Contracts\BaseResponse;
use Increase\Core\Exceptions\APIException;
use Increase\Page;
use Increase\RequestOptions;
use Increase\SecurityAuditLogs\SecurityAuditLog;
use Increase\SecurityAuditLogs\SecurityAuditLogListParams;
use Increase\ServiceContracts\SecurityAuditLogsRawContract;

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
     * Retrieve a Security Audit Log
     *
     * @param string $securityAuditLogID the identifier of the Security Audit Log
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<SecurityAuditLog>
     *
     * @throws APIException
     */
    public function retrieve(
        string $securityAuditLogID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['security_audit_logs/%1$s', $securityAuditLogID],
            options: $requestOptions,
            convert: SecurityAuditLog::class,
        );
    }

    /**
     * @api
     *
     * List Security Audit Logs
     *
     * @param array{cursor?: string, limit?: int}|SecurityAuditLogListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Page<SecurityAuditLog>>
     *
     * @throws APIException
     */
    public function list(
        array|SecurityAuditLogListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = SecurityAuditLogListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'security_audit_logs',
            query: $parsed,
            options: $options,
            convert: SecurityAuditLog::class,
            page: Page::class,
        );
    }
}
