<?php

declare(strict_types=1);

namespace Increase\ServiceContracts;

use Increase\Cards\Card;
use Increase\Cards\CardCreateParams\AuthorizationControls;
use Increase\Cards\CardCreateParams\BillingAddress;
use Increase\Cards\CardCreateParams\CardholderName;
use Increase\Cards\CardCreateParams\CardProgram;
use Increase\Cards\CardCreateParams\DigitalWallet;
use Increase\Cards\CardCreateParams\ReplacementFor;
use Increase\Cards\CardDetails;
use Increase\Cards\CardDetailsToken;
use Increase\Cards\CardIframeURL;
use Increase\Cards\CardListParams\CreatedAt;
use Increase\Cards\CardUpdateParams\Status;
use Increase\Core\Exceptions\APIException;
use Increase\Page;
use Increase\RequestOptions;

/**
 * @phpstan-import-type AuthorizationControlsShape from \Increase\Cards\CardCreateParams\AuthorizationControls
 * @phpstan-import-type BillingAddressShape from \Increase\Cards\CardCreateParams\BillingAddress
 * @phpstan-import-type CardProgramShape from \Increase\Cards\CardCreateParams\CardProgram
 * @phpstan-import-type CardholderNameShape from \Increase\Cards\CardCreateParams\CardholderName
 * @phpstan-import-type DigitalWalletShape from \Increase\Cards\CardCreateParams\DigitalWallet
 * @phpstan-import-type ReplacementForShape from \Increase\Cards\CardCreateParams\ReplacementFor
 * @phpstan-import-type AuthorizationControlsShape from \Increase\Cards\CardUpdateParams\AuthorizationControls as AuthorizationControlsShape1
 * @phpstan-import-type BillingAddressShape from \Increase\Cards\CardUpdateParams\BillingAddress as BillingAddressShape1
 * @phpstan-import-type DigitalWalletShape from \Increase\Cards\CardUpdateParams\DigitalWallet as DigitalWalletShape1
 * @phpstan-import-type CreatedAtShape from \Increase\Cards\CardListParams\CreatedAt
 * @phpstan-import-type StatusShape from \Increase\Cards\CardListParams\Status
 * @phpstan-import-type RequestOpts from \Increase\RequestOptions
 */
