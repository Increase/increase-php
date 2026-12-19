<?php

declare(strict_types=1);

namespace Increase\Cards;

use Increase\Cards\CardCreateParams\AuthorizationControls;
use Increase\Cards\CardCreateParams\BillingAddress;
use Increase\Cards\CardCreateParams\CardholderName;
use Increase\Cards\CardCreateParams\CardProgram;
use Increase\Cards\CardCreateParams\DigitalWallet;
use Increase\Cards\CardCreateParams\ReplacementFor;
use Increase\Core\Attributes\Optional;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Concerns\SdkParams;
use Increase\Core\Contracts\BaseModel;

/**
 * Create a Card.
 *
 * @see Increase\Services\CardsService::create()
 *
 * @phpstan-import-type AuthorizationControlsShape from \Increase\Cards\CardCreateParams\AuthorizationControls
 * @phpstan-import-type BillingAddressShape from \Increase\Cards\CardCreateParams\BillingAddress
 * @phpstan-import-type CardProgramShape from \Increase\Cards\CardCreateParams\CardProgram
 * @phpstan-import-type CardholderNameShape from \Increase\Cards\CardCreateParams\CardholderName
 * @phpstan-import-type DigitalWalletShape from \Increase\Cards\CardCreateParams\DigitalWallet
 * @phpstan-import-type ReplacementForShape from \Increase\Cards\CardCreateParams\ReplacementFor
 *
 * @phpstan-type CardCreateParamsShape = array{
 *   accountID: string,
 *   authorizationControls?: null|AuthorizationControls|AuthorizationControlsShape,
 *   billingAddress?: null|BillingAddress|BillingAddressShape,
 *   cardProgram?: null|CardProgram|CardProgramShape,
 *   cardholderName?: null|CardholderName|CardholderNameShape,
 *   description?: string|null,
 *   digitalWallet?: null|DigitalWallet|DigitalWalletShape,
 *   entityID?: string|null,
 *   replacementFor?: null|ReplacementFor|ReplacementForShape,
 * }
 */
final class CardCreateParams implements BaseModel
{
    /** @use SdkModel<CardCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The Account the card should belong to.
     */
    #[Required('account_id')]
    public string $accountID;

    /**
     * Controls that restrict how this card can be used.
     */
    #[Optional('authorization_controls')]
    public ?AuthorizationControls $authorizationControls;

    /**
     * The card's billing address. This is used in card authorizations to [validate the address provided by the acquirer](/documentation/address-verification-system-codes-and-overrides). If not provided, the address associated with the account's entity will be used.
     */
    #[Optional('billing_address')]
    public ?BillingAddress $billingAddress;

    /**
     * Details about the specific type of card program being created.
     */
    #[Optional('card_program')]
    public ?CardProgram $cardProgram;

    /**
     * The name of the cardholder. Used to respond to Account Name Inquiry requests from acquirers in Card Validations.
     */
    #[Optional('cardholder_name')]
    public ?CardholderName $cardholderName;

    /**
     * The description you choose to give the card.
     */
    #[Optional]
    public ?string $description;

    /**
     * The contact information used in the two-factor steps for digital wallet card creation. To add the card to a digital wallet, you may supply an email or phone number with this request. Otherwise, subscribe and then action a Real Time Decision with the category `digital_wallet_token_requested` or `digital_wallet_authentication_requested`.
     */
    #[Optional('digital_wallet')]
    public ?DigitalWallet $digitalWallet;

    /**
     * The Entity the card belongs to. You only need to supply this in rare situations when the card is not for the Account holder.
     */
    #[Optional('entity_id')]
    public ?string $entityID;

    /**
     * Details about the Card this Card replaces. Supply this when issuing a new Card to take over from an existing one. The replaced Card is not canceled.
     */
    #[Optional('replacement_for')]
    public ?ReplacementFor $replacementFor;

