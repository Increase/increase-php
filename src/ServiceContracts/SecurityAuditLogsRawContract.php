<?php

declare(strict_types=1);

namespace Increase\ServiceContracts;

use Increase\Core\Contracts\BaseResponse;
use Increase\Core\Exceptions\APIException;
use Increase\Page;
use Increase\RequestOptions;
use Increase\SecurityAuditLogs\SecurityAuditLog;
use Increase\SecurityAuditLogs\SecurityAuditLogListParams;

/**
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
interface SecurityAuditLogsRawContract
{
    /**
     * @api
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
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|SecurityAuditLogListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Page<SecurityAuditLog>>
     *
     * @throws APIException
     */
    public function list(
        array|SecurityAuditLogListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
