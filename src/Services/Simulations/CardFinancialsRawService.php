<?php

declare(strict_types=1);

namespace Increase\Services\Simulations;

use Increase\CardPayments\CardPayment;
use Increase\Client;
use Increase\Core\Contracts\BaseResponse;
use Increase\Core\Exceptions\APIException;
use Increase\RequestOptions;
use Increase\ServiceContracts\Simulations\CardFinancialsRawContract;
use Increase\Simulations\CardFinancials\CardFinancialCreateParams;
use Increase\Simulations\CardFinancials\CardFinancialCreateParams\DeclineReason;
use Increase\Simulations\CardFinancials\CardFinancialCreateParams\NetworkDetails;
use Increase\Simulations\CardFinancials\CardFinancialCreateParams\ProcessingCategory;

/**
 * @phpstan-import-type NetworkDetailsShape from \Increase\Simulations\CardFinancials\CardFinancialCreateParams\NetworkDetails
 * @phpstan-import-type ProcessingCategoryShape from \Increase\Simulations\CardFinancials\CardFinancialCreateParams\ProcessingCategory
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
final class CardFinancialsRawService implements CardFinancialsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Simulates a single-message financial transaction on a [Card](#cards), where the authorization and settlement happen in one step, such as an ATM withdrawal or a PIN debit purchase. Depending on the balance available to the card and the `amount` submitted, the financial will result in a [Transaction](#transactions) with a `card_financial` source or a [Declined Transaction](#declined-transactions) with a `card_decline` source. The resulting [Card Payment](#card-payments) is returned.
     *
     * @param array{
     *   amount: int,
     *   authenticatedCardPaymentID?: string,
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
     *   processingCategory?: ProcessingCategory|ProcessingCategoryShape,
     *   terminalID?: string,
     * }|CardFinancialCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<CardPayment>
     *
     * @throws APIException
     */
    public function create(
        array|CardFinancialCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CardFinancialCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'simulations/card_financials',
            body: (object) $parsed,
            options: $options,
            convert: CardPayment::class,
        );
    }
}
