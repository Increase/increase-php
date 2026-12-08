<?php

declare(strict_types=1);

namespace Increase\Services\Simulations;

use Increase\CardPayments\CardPayment;
use Increase\Client;
use Increase\Core\Contracts\BaseResponse;
use Increase\Core\Exceptions\APIException;
use Increase\RequestOptions;
use Increase\ServiceContracts\Simulations\CardValidationsRawContract;
use Increase\Simulations\CardValidations\CardValidationCreateParams;
use Increase\Simulations\CardValidations\CardValidationCreateParams\DeclineReason;
use Increase\Simulations\CardValidations\CardValidationCreateParams\NetworkDetails;

/**
 * @phpstan-import-type NetworkDetailsShape from \Increase\Simulations\CardValidations\CardValidationCreateParams\NetworkDetails
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
final class CardValidationsRawService implements CardValidationsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Simulates a zero-dollar Card Validation (also known as an account verification) on a [Card](#cards). The resulting [Card Payment](#card-payments) will contain either a `card_validation` or a `card_decline` element.
     *
     * @param array{
     *   cardID?: string,
     *   declineReason?: value-of<DeclineReason>,
     *   digitalWalletTokenID?: string,
     *   eventSubscriptionID?: string,
     *   merchantAcceptorID?: string,
     *   merchantCategoryCode?: string,
     *   merchantCity?: string,
     *   merchantCountry?: string,
     *   merchantDescriptor?: string,
     *   merchantState?: string,
     *   networkDetails?: NetworkDetails|NetworkDetailsShape,
     *   networkRiskScore?: int,
     *   physicalCardID?: string,
     *   terminalID?: string,
     * }|CardValidationCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CardPayment>
     *
     * @throws APIException
     */
    public function create(
        array|CardValidationCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CardValidationCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'simulations/card_validations',
            body: (object) $parsed,
            options: $options,
            convert: CardPayment::class,
        );
    }
}