    /**
     * `new CardCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CardCreateParams::with(accountID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CardCreateParams)->withAccountID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AuthorizationControls|AuthorizationControlsShape|null $authorizationControls
     * @param BillingAddress|BillingAddressShape|null $billingAddress
     * @param CardProgram|CardProgramShape|null $cardProgram
     * @param CardholderName|CardholderNameShape|null $cardholderName
     * @param DigitalWallet|DigitalWalletShape|null $digitalWallet
     * @param ReplacementFor|ReplacementForShape|null $replacementFor
     */
    public static function with(
        string $accountID,
        AuthorizationControls|array|null $authorizationControls = null,
        BillingAddress|array|null $billingAddress = null,
        CardProgram|array|null $cardProgram = null,
        CardholderName|array|null $cardholderName = null,
        ?string $description = null,
        DigitalWallet|array|null $digitalWallet = null,
        ?string $entityID = null,
        ReplacementFor|array|null $replacementFor = null,
    ): self {
        $self = new self;

        $self['accountID'] = $accountID;

        null !== $authorizationControls && $self['authorizationControls'] = $authorizationControls;
        null !== $billingAddress && $self['billingAddress'] = $billingAddress;
        null !== $cardProgram && $self['cardProgram'] = $cardProgram;
        null !== $cardholderName && $self['cardholderName'] = $cardholderName;
        null !== $description && $self['description'] = $description;
        null !== $digitalWallet && $self['digitalWallet'] = $digitalWallet;
        null !== $entityID && $self['entityID'] = $entityID;
        null !== $replacementFor && $self['replacementFor'] = $replacementFor;

        return $self;
    }

    /**
     * The Account the card should belong to.
     */
    public function withAccountID(string $accountID): self
    {
        $self = clone $this;
        $self['accountID'] = $accountID;

        return $self;
    }

    /**
     * Controls that restrict how this card can be used.
     *
     * @param AuthorizationControls|AuthorizationControlsShape $authorizationControls
     */
    public function withAuthorizationControls(
        AuthorizationControls|array $authorizationControls
    ): self {
        $self = clone $this;
        $self['authorizationControls'] = $authorizationControls;

        return $self;
    }

    /**
     * The card's billing address. This is used in card authorizations to [validate the address provided by the acquirer](/documentation/address-verification-system-codes-and-overrides). If not provided, the address associated with the account's entity will be used.
     *
     * @param BillingAddress|BillingAddressShape $billingAddress
     */
    public function withBillingAddress(
        BillingAddress|array $billingAddress
    ): self {
        $self = clone $this;
        $self['billingAddress'] = $billingAddress;

        return $self;
    }

    /**
     * Details about the specific type of card program being created.
     *
     * @param CardProgram|CardProgramShape $cardProgram
     */
    public function withCardProgram(CardProgram|array $cardProgram): self
    {
        $self = clone $this;
        $self['cardProgram'] = $cardProgram;

        return $self;
    }

    /**
     * The name of the cardholder. Used to respond to Account Name Inquiry requests from acquirers in Card Validations.
     *
     * @param CardholderName|CardholderNameShape $cardholderName
     */
    public function withCardholderName(
        CardholderName|array $cardholderName
    ): self {
        $self = clone $this;
        $self['cardholderName'] = $cardholderName;

        return $self;
    }

    /**
     * The description you choose to give the card.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The contact information used in the two-factor steps for digital wallet card creation. To add the card to a digital wallet, you may supply an email or phone number with this request. Otherwise, subscribe and then action a Real Time Decision with the category `digital_wallet_token_requested` or `digital_wallet_authentication_requested`.
     *
     * @param DigitalWallet|DigitalWalletShape $digitalWallet
     */
    public function withDigitalWallet(DigitalWallet|array $digitalWallet): self
    {
        $self = clone $this;
        $self['digitalWallet'] = $digitalWallet;

        return $self;
    }

    /**
     * The Entity the card belongs to. You only need to supply this in rare situations when the card is not for the Account holder.
     */
    public function withEntityID(string $entityID): self
    {
        $self = clone $this;
        $self['entityID'] = $entityID;

        return $self;
    }

    /**
     * Details about the Card this Card replaces. Supply this when issuing a new Card to take over from an existing one. The replaced Card is not canceled.
     *
     * @param ReplacementFor|ReplacementForShape $replacementFor
     */
    public function withReplacementFor(
        ReplacementFor|array $replacementFor
    ): self {
        $self = clone $this;
        $self['replacementFor'] = $replacementFor;

        return $self;
    }
}
