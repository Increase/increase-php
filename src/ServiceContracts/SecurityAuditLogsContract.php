<?php

declare(strict_types=1);

namespace Increase\ServiceContracts;

use Increase\Core\Exceptions\APIException;
use Increase\Page;
use Increase\RequestOptions;
use Increase\SecurityAuditLogs\SecurityAuditLog;

/**
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
interface SecurityAuditLogsContract
{
    /**
     * @api
     *
     * @param string $securityAuditLogID the identifier of the Security Audit Log
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $securityAuditLogID,
        RequestOptions|array|null $requestOptions = null,
    ): SecurityAuditLog;

    /**
     * @api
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
    ): Page;
}
