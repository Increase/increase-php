<?php

declare(strict_types=1);

namespace Increase\Cards;

use Increase\Cards\Card\AuthorizationControls;
use Increase\Cards\Card\BillingAddress;
use Increase\Cards\Card\CardholderName;
use Increase\Cards\Card\CardProgram;
use Increase\Cards\Card\DigitalWallet;
use Increase\Cards\Card\Renewal;
use Increase\Cards\Card\ReplacementFor;
use Increase\Cards\Card\Status;
use Increase\Cards\Card\Type;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * Cards may operate on credit, debit, or prepaid BINs. They’ll immediately work for online purchases after you create them. All cards work on a good funds model, and maintain a maximum limit of 100% of the Account’s available balance at the time of transaction. Funds are deducted from the Account upon transaction settlement. For more information, see our guide on [managing cards](https://increase.com/documentation/managing-cards).
 *
 * @phpstan-import-type AuthorizationControlsShape from \Increase\Cards\Card\AuthorizationControls
 * @phpstan-import-type BillingAddressShape from \Increase\Cards\Card\BillingAddress
 * @phpstan-import-type CardProgramShape from \Increase\Cards\Card\CardProgram
 * @phpstan-import-type CardholderNameShape from \Increase\Cards\Card\CardholderName
 * @phpstan-import-type DigitalWalletShape from \Increase\Cards\Card\DigitalWallet
 * @phpstan-import-type RenewalShape from \Increase\Cards\Card\Renewal
 * @phpstan-import-type ReplacementForShape from \Increase\Cards\Card\ReplacementFor
 *
 * @phpstan-type CardShape = array{
 *   id: string,
 *   accountID: string,
 *   authorizationControls: null|AuthorizationControls|AuthorizationControlsShape,
 *   billingAddress: BillingAddress|BillingAddressShape,
 *   bin: string,
 *   cardProgram: CardProgram|CardProgramShape,
 *   cardholderName: null|CardholderName|CardholderNameShape,
 *   createdAt: \DateTimeInterface,
 *   description: string|null,
 *   digitalWallet: null|DigitalWallet|DigitalWalletShape,
 *   entityID: string|null,
 *   expirationMonth: int,
 *   expirationYear: int,
 *   idempotencyKey: string|null,
 *   last4: string,
 *   renewals: list<Renewal|RenewalShape>,
 *   replacementFor: null|ReplacementFor|ReplacementForShape,
 *   status: Status|value-of<Status>,
 *   type: Type|value-of<Type>,
 * }
 */
final class Card implements BaseModel
{
    /** @use SdkModel<CardShape> */
    use SdkModel;

    /**
     * The card identifier.
     */
    #[Required]
    public string $id;

    /**
     * The identifier for the account this card belongs to.
     */
    #[Required('account_id')]
    public string $accountID;

    /**
     * Controls that restrict how this card can be used.
     */
    #[Required('authorization_controls')]
    public ?AuthorizationControls $authorizationControls;

    /**
     * The Card's billing address.
     */
    #[Required('billing_address')]
    public BillingAddress $billingAddress;

    /**
     * The Bank Identification Number (BIN) of the Card.
     */
    #[Required]
    public string $bin;

    /**
     * Details about the specific type of card program the Card was created with.
     */
    #[Required('card_program')]
    public CardProgram $cardProgram;

    /**
     * The name of the cardholder. Used to respond to Account Name Inquiry requests from acquirers in Card Validations.
     */
    #[Required('cardholder_name')]
    public ?CardholderName $cardholderName;

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the Card was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The card's description for display purposes.
     */
    #[Required]
    public ?string $description;

    /**
     * The contact information used in the two-factor steps for digital wallet card creation. At least one field must be present to complete the digital wallet steps.
     */
    #[Required('digital_wallet')]
    public ?DigitalWallet $digitalWallet;

    /**
     * The identifier for the entity associated with this card.
     */
    #[Required('entity_id')]
    public ?string $entityID;

    /**
     * The month the card expires in M format (e.g., August is 8).
     */
    #[Required('expiration_month')]
    public int $expirationMonth;

    /**
     * The year the card expires in YYYY format (e.g., 2025).
     */
    #[Required('expiration_year')]
    public int $expirationYear;

    /**
     * The idempotency key you chose for this object. This value is unique across Increase and is used to ensure that a request is only processed once. Learn more about [idempotency](https://increase.com/documentation/idempotency-keys).
     */
    #[Required('idempotency_key')]
    public ?string $idempotencyKey;

    /**
     * The last 4 digits of the Card's Primary Account Number.
     */
    #[Required]
    public string $last4;

    /**
     * Completed renewals of this Card, sorted by `renewed_at` in ascending order. Each renewal records the expiration date the Card had before it was renewed.
     *
     * @var list<Renewal> $renewals
     */
    #[Required(list: Renewal::class)]
    public array $renewals;

    /**
     * Details about the Card this Card replaces, if it was created as a replacement.
     */
    #[Required('replacement_for')]
    public ?ReplacementFor $replacementFor;

    /**
     * This indicates if payments can be made with the card.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * A constant representing the object's type. For this resource it will always be `card`.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new Card()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Card::with(
     *   id: ...,
     *   accountID: ...,
     *   authorizationControls: ...,
     *   billingAddress: ...,
     *   bin: ...,
     *   cardProgram: ...,
     *   cardholderName: ...,
     *   createdAt: ...,
     *   description: ...,
     *   digitalWallet: ...,
     *   entityID: ...,
     *   expirationMonth: ...,
     *   expirationYear: ...,
     *   idempotencyKey: ...,
     *   last4: ...,
     *   renewals: ...,
     *   replacementFor: ...,
     *   status: ...,
     *   type: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Card)
     *   ->withID(...)
     *   ->withAccountID(...)
     *   ->withAuthorizationControls(...)
     *   ->withBillingAddress(...)
     *   ->withBin(...)
     *   ->withCardProgram(...)
     *   ->withCardholderName(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withDigitalWallet(...)
     *   ->withEntityID(...)
     *   ->withExpirationMonth(...)
     *   ->withExpirationYear(...)
     *   ->withIdempotencyKey(...)
     *   ->withLast4(...)
     *   ->withRenewals(...)
     *   ->withReplacementFor(...)
     *   ->withStatus(...)
     *   ->withType(...)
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
     * @param BillingAddress|BillingAddressShape $billingAddress
     * @param CardProgram|CardProgramShape $cardProgram
     * @param CardholderName|CardholderNameShape|null $cardholderName
     * @param DigitalWallet|DigitalWalletShape|null $digitalWallet
     * @param list<Renewal|RenewalShape> $renewals
     * @param ReplacementFor|ReplacementForShape|null $replacementFor
     * @param Status|value-of<Status> $status
     * @param Type|value-of<Type> $type
     */
    public static function with(
        string $id,
        string $accountID,
        AuthorizationControls|array|null $authorizationControls,
        BillingAddress|array $billingAddress,
        string $bin,
        CardProgram|array $cardProgram,
        CardholderName|array|null $cardholderName,
        \DateTimeInterface $createdAt,
        ?string $description,
        DigitalWallet|array|null $digitalWallet,
        ?string $entityID,
        int $expirationMonth,
        int $expirationYear,
        ?string $idempotencyKey,
        string $last4,
        array $renewals,
        ReplacementFor|array|null $replacementFor,
        Status|string $status,
        Type|string $type,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['accountID'] = $accountID;
        $self['authorizationControls'] = $authorizationControls;
        $self['billingAddress'] = $billingAddress;
        $self['bin'] = $bin;
        $self['cardProgram'] = $cardProgram;
        $self['cardholderName'] = $cardholderName;
        $self['createdAt'] = $createdAt;
        $self['description'] = $description;
        $self['digitalWallet'] = $digitalWallet;
        $self['entityID'] = $entityID;
        $self['expirationMonth'] = $expirationMonth;
        $self['expirationYear'] = $expirationYear;
        $self['idempotencyKey'] = $idempotencyKey;
        $self['last4'] = $last4;
        $self['renewals'] = $renewals;
        $self['replacementFor'] = $replacementFor;
        $self['status'] = $status;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The card identifier.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The identifier for the account this card belongs to.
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
     * @param AuthorizationControls|AuthorizationControlsShape|null $authorizationControls
     */
    public function withAuthorizationControls(
        AuthorizationControls|array|null $authorizationControls
    ): self {
        $self = clone $this;
        $self['authorizationControls'] = $authorizationControls;

        return $self;
    }

    /**
     * The Card's billing address.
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
     * The Bank Identification Number (BIN) of the Card.
     */
    public function withBin(string $bin): self
    {
        $self = clone $this;
        $self['bin'] = $bin;

        return $self;
    }

    /**
     * Details about the specific type of card program the Card was created with.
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
     * @param CardholderName|CardholderNameShape|null $cardholderName
     */
    public function withCardholderName(
        CardholderName|array|null $cardholderName
    ): self {
        $self = clone $this;
        $self['cardholderName'] = $cardholderName;

        return $self;
    }

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the Card was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The card's description for display purposes.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The contact information used in the two-factor steps for digital wallet card creation. At least one field must be present to complete the digital wallet steps.
     *
     * @param DigitalWallet|DigitalWalletShape|null $digitalWallet
     */
    public function withDigitalWallet(
        DigitalWallet|array|null $digitalWallet
    ): self {
        $self = clone $this;
        $self['digitalWallet'] = $digitalWallet;

        return $self;
    }

    /**
     * The identifier for the entity associated with this card.
     */
    public function withEntityID(?string $entityID): self
    {
        $self = clone $this;
        $self['entityID'] = $entityID;

        return $self;
    }

    /**
     * The month the card expires in M format (e.g., August is 8).
     */
    public function withExpirationMonth(int $expirationMonth): self
    {
        $self = clone $this;
        $self['expirationMonth'] = $expirationMonth;

        return $self;
    }

    /**
     * The year the card expires in YYYY format (e.g., 2025).
     */
    public function withExpirationYear(int $expirationYear): self
    {
        $self = clone $this;
        $self['expirationYear'] = $expirationYear;

        return $self;
    }

    /**
     * The idempotency key you chose for this object. This value is unique across Increase and is used to ensure that a request is only processed once. Learn more about [idempotency](https://increase.com/documentation/idempotency-keys).
     */
    public function withIdempotencyKey(?string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    /**
     * The last 4 digits of the Card's Primary Account Number.
     */
    public function withLast4(string $last4): self
    {
        $self = clone $this;
        $self['last4'] = $last4;

        return $self;
    }

    /**
     * Completed renewals of this Card, sorted by `renewed_at` in ascending order. Each renewal records the expiration date the Card had before it was renewed.
     *
     * @param list<Renewal|RenewalShape> $renewals
     */
    public function withRenewals(array $renewals): self
    {
        $self = clone $this;
        $self['renewals'] = $renewals;

        return $self;
    }

    /**
     * Details about the Card this Card replaces, if it was created as a replacement.
     *
     * @param ReplacementFor|ReplacementForShape|null $replacementFor
     */
    public function withReplacementFor(
        ReplacementFor|array|null $replacementFor
    ): self {
        $self = clone $this;
        $self['replacementFor'] = $replacementFor;

        return $self;
    }

    /**
     * This indicates if payments can be made with the card.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * A constant representing the object's type. For this resource it will always be `card`.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
