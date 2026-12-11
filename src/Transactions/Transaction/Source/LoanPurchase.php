<?php

declare(strict_types=1);

namespace Increase\Transactions\Transaction\Source;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;

/**
 * A Loan Purchase Offer Purchase object. This field will be present in the JSON response if and only if `category` is equal to `loan_purchase`. A Loan Purchase Offer Purchase is created when a Loan Purchase Offer is purchased. Increase moves the funds out of the source Account.
 *
 * @phpstan-type LoanPurchaseShape = array{
 *   loanPurchaseOfferID: string,
 *   purchasedAt: \DateTimeInterface,
 *   sourceAccountID: string,
 *   transactionID: string,
 * }
 */
final class LoanPurchase implements BaseModel
{
    /** @use SdkModel<LoanPurchaseShape> */
    use SdkModel;

    /**
     * The identifier of the Loan Purchase Offer that was purchased.
     */
    #[Required('loan_purchase_offer_id')]
    public string $loanPurchaseOfferID;

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the Loan Purchase Offer was purchased.
     */
    #[Required('purchased_at')]
    public \DateTimeInterface $purchasedAt;

    /**
     * The identifier of the Account that funded the purchase.
     */
    #[Required('source_account_id')]
    public string $sourceAccountID;

    /**
     * The identifier of the Transaction created on the source Account.
     */
    #[Required('transaction_id')]
    public string $transactionID;

    /**
     * `new LoanPurchase()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoanPurchase::with(
     *   loanPurchaseOfferID: ...,
     *   purchasedAt: ...,
     *   sourceAccountID: ...,
     *   transactionID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoanPurchase)
     *   ->withLoanPurchaseOfferID(...)
     *   ->withPurchasedAt(...)
     *   ->withSourceAccountID(...)
     *   ->withTransactionID(...)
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
     */
    public static function with(
        string $loanPurchaseOfferID,
        \DateTimeInterface $purchasedAt,
        string $sourceAccountID,
        string $transactionID,
    ): self {
        $self = new self;

        $self['loanPurchaseOfferID'] = $loanPurchaseOfferID;
        $self['purchasedAt'] = $purchasedAt;
        $self['sourceAccountID'] = $sourceAccountID;
        $self['transactionID'] = $transactionID;

        return $self;
    }

    /**
     * The identifier of the Loan Purchase Offer that was purchased.
     */
    public function withLoanPurchaseOfferID(string $loanPurchaseOfferID): self
    {
        $self = clone $this;
        $self['loanPurchaseOfferID'] = $loanPurchaseOfferID;

        return $self;
    }

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the Loan Purchase Offer was purchased.
     */
    public function withPurchasedAt(\DateTimeInterface $purchasedAt): self
    {
        $self = clone $this;
        $self['purchasedAt'] = $purchasedAt;

        return $self;
    }

    /**
     * The identifier of the Account that funded the purchase.
     */
    public function withSourceAccountID(string $sourceAccountID): self
    {
        $self = clone $this;
        $self['sourceAccountID'] = $sourceAccountID;

        return $self;
    }

    /**
     * The identifier of the Transaction created on the source Account.
     */
    public function withTransactionID(string $transactionID): self
    {
        $self = clone $this;
        $self['transactionID'] = $transactionID;

        return $self;
    }
}