interface CardsContract
{
    /**
     * @api
     *
     * @param string $accountID the Account the card should belong to
     * @param AuthorizationControls|AuthorizationControlsShape $authorizationControls controls that restrict how this card can be used
     * @param BillingAddress|BillingAddressShape $billingAddress The card's billing address. This is used in card authorizations to [validate the address provided by the acquirer](/documentation/address-verification-system-codes-and-overrides). If not provided, the address associated with the account's entity will be used.
     * @param CardProgram|CardProgramShape $cardProgram details about the specific type of card program being created
     * @param CardholderName|CardholderNameShape $cardholderName The name of the cardholder. Used to respond to Account Name Inquiry requests from acquirers in Card Validations.
     * @param string $description the description you choose to give the card
     * @param DigitalWallet|DigitalWalletShape $digitalWallet The contact information used in the two-factor steps for digital wallet card creation. To add the card to a digital wallet, you may supply an email or phone number with this request. Otherwise, subscribe and then action a Real Time Decision with the category `digital_wallet_token_requested` or `digital_wallet_authentication_requested`.
     * @param string $entityID The Entity the card belongs to. You only need to supply this in rare situations when the card is not for the Account holder.
     * @param ReplacementFor|ReplacementForShape $replacementFor Details about the Card this Card replaces. Supply this when issuing a new Card to take over from an existing one. The replaced Card is not canceled.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $accountID,
        AuthorizationControls|array|null $authorizationControls = null,
        BillingAddress|array|null $billingAddress = null,
        CardProgram|array|null $cardProgram = null,
        CardholderName|array|null $cardholderName = null,
        ?string $description = null,
        DigitalWallet|array|null $digitalWallet = null,
        ?string $entityID = null,
        ReplacementFor|array|null $replacementFor = null,
        RequestOptions|array|null $requestOptions = null,
    ): Card;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $cardID,
        RequestOptions|array|null $requestOptions = null
    ): Card;

    /**
     * @api
     *
     * @param string $cardID the card identifier
     * @param \Increase\Cards\CardUpdateParams\AuthorizationControls|AuthorizationControlsShape1 $authorizationControls controls that restrict how this card can be used
     * @param \Increase\Cards\CardUpdateParams\BillingAddress|BillingAddressShape1 $billingAddress The card's billing address. This is used in card authorizations to [validate the address provided by the acquirer](/documentation/address-verification-system-codes-and-overrides). If not provided, the address associated with the account's entity will be used.
     * @param string $description the description you choose to give the card
     * @param \Increase\Cards\CardUpdateParams\DigitalWallet|DigitalWalletShape1 $digitalWallet The contact information used in the two-factor steps for digital wallet card creation. At least one field must be present to complete the digital wallet steps.
     * @param string $entityID The Entity the card belongs to. You only need to supply this in rare situations when the card is not for the Account holder.
     * @param Status|value-of<Status> $status the status to update the Card with
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $cardID,
        \Increase\Cards\CardUpdateParams\AuthorizationControls|array|null $authorizationControls = null,
        \Increase\Cards\CardUpdateParams\BillingAddress|array|null $billingAddress = null,
        ?string $description = null,
        \Increase\Cards\CardUpdateParams\DigitalWallet|array|null $digitalWallet = null,
        ?string $entityID = null,
        Status|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): Card;

    /**
     * @api
     *
     * @param string $accountID filter Cards to ones belonging to the specified Account
     * @param CreatedAt|CreatedAtShape $createdAt
     * @param string $cursor return the page of entries after this one
     * @param string $idempotencyKey Filter records to the one with the specified `idempotency_key` you chose for that object. This value is unique across Increase and is used to ensure that a request is only processed once. Learn more about [idempotency](https://increase.com/documentation/idempotency-keys).
     * @param int $limit Limit the size of the list that is returned. The default (and maximum) is 100 objects.
     *
     * Defaults to `100`.
     * @param \Increase\Cards\CardListParams\Status|StatusShape $status
     * @param RequestOpts|null $requestOptions
     *
     * @return Page<Card>
     *
     * @throws APIException
     */
    public function list(
        ?string $accountID = null,
        CreatedAt|array|null $createdAt = null,
        ?string $cursor = null,
        ?string $idempotencyKey = null,
        int $limit = 100,
        \Increase\Cards\CardListParams\Status|array|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): Page;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card to create an iframe for
     * @param string $physicalCardID The identifier of the Physical Card to create an iframe for. This will inform the appearance of the card rendered in the iframe.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createDetailsIframe(
        string $cardID,
        ?string $physicalCardID = null,
        RequestOptions|array|null $requestOptions = null,
    ): CardIframeURL;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card to mint a details token for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function createDetailsToken(
        string $cardID,
        RequestOptions|array|null $requestOptions = null
    ): CardDetailsToken;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card to retrieve details for
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function details(
        string $cardID,
        RequestOptions|array|null $requestOptions = null
    ): CardDetails;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card to renew
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function renew(
        string $cardID,
        RequestOptions|array|null $requestOptions = null
    ): Card;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card to update the PIN for
     * @param string $encryptedPin The PIN, encrypted in your end user's browser with the Card PIN encryption library for this Card. Treat this as an opaque string.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateEncryptedPin(
        string $cardID,
        string $encryptedPin,
        RequestOptions|array|null $requestOptions = null,
    ): Card;

    /**
     * @api
     *
     * @param string $cardID the identifier of the Card to update the PIN for
     * @param string $pin the 4-digit PIN for the card, for use with ATMs
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updatePin(
        string $cardID,
        string $pin,
        RequestOptions|array|null $requestOptions = null,
    ): CardDetails;
}
