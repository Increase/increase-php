<?php

declare(strict_types=1);

namespace Increase\Transactions\Transaction\Source;

use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;
use Increase\Transactions\Transaction\Source\LoanDistribution\Type;

/**
 * A Loan Distribution object. This field will be present in the JSON response if and only if `category` is equal to `loan_distribution`. A Loan Distribution returns collected funds on purchased receivables to the owner of those receivables.
 *
 * @phpstan-type LoanDistributionShape = array{
 *   id: string,
 *   amount: int,
 *   createdAt: \DateTimeInterface,
 *   destinationAccountID: string,
 *   loanAccountID: string,
 *   transactionID: string|null,
 *   type: Type|value-of<Type>,
 * }
 */
final class LoanDistribution implements BaseModel
{
    /** @use SdkModel<LoanDistributionShape> */
    use SdkModel;

    /**
     * The Loan Distribution identifier.
     */
    #[Required]
    public string $id;

    /**
     * The amount of the distribution in the minor unit of the currency. For dollars, this is cents.
     */
    #[Required]
    public int $amount;

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the Loan Distribution was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The identifier of the Account the funds were distributed to.
     */
    #[Required('destination_account_id')]
    public string $destinationAccountID;

    /**
     * The identifier of the loan Account the distribution relates to.
     */
    #[Required('loan_account_id')]
    public string $loanAccountID;

    /**
     * The identifier of the Transaction created on the destination Account.
     */
    #[Required('transaction_id')]
    public ?string $transactionID;

    /**
     * A constant representing the object's type. For this resource it will always be `loan_distribution`.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `new LoanDistribution()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LoanDistribution::with(
     *   id: ...,
     *   amount: ...,
     *   createdAt: ...,
     *   destinationAccountID: ...,
     *   loanAccountID: ...,
     *   transactionID: ...,
     *   type: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LoanDistribution)
     *   ->withID(...)
     *   ->withAmount(...)
     *   ->withCreatedAt(...)
     *   ->withDestinationAccountID(...)
     *   ->withLoanAccountID(...)
     *   ->withTransactionID(...)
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
     * @param Type|value-of<Type> $type
     */
    public static function with(
        string $id,
        int $amount,
        \DateTimeInterface $createdAt,
        string $destinationAccountID,
        string $loanAccountID,
        ?string $transactionID,
        Type|string $type,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['amount'] = $amount;
        $self['createdAt'] = $createdAt;
        $self['destinationAccountID'] = $destinationAccountID;
        $self['loanAccountID'] = $loanAccountID;
        $self['transactionID'] = $transactionID;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The Loan Distribution identifier.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The amount of the distribution in the minor unit of the currency. For dollars, this is cents.
     */
    public function withAmount(int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The [ISO 8601](https://en.wikipedia.org/wiki/ISO_8601) date and time at which the Loan Distribution was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The identifier of the Account the funds were distributed to.
     */
    public function withDestinationAccountID(string $destinationAccountID): self
    {
        $self = clone $this;
        $self['destinationAccountID'] = $destinationAccountID;

        return $self;
    }

    /**
     * The identifier of the loan Account the distribution relates to.
     */
    public function withLoanAccountID(string $loanAccountID): self
    {
        $self = clone $this;
        $self['loanAccountID'] = $loanAccountID;

        return $self;
    }

    /**
     * The identifier of the Transaction created on the destination Account.
     */
    public function withTransactionID(?string $transactionID): self
    {
        $self = clone $this;
        $self['transactionID'] = $transactionID;

        return $self;
    }

    /**
     * A constant representing the object's type. For this resource it will always be `loan_distribution`.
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
