<?php

declare(strict_types=1);

namespace Increase\Transactions\Transaction;

use Increase\Core\Attributes\Optional;
use Increase\Core\Attributes\Required;
use Increase\Core\Concerns\SdkModel;
use Increase\Core\Contracts\BaseModel;
use Increase\Transactions\Transaction\Source\AccountRevenuePayment;
use Increase\Transactions\Transaction\Source\AccountTransferIntention;
use Increase\Transactions\Transaction\Source\ACHTransferIntention;
use Increase\Transactions\Transaction\Source\ACHTransferRejection;
use Increase\Transactions\Transaction\Source\ACHTransferReturn;
use Increase\Transactions\Transaction\Source\BlockchainOfframpTransferSettlement;
use Increase\Transactions\Transaction\Source\BlockchainOnrampTransferIntention;
use Increase\Transactions\Transaction\Source\CardDisputeAcceptance;
use Increase\Transactions\Transaction\Source\CardDisputeFinancial;
use Increase\Transactions\Transaction\Source\CardDisputeLoss;
use Increase\Transactions\Transaction\Source\CardDisputeProvisionalCredit;
use Increase\Transactions\Transaction\Source\CardFinancial;
use Increase\Transactions\Transaction\Source\CardPushTransferAcceptance;
use Increase\Transactions\Transaction\Source\CardRefund;
use Increase\Transactions\Transaction\Source\CardRevenuePayment;
use Increase\Transactions\Transaction\Source\CardSettlement;
use Increase\Transactions\Transaction\Source\CashbackPayment;
use Increase\Transactions\Transaction\Source\Category;
use Increase\Transactions\Transaction\Source\CheckDepositAcceptance;
use Increase\Transactions\Transaction\Source\CheckDepositReturn;
use Increase\Transactions\Transaction\Source\CheckTransferDeposit;
use Increase\Transactions\Transaction\Source\FednowTransferAcknowledgement;
use Increase\Transactions\Transaction\Source\FednowTransferReturn;
use Increase\Transactions\Transaction\Source\FeePayment;
use Increase\Transactions\Transaction\Source\InboundACHTransfer;
use Increase\Transactions\Transaction\Source\InboundACHTransferReturnIntention;
use Increase\Transactions\Transaction\Source\InboundCheckAdjustment;
use Increase\Transactions\Transaction\Source\InboundCheckDepositReturnIntention;
use Increase\Transactions\Transaction\Source\InboundFednowTransferConfirmation;
use Increase\Transactions\Transaction\Source\InboundFednowTransferReturnAcknowledgement;
use Increase\Transactions\Transaction\Source\InboundRealTimePaymentsTransferConfirmation;
use Increase\Transactions\Transaction\Source\InboundWireReversal;
use Increase\Transactions\Transaction\Source\InboundWireTransfer;
use Increase\Transactions\Transaction\Source\InboundWireTransferReversal;
use Increase\Transactions\Transaction\Source\InterestPayment;
use Increase\Transactions\Transaction\Source\InternalSource;
use Increase\Transactions\Transaction\Source\LoanDistribution;
use Increase\Transactions\Transaction\Source\LoanPurchase;
use Increase\Transactions\Transaction\Source\Other;
use Increase\Transactions\Transaction\Source\RealTimePaymentsTransferAcknowledgement;
use Increase\Transactions\Transaction\Source\SampleFunds;
use Increase\Transactions\Transaction\Source\SepaInstantTransferAcceptance;
use Increase\Transactions\Transaction\Source\SwiftTransferIntention;
use Increase\Transactions\Transaction\Source\SwiftTransferReturn;
use Increase\Transactions\Transaction\Source\UkFasterPaymentSystemTransferAcceptance;
use Increase\Transactions\Transaction\Source\UkFasterPaymentSystemTransferReturn;
use Increase\Transactions\Transaction\Source\WireTransferIntention;

/**
 * This is an object giving more details on the network-level event that caused the Transaction. Note that for backwards compatibility reasons, additional undocumented keys may appear in this object. These should be treated as deprecated and will be removed in the future.
 *
 * @phpstan-import-type AccountRevenuePaymentShape from \Increase\Transactions\Transaction\Source\AccountRevenuePayment
 * @phpstan-import-type AccountTransferIntentionShape from \Increase\Transactions\Transaction\Source\AccountTransferIntention
 * @phpstan-import-type ACHTransferIntentionShape from \Increase\Transactions\Transaction\Source\ACHTransferIntention
 * @phpstan-import-type ACHTransferRejectionShape from \Increase\Transactions\Transaction\Source\ACHTransferRejection
 * @phpstan-import-type ACHTransferReturnShape from \Increase\Transactions\Transaction\Source\ACHTransferReturn
 * @phpstan-import-type BlockchainOfframpTransferSettlementShape from \Increase\Transactions\Transaction\Source\BlockchainOfframpTransferSettlement
 * @phpstan-import-type BlockchainOnrampTransferIntentionShape from \Increase\Transactions\Transaction\Source\BlockchainOnrampTransferIntention
 * @phpstan-import-type CardDisputeAcceptanceShape from \Increase\Transactions\Transaction\Source\CardDisputeAcceptance
 * @phpstan-import-type CardDisputeFinancialShape from \Increase\Transactions\Transaction\Source\CardDisputeFinancial
 * @phpstan-import-type CardDisputeLossShape from \Increase\Transactions\Transaction\Source\CardDisputeLoss
 * @phpstan-import-type CardDisputeProvisionalCreditShape from \Increase\Transactions\Transaction\Source\CardDisputeProvisionalCredit
 * @phpstan-import-type CardFinancialShape from \Increase\Transactions\Transaction\Source\CardFinancial
 * @phpstan-import-type CardPushTransferAcceptanceShape from \Increase\Transactions\Transaction\Source\CardPushTransferAcceptance
 * @phpstan-import-type CardRefundShape from \Increase\Transactions\Transaction\Source\CardRefund
 * @phpstan-import-type CardRevenuePaymentShape from \Increase\Transactions\Transaction\Source\CardRevenuePayment
 * @phpstan-import-type CardSettlementShape from \Increase\Transactions\Transaction\Source\CardSettlement
 * @phpstan-import-type CashbackPaymentShape from \Increase\Transactions\Transaction\Source\CashbackPayment
 * @phpstan-import-type CheckDepositAcceptanceShape from \Increase\Transactions\Transaction\Source\CheckDepositAcceptance
 * @phpstan-import-type CheckDepositReturnShape from \Increase\Transactions\Transaction\Source\CheckDepositReturn
 * @phpstan-import-type CheckTransferDepositShape from \Increase\Transactions\Transaction\Source\CheckTransferDeposit
 * @phpstan-import-type FednowTransferAcknowledgementShape from \Increase\Transactions\Transaction\Source\FednowTransferAcknowledgement
 * @phpstan-import-type FednowTransferReturnShape from \Increase\Transactions\Transaction\Source\FednowTransferReturn
 * @phpstan-import-type FeePaymentShape from \Increase\Transactions\Transaction\Source\FeePayment
 * @phpstan-import-type InboundACHTransferShape from \Increase\Transactions\Transaction\Source\InboundACHTransfer
 * @phpstan-import-type InboundACHTransferReturnIntentionShape from \Increase\Transactions\Transaction\Source\InboundACHTransferReturnIntention
 * @phpstan-import-type InboundCheckAdjustmentShape from \Increase\Transactions\Transaction\Source\InboundCheckAdjustment
 * @phpstan-import-type InboundCheckDepositReturnIntentionShape from \Increase\Transactions\Transaction\Source\InboundCheckDepositReturnIntention
 * @phpstan-import-type InboundFednowTransferConfirmationShape from \Increase\Transactions\Transaction\Source\InboundFednowTransferConfirmation
 * @phpstan-import-type InboundFednowTransferReturnAcknowledgementShape from \Increase\Transactions\Transaction\Source\InboundFednowTransferReturnAcknowledgement
 * @phpstan-import-type InboundRealTimePaymentsTransferConfirmationShape from \Increase\Transactions\Transaction\Source\InboundRealTimePaymentsTransferConfirmation
 * @phpstan-import-type InboundWireReversalShape from \Increase\Transactions\Transaction\Source\InboundWireReversal
 * @phpstan-import-type InboundWireTransferShape from \Increase\Transactions\Transaction\Source\InboundWireTransfer
 * @phpstan-import-type InboundWireTransferReversalShape from \Increase\Transactions\Transaction\Source\InboundWireTransferReversal
 * @phpstan-import-type InterestPaymentShape from \Increase\Transactions\Transaction\Source\InterestPayment
 * @phpstan-import-type InternalSourceShape from \Increase\Transactions\Transaction\Source\InternalSource
 * @phpstan-import-type LoanDistributionShape from \Increase\Transactions\Transaction\Source\LoanDistribution
 * @phpstan-import-type LoanPurchaseShape from \Increase\Transactions\Transaction\Source\LoanPurchase
 * @phpstan-import-type OtherShape from \Increase\Transactions\Transaction\Source\Other
 * @phpstan-import-type RealTimePaymentsTransferAcknowledgementShape from \Increase\Transactions\Transaction\Source\RealTimePaymentsTransferAcknowledgement
 * @phpstan-import-type SampleFundsShape from \Increase\Transactions\Transaction\Source\SampleFunds
 * @phpstan-import-type SepaInstantTransferAcceptanceShape from \Increase\Transactions\Transaction\Source\SepaInstantTransferAcceptance
 * @phpstan-import-type SwiftTransferIntentionShape from \Increase\Transactions\Transaction\Source\SwiftTransferIntention
 * @phpstan-import-type SwiftTransferReturnShape from \Increase\Transactions\Transaction\Source\SwiftTransferReturn
 * @phpstan-import-type UkFasterPaymentSystemTransferAcceptanceShape from \Increase\Transactions\Transaction\Source\UkFasterPaymentSystemTransferAcceptance
 * @phpstan-import-type UkFasterPaymentSystemTransferReturnShape from \Increase\Transactions\Transaction\Source\UkFasterPaymentSystemTransferReturn
 * @phpstan-import-type WireTransferIntentionShape from \Increase\Transactions\Transaction\Source\WireTransferIntention
 *
 * @phpstan-type SourceShape = array{
 *   category: Category|value-of<Category>,
 *   accountRevenuePayment?: null|AccountRevenuePayment|AccountRevenuePaymentShape,
 *   accountTransferIntention?: null|AccountTransferIntention|AccountTransferIntentionShape,
 *   achTransferIntention?: null|ACHTransferIntention|ACHTransferIntentionShape,
 *   achTransferRejection?: null|ACHTransferRejection|ACHTransferRejectionShape,
 *   achTransferReturn?: null|ACHTransferReturn|ACHTransferReturnShape,
 *   blockchainOfframpTransferSettlement?: null|BlockchainOfframpTransferSettlement|BlockchainOfframpTransferSettlementShape,
 *   blockchainOnrampTransferIntention?: null|BlockchainOnrampTransferIntention|BlockchainOnrampTransferIntentionShape,
 *   cardDisputeAcceptance?: null|CardDisputeAcceptance|CardDisputeAcceptanceShape,
 *   cardDisputeFinancial?: null|CardDisputeFinancial|CardDisputeFinancialShape,
 *   cardDisputeLoss?: null|CardDisputeLoss|CardDisputeLossShape,
 *   cardDisputeProvisionalCredit?: null|CardDisputeProvisionalCredit|CardDisputeProvisionalCreditShape,
 *   cardFinancial?: null|CardFinancial|CardFinancialShape,
 *   cardPushTransferAcceptance?: null|CardPushTransferAcceptance|CardPushTransferAcceptanceShape,
 *   cardRefund?: null|CardRefund|CardRefundShape,
 *   cardRevenuePayment?: null|CardRevenuePayment|CardRevenuePaymentShape,
 *   cardSettlement?: null|CardSettlement|CardSettlementShape,
 *   cashbackPayment?: null|CashbackPayment|CashbackPaymentShape,
 *   checkDepositAcceptance?: null|CheckDepositAcceptance|CheckDepositAcceptanceShape,
 *   checkDepositReturn?: null|CheckDepositReturn|CheckDepositReturnShape,
 *   checkTransferDeposit?: null|CheckTransferDeposit|CheckTransferDepositShape,
 *   fednowTransferAcknowledgement?: null|FednowTransferAcknowledgement|FednowTransferAcknowledgementShape,
 *   fednowTransferReturn?: null|FednowTransferReturn|FednowTransferReturnShape,
 *   feePayment?: null|FeePayment|FeePaymentShape,
 *   inboundACHTransfer?: null|InboundACHTransfer|InboundACHTransferShape,
 *   inboundACHTransferReturnIntention?: null|InboundACHTransferReturnIntention|InboundACHTransferReturnIntentionShape,
 *   inboundCheckAdjustment?: null|InboundCheckAdjustment|InboundCheckAdjustmentShape,
 *   inboundCheckDepositReturnIntention?: null|InboundCheckDepositReturnIntention|InboundCheckDepositReturnIntentionShape,
 *   inboundFednowTransferConfirmation?: null|InboundFednowTransferConfirmation|InboundFednowTransferConfirmationShape,
 *   inboundFednowTransferReturnAcknowledgement?: null|InboundFednowTransferReturnAcknowledgement|InboundFednowTransferReturnAcknowledgementShape,
 *   inboundRealTimePaymentsTransferConfirmation?: null|InboundRealTimePaymentsTransferConfirmation|InboundRealTimePaymentsTransferConfirmationShape,
 *   inboundWireReversal?: null|InboundWireReversal|InboundWireReversalShape,
 *   inboundWireTransfer?: null|InboundWireTransfer|InboundWireTransferShape,
 *   inboundWireTransferReversal?: null|InboundWireTransferReversal|InboundWireTransferReversalShape,
 *   interestPayment?: null|InterestPayment|InterestPaymentShape,
 *   internalSource?: null|InternalSource|InternalSourceShape,
 *   loanDistribution?: null|LoanDistribution|LoanDistributionShape,
 *   loanDraw?: array<string,mixed>|null,
 *   loanPayment?: array<string,mixed>|null,
 *   loanPurchase?: null|LoanPurchase|LoanPurchaseShape,
 *   other?: null|Other|OtherShape,
 *   realTimePaymentsTransferAcknowledgement?: null|RealTimePaymentsTransferAcknowledgement|RealTimePaymentsTransferAcknowledgementShape,
 *   sampleFunds?: null|SampleFunds|SampleFundsShape,
 *   sepaInstantTransferAcceptance?: null|SepaInstantTransferAcceptance|SepaInstantTransferAcceptanceShape,
 *   swiftTransferIntention?: null|SwiftTransferIntention|SwiftTransferIntentionShape,
 *   swiftTransferReturn?: null|SwiftTransferReturn|SwiftTransferReturnShape,
 *   ukFasterPaymentSystemTransferAcceptance?: null|UkFasterPaymentSystemTransferAcceptance|UkFasterPaymentSystemTransferAcceptanceShape,
 *   ukFasterPaymentSystemTransferReturn?: null|UkFasterPaymentSystemTransferReturn|UkFasterPaymentSystemTransferReturnShape,
 *   wireTransferIntention?: null|WireTransferIntention|WireTransferIntentionShape,
 * }
 */
final class Source implements BaseModel
{
    /** @use SdkModel<SourceShape> */
    use SdkModel;

    /**
     * The type of the resource. We may add additional possible values for this enum over time; your application should be able to handle such additions gracefully.
     *
     * @var value-of<Category> $category
     */
    #[Required(enum: Category::class)]
    public string $category;

    /**
     * An Account Revenue Payment object. This field will be present in the JSON response if and only if `category` is equal to `account_revenue_payment`. An Account Revenue Payment represents a payment made to an account from the bank. Account revenue is a type of non-interest income.
     */
    #[Optional('account_revenue_payment', nullable: true)]
    public ?AccountRevenuePayment $accountRevenuePayment;

    /**
     * An Account Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `account_transfer_intention`. Two Account Transfer Intentions are created from each Account Transfer. One decrements the source account, and the other increments the destination account.
     */
    #[Optional('account_transfer_intention', nullable: true)]
    public ?AccountTransferIntention $accountTransferIntention;

    /**
     * An ACH Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `ach_transfer_intention`. An ACH Transfer Intention is created from an ACH Transfer. It reflects the intention to move money into or out of an Increase account via the ACH network.
     */
    #[Optional('ach_transfer_intention', nullable: true)]
    public ?ACHTransferIntention $achTransferIntention;

    /**
     * An ACH Transfer Rejection object. This field will be present in the JSON response if and only if `category` is equal to `ach_transfer_rejection`. An ACH Transfer Rejection is created when an ACH Transfer is rejected by Increase. It offsets the ACH Transfer Intention. These rejections are rare.
     */
    #[Optional('ach_transfer_rejection', nullable: true)]
    public ?ACHTransferRejection $achTransferRejection;

    /**
     * An ACH Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `ach_transfer_return`. An ACH Transfer Return is created when an ACH Transfer is returned by the receiving bank. It offsets the ACH Transfer Intention. ACH Transfer Returns usually occur within the first two business days after the transfer is initiated, but can occur much later. The return appears as a new posted Transaction; no Pending Transaction is created.
     */
    #[Optional('ach_transfer_return', nullable: true)]
    public ?ACHTransferReturn $achTransferReturn;

    /**
     * A Blockchain Off-Ramp Transfer Settlement object. This field will be present in the JSON response if and only if `category` is equal to `blockchain_offramp_transfer_settlement`.
     */
    #[Optional('blockchain_offramp_transfer_settlement', nullable: true)]
    public ?BlockchainOfframpTransferSettlement $blockchainOfframpTransferSettlement;

    /**
     * A Blockchain On-Ramp Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `blockchain_onramp_transfer_intention`.
     */
    #[Optional('blockchain_onramp_transfer_intention', nullable: true)]
    public ?BlockchainOnrampTransferIntention $blockchainOnrampTransferIntention;

    /**
     * A Legacy Card Dispute Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_acceptance`. Contains the details of a successful Card Dispute.
     */
    #[Optional('card_dispute_acceptance', nullable: true)]
    public ?CardDisputeAcceptance $cardDisputeAcceptance;

    /**
     * A Card Dispute Financial object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_financial`. Financial event related to a Card Dispute.
     */
    #[Optional('card_dispute_financial', nullable: true)]
    public ?CardDisputeFinancial $cardDisputeFinancial;

    /**
     * A Legacy Card Dispute Loss object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_loss`. Contains the details of a lost Card Dispute.
     */
    #[Optional('card_dispute_loss', nullable: true)]
    public ?CardDisputeLoss $cardDisputeLoss;

    /**
     * A Card Dispute Provisional Credit object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_provisional_credit`. A provisional credit given to the cardholder while a Card Dispute is investigated, or its reversal. Two Transactions are created: one on the cardholder's Account, and the other on the provisional credit funding Account.
     */
    #[Optional('card_dispute_provisional_credit', nullable: true)]
    public ?CardDisputeProvisionalCredit $cardDisputeProvisionalCredit;

    /**
     * A Card Financial object. This field will be present in the JSON response if and only if `category` is equal to `card_financial`. Card Financials are card transactions that have cleared and settled. Unlike a Card Settlement, which clears a previous authorization, a Card Financial is usually authorized and cleared in a single message. On single-message networks, an acquirer can instead send an authorization followed by a non-declinable advice to complete it. In that case, the Card Financial has an `actioner` of `network` and completes the earlier Card Authorization on the same Card Payment.
     */
    #[Optional('card_financial', nullable: true)]
    public ?CardFinancial $cardFinancial;

    /**
     * A Card Push Transfer Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `card_push_transfer_acceptance`. A Card Push Transfer Acceptance is created when an Outbound Card Push Transfer sent from Increase is accepted by the receiving bank.
     */
    #[Optional('card_push_transfer_acceptance', nullable: true)]
    public ?CardPushTransferAcceptance $cardPushTransferAcceptance;

    /**
     * A Card Refund object. This field will be present in the JSON response if and only if `category` is equal to `card_refund`. Card Refunds move money back to the cardholder. While they are usually connected to a Card Settlement, an acquirer can also refund money directly to a card without relation to a transaction.
     */
    #[Optional('card_refund', nullable: true)]
    public ?CardRefund $cardRefund;

    /**
     * A Card Revenue Payment object. This field will be present in the JSON response if and only if `category` is equal to `card_revenue_payment`. Card Revenue Payments reflect earnings from fees on card transactions.
     */
    #[Optional('card_revenue_payment', nullable: true)]
    public ?CardRevenuePayment $cardRevenuePayment;

    /**
     * A Card Settlement object. This field will be present in the JSON response if and only if `category` is equal to `card_settlement`. Card Settlements are card transactions that have cleared and settled. While a settlement is usually preceded by an authorization, an acquirer can also directly clear a transaction without first authorizing it.
     */
    #[Optional('card_settlement', nullable: true)]
    public ?CardSettlement $cardSettlement;

    /**
     * A Cashback Payment object. This field will be present in the JSON response if and only if `category` is equal to `cashback_payment`. A Cashback Payment represents the cashback paid to a cardholder for a given period. Cashback is usually paid monthly for the prior month's transactions.
     */
    #[Optional('cashback_payment', nullable: true)]
    public ?CashbackPayment $cashbackPayment;

    /**
     * A Check Deposit Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `check_deposit_acceptance`. A Check Deposit Acceptance is created when a Check Deposit is processed and its details confirmed. Check Deposits may be returned by the receiving bank, which will appear as a Check Deposit Return.
     */
    #[Optional('check_deposit_acceptance', nullable: true)]
    public ?CheckDepositAcceptance $checkDepositAcceptance;

    /**
     * A Check Deposit Return object. This field will be present in the JSON response if and only if `category` is equal to `check_deposit_return`. A Check Deposit Return is created when a Check Deposit is returned by the bank holding the account it was drawn against. Check Deposits may be returned for a variety of reasons, including insufficient funds or a mismatched account number. Usually, checks are returned within the first 7 days after the deposit is made.
     */
    #[Optional('check_deposit_return', nullable: true)]
    public ?CheckDepositReturn $checkDepositReturn;

    /**
     * A Check Transfer Deposit object. This field will be present in the JSON response if and only if `category` is equal to `check_transfer_deposit`. An Inbound Check is a check drawn on an Increase account that has been deposited by an external bank account. These types of checks are not pre-registered.
     */
    #[Optional('check_transfer_deposit', nullable: true)]
    public ?CheckTransferDeposit $checkTransferDeposit;

    /**
     * A FedNow Transfer Acknowledgement object. This field will be present in the JSON response if and only if `category` is equal to `fednow_transfer_acknowledgement`. A FedNow Transfer Acknowledgement is created when a FedNow Transfer sent from Increase is acknowledged by the receiving bank.
     */
    #[Optional('fednow_transfer_acknowledgement', nullable: true)]
    public ?FednowTransferAcknowledgement $fednowTransferAcknowledgement;

    /**
     * A FedNow Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `fednow_transfer_return`. A FedNow Transfer Return is created when a FedNow Transfer sent from Increase is returned by the recipient's bank.
     */
    #[Optional('fednow_transfer_return', nullable: true)]
    public ?FednowTransferReturn $fednowTransferReturn;

    /**
     * A Fee Payment object. This field will be present in the JSON response if and only if `category` is equal to `fee_payment`. A Fee Payment represents a payment made to Increase.
     */
    #[Optional('fee_payment', nullable: true)]
    public ?FeePayment $feePayment;

    /**
     * An Inbound ACH Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_ach_transfer`. An Inbound ACH Transfer Intention is created when an ACH transfer is initiated at another bank and received by Increase.
     */
    #[Optional('inbound_ach_transfer', nullable: true)]
    public ?InboundACHTransfer $inboundACHTransfer;

    /**
     * An Inbound ACH Transfer Return Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_ach_transfer_return_intention`. An Inbound ACH Transfer Return Intention is created when an ACH transfer is initiated at another bank and returned by Increase.
     */
    #[Optional('inbound_ach_transfer_return_intention', nullable: true)]
    public ?InboundACHTransferReturnIntention $inboundACHTransferReturnIntention;

    /**
     * An Inbound Check Adjustment object. This field will be present in the JSON response if and only if `category` is equal to `inbound_check_adjustment`. An Inbound Check Adjustment is created when Increase receives an adjustment for a check or return deposited through Check 21.
     */
    #[Optional('inbound_check_adjustment', nullable: true)]
    public ?InboundCheckAdjustment $inboundCheckAdjustment;

    /**
     * An Inbound Check Deposit Return Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_check_deposit_return_intention`. An Inbound Check Deposit Return Intention is created when Increase receives an Inbound Check and the User requests that it be returned.
     */
    #[Optional('inbound_check_deposit_return_intention', nullable: true)]
    public ?InboundCheckDepositReturnIntention $inboundCheckDepositReturnIntention;

    /**
     * An Inbound FedNow Transfer Confirmation object. This field will be present in the JSON response if and only if `category` is equal to `inbound_fednow_transfer_confirmation`. An Inbound FedNow Transfer Confirmation is created when a FedNow transfer is initiated at another bank and received by Increase.
     */
    #[Optional('inbound_fednow_transfer_confirmation', nullable: true)]
    public ?InboundFednowTransferConfirmation $inboundFednowTransferConfirmation;

    /**
     * An Inbound FedNow Transfer Return Acknowledgement object. This field will be present in the JSON response if and only if `category` is equal to `inbound_fednow_transfer_return_acknowledgement`. An Inbound FedNow Transfer Return Acknowledgement is created when a return of an Inbound FedNow Transfer has been accepted and settled by the FedNow Service.
     */
    #[Optional('inbound_fednow_transfer_return_acknowledgement', nullable: true)]
    public ?InboundFednowTransferReturnAcknowledgement $inboundFednowTransferReturnAcknowledgement;

    /**
     * An Inbound Real-Time Payments Transfer Confirmation object. This field will be present in the JSON response if and only if `category` is equal to `inbound_real_time_payments_transfer_confirmation`. An Inbound Real-Time Payments Transfer Confirmation is created when a Real-Time Payments transfer is initiated at another bank and received by Increase.
     */
    #[Optional(
        'inbound_real_time_payments_transfer_confirmation',
        nullable: true
    )]
    public ?InboundRealTimePaymentsTransferConfirmation $inboundRealTimePaymentsTransferConfirmation;

    /**
     * An Inbound Wire Reversal object. This field will be present in the JSON response if and only if `category` is equal to `inbound_wire_reversal`. An Inbound Wire Reversal represents a reversal of a wire transfer that was initiated via Increase. The other bank is sending the money back. This most often happens when the original destination account details were incorrect.
     */
    #[Optional('inbound_wire_reversal', nullable: true)]
    public ?InboundWireReversal $inboundWireReversal;

    /**
     * An Inbound Wire Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_wire_transfer`. An Inbound Wire Transfer Intention is created when a wire transfer is initiated at another bank and received by Increase.
     */
    #[Optional('inbound_wire_transfer', nullable: true)]
    public ?InboundWireTransfer $inboundWireTransfer;

    /**
     * An Inbound Wire Transfer Reversal Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_wire_transfer_reversal`. An Inbound Wire Transfer Reversal Intention is created when Increase has received a wire and the User requests that it be reversed.
     */
    #[Optional('inbound_wire_transfer_reversal', nullable: true)]
    public ?InboundWireTransferReversal $inboundWireTransferReversal;

    /**
     * An Interest Payment object. This field will be present in the JSON response if and only if `category` is equal to `interest_payment`. An Interest Payment represents a payment of interest on an account. Interest is usually paid monthly.
     */
    #[Optional('interest_payment', nullable: true)]
    public ?InterestPayment $interestPayment;

    /**
     * An Internal Source object. This field will be present in the JSON response if and only if `category` is equal to `internal_source`. A transaction between the user and Increase. See the `reason` attribute for more information.
     */
    #[Optional('internal_source', nullable: true)]
    public ?InternalSource $internalSource;

    /**
     * A Loan Distribution object. This field will be present in the JSON response if and only if `category` is equal to `loan_distribution`. A Loan Distribution returns collected funds on purchased receivables to the owner of those receivables.
     */
    #[Optional('loan_distribution', nullable: true)]
    public ?LoanDistribution $loanDistribution;

    /**
     * A Loan Draw Account Settlement object. This field will be present in the JSON response if and only if `category` is equal to `loan_draw`. A Loan Draw Account Settlement is created when a Loan Draw deposits funds into an Account.
     *
     * @var array<string,mixed>|null $loanDraw
     */
    #[Optional('loan_draw', map: 'mixed', nullable: true)]
    public ?array $loanDraw;

    /**
     * A Loan Payment Account Settlement object. This field will be present in the JSON response if and only if `category` is equal to `loan_payment`. A Loan Payment Account Settlement is created when a Loan Payment moves funds out of an Account.
     *
     * @var array<string,mixed>|null $loanPayment
     */
    #[Optional('loan_payment', map: 'mixed', nullable: true)]
    public ?array $loanPayment;

    /**
     * A Loan Purchase Offer Purchase object. This field will be present in the JSON response if and only if `category` is equal to `loan_purchase`. A Loan Purchase Offer Purchase is created when a Loan Purchase Offer is purchased. Increase moves the funds out of the source Account.
     */
    #[Optional('loan_purchase', nullable: true)]
    public ?LoanPurchase $loanPurchase;

    /**
     * If the category of this object is equal to `other`, this field will contain an empty object, otherwise it will contain null.
     */
    #[Optional(nullable: true)]
    public ?Other $other;

    /**
     * A Real-Time Payments Transfer Acknowledgement object. This field will be present in the JSON response if and only if `category` is equal to `real_time_payments_transfer_acknowledgement`. A Real-Time Payments Transfer Acknowledgement is created when a Real-Time Payments Transfer sent from Increase is acknowledged by the receiving bank.
     */
    #[Optional('real_time_payments_transfer_acknowledgement', nullable: true)]
    public ?RealTimePaymentsTransferAcknowledgement $realTimePaymentsTransferAcknowledgement;

    /**
     * A Sample Funds object. This field will be present in the JSON response if and only if `category` is equal to `sample_funds`. Sample funds for testing purposes.
     */
    #[Optional('sample_funds', nullable: true)]
    public ?SampleFunds $sampleFunds;

    /**
     * A SEPA Instant Transfer Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `sepa_instant_transfer_acceptance`. A SEPA Instant Transfer Acceptance is created when a SEPA Instant Transfer sent from Increase is accepted by the recipient's bank.
     */
    #[Optional('sepa_instant_transfer_acceptance', nullable: true)]
    public ?SepaInstantTransferAcceptance $sepaInstantTransferAcceptance;

    /**
     * A Swift Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `swift_transfer_intention`. A Swift Transfer initiated via Increase.
     */
    #[Optional('swift_transfer_intention', nullable: true)]
    public ?SwiftTransferIntention $swiftTransferIntention;

    /**
     * A Swift Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `swift_transfer_return`. A Swift Transfer Return is created when a Swift Transfer is returned by the receiving bank.
     */
    #[Optional('swift_transfer_return', nullable: true)]
    public ?SwiftTransferReturn $swiftTransferReturn;

    /**
     * An UK Faster Payment System Transfer Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `uk_faster_payment_system_transfer_acceptance`. A UK Faster Payment System Transfer Acceptance is created when a UK Faster Payment System Transfer sent from Increase is accepted by the recipient's bank.
     */
    #[Optional('uk_faster_payment_system_transfer_acceptance', nullable: true)]
    public ?UkFasterPaymentSystemTransferAcceptance $ukFasterPaymentSystemTransferAcceptance;

    /**
     * An UK Faster Payment System Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `uk_faster_payment_system_transfer_return`. A UK Faster Payment System Transfer Return is created when a UK Faster Payment System Transfer sent from Increase is returned by the recipient's bank after it was accepted.
     */
    #[Optional('uk_faster_payment_system_transfer_return', nullable: true)]
    public ?UkFasterPaymentSystemTransferReturn $ukFasterPaymentSystemTransferReturn;

    /**
     * A Wire Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `wire_transfer_intention`. A Wire Transfer initiated via Increase and sent to a different bank.
     */
    #[Optional('wire_transfer_intention', nullable: true)]
    public ?WireTransferIntention $wireTransferIntention;

    /**
     * `new Source()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Source::with(category: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Source)->withCategory(...)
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
     * @param Category|value-of<Category> $category
     * @param AccountRevenuePayment|AccountRevenuePaymentShape|null $accountRevenuePayment
     * @param AccountTransferIntention|AccountTransferIntentionShape|null $accountTransferIntention
     * @param ACHTransferIntention|ACHTransferIntentionShape|null $achTransferIntention
     * @param ACHTransferRejection|ACHTransferRejectionShape|null $achTransferRejection
     * @param ACHTransferReturn|ACHTransferReturnShape|null $achTransferReturn
     * @param BlockchainOfframpTransferSettlement|BlockchainOfframpTransferSettlementShape|null $blockchainOfframpTransferSettlement
     * @param BlockchainOnrampTransferIntention|BlockchainOnrampTransferIntentionShape|null $blockchainOnrampTransferIntention
     * @param CardDisputeAcceptance|CardDisputeAcceptanceShape|null $cardDisputeAcceptance
     * @param CardDisputeFinancial|CardDisputeFinancialShape|null $cardDisputeFinancial
     * @param CardDisputeLoss|CardDisputeLossShape|null $cardDisputeLoss
     * @param CardDisputeProvisionalCredit|CardDisputeProvisionalCreditShape|null $cardDisputeProvisionalCredit
     * @param CardFinancial|CardFinancialShape|null $cardFinancial
     * @param CardPushTransferAcceptance|CardPushTransferAcceptanceShape|null $cardPushTransferAcceptance
     * @param CardRefund|CardRefundShape|null $cardRefund
     * @param CardRevenuePayment|CardRevenuePaymentShape|null $cardRevenuePayment
     * @param CardSettlement|CardSettlementShape|null $cardSettlement
     * @param CashbackPayment|CashbackPaymentShape|null $cashbackPayment
     * @param CheckDepositAcceptance|CheckDepositAcceptanceShape|null $checkDepositAcceptance
     * @param CheckDepositReturn|CheckDepositReturnShape|null $checkDepositReturn
     * @param CheckTransferDeposit|CheckTransferDepositShape|null $checkTransferDeposit
     * @param FednowTransferAcknowledgement|FednowTransferAcknowledgementShape|null $fednowTransferAcknowledgement
     * @param FednowTransferReturn|FednowTransferReturnShape|null $fednowTransferReturn
     * @param FeePayment|FeePaymentShape|null $feePayment
     * @param InboundACHTransfer|InboundACHTransferShape|null $inboundACHTransfer
     * @param InboundACHTransferReturnIntention|InboundACHTransferReturnIntentionShape|null $inboundACHTransferReturnIntention
     * @param InboundCheckAdjustment|InboundCheckAdjustmentShape|null $inboundCheckAdjustment
     * @param InboundCheckDepositReturnIntention|InboundCheckDepositReturnIntentionShape|null $inboundCheckDepositReturnIntention
     * @param InboundFednowTransferConfirmation|InboundFednowTransferConfirmationShape|null $inboundFednowTransferConfirmation
     * @param InboundFednowTransferReturnAcknowledgement|InboundFednowTransferReturnAcknowledgementShape|null $inboundFednowTransferReturnAcknowledgement
     * @param InboundRealTimePaymentsTransferConfirmation|InboundRealTimePaymentsTransferConfirmationShape|null $inboundRealTimePaymentsTransferConfirmation
     * @param InboundWireReversal|InboundWireReversalShape|null $inboundWireReversal
     * @param InboundWireTransfer|InboundWireTransferShape|null $inboundWireTransfer
     * @param InboundWireTransferReversal|InboundWireTransferReversalShape|null $inboundWireTransferReversal
     * @param InterestPayment|InterestPaymentShape|null $interestPayment
     * @param InternalSource|InternalSourceShape|null $internalSource
     * @param LoanDistribution|LoanDistributionShape|null $loanDistribution
     * @param array<string,mixed>|null $loanDraw
     * @param array<string,mixed>|null $loanPayment
     * @param LoanPurchase|LoanPurchaseShape|null $loanPurchase
     * @param Other|OtherShape|null $other
     * @param RealTimePaymentsTransferAcknowledgement|RealTimePaymentsTransferAcknowledgementShape|null $realTimePaymentsTransferAcknowledgement
     * @param SampleFunds|SampleFundsShape|null $sampleFunds
     * @param SepaInstantTransferAcceptance|SepaInstantTransferAcceptanceShape|null $sepaInstantTransferAcceptance
     * @param SwiftTransferIntention|SwiftTransferIntentionShape|null $swiftTransferIntention
     * @param SwiftTransferReturn|SwiftTransferReturnShape|null $swiftTransferReturn
     * @param UkFasterPaymentSystemTransferAcceptance|UkFasterPaymentSystemTransferAcceptanceShape|null $ukFasterPaymentSystemTransferAcceptance
     * @param UkFasterPaymentSystemTransferReturn|UkFasterPaymentSystemTransferReturnShape|null $ukFasterPaymentSystemTransferReturn
     * @param WireTransferIntention|WireTransferIntentionShape|null $wireTransferIntention
     */
    public static function with(
        Category|string $category,
        AccountRevenuePayment|array|null $accountRevenuePayment = null,
        AccountTransferIntention|array|null $accountTransferIntention = null,
        ACHTransferIntention|array|null $achTransferIntention = null,
        ACHTransferRejection|array|null $achTransferRejection = null,
        ACHTransferReturn|array|null $achTransferReturn = null,
        BlockchainOfframpTransferSettlement|array|null $blockchainOfframpTransferSettlement = null,
        BlockchainOnrampTransferIntention|array|null $blockchainOnrampTransferIntention = null,
        CardDisputeAcceptance|array|null $cardDisputeAcceptance = null,
        CardDisputeFinancial|array|null $cardDisputeFinancial = null,
        CardDisputeLoss|array|null $cardDisputeLoss = null,
        CardDisputeProvisionalCredit|array|null $cardDisputeProvisionalCredit = null,
        CardFinancial|array|null $cardFinancial = null,
        CardPushTransferAcceptance|array|null $cardPushTransferAcceptance = null,
        CardRefund|array|null $cardRefund = null,
        CardRevenuePayment|array|null $cardRevenuePayment = null,
        CardSettlement|array|null $cardSettlement = null,
        CashbackPayment|array|null $cashbackPayment = null,
        CheckDepositAcceptance|array|null $checkDepositAcceptance = null,
        CheckDepositReturn|array|null $checkDepositReturn = null,
        CheckTransferDeposit|array|null $checkTransferDeposit = null,
        FednowTransferAcknowledgement|array|null $fednowTransferAcknowledgement = null,
        FednowTransferReturn|array|null $fednowTransferReturn = null,
        FeePayment|array|null $feePayment = null,
        InboundACHTransfer|array|null $inboundACHTransfer = null,
        InboundACHTransferReturnIntention|array|null $inboundACHTransferReturnIntention = null,
        InboundCheckAdjustment|array|null $inboundCheckAdjustment = null,
        InboundCheckDepositReturnIntention|array|null $inboundCheckDepositReturnIntention = null,
        InboundFednowTransferConfirmation|array|null $inboundFednowTransferConfirmation = null,
        InboundFednowTransferReturnAcknowledgement|array|null $inboundFednowTransferReturnAcknowledgement = null,
        InboundRealTimePaymentsTransferConfirmation|array|null $inboundRealTimePaymentsTransferConfirmation = null,
        InboundWireReversal|array|null $inboundWireReversal = null,
        InboundWireTransfer|array|null $inboundWireTransfer = null,
        InboundWireTransferReversal|array|null $inboundWireTransferReversal = null,
        InterestPayment|array|null $interestPayment = null,
        InternalSource|array|null $internalSource = null,
        LoanDistribution|array|null $loanDistribution = null,
        ?array $loanDraw = null,
        ?array $loanPayment = null,
        LoanPurchase|array|null $loanPurchase = null,
        Other|array|null $other = null,
        RealTimePaymentsTransferAcknowledgement|array|null $realTimePaymentsTransferAcknowledgement = null,
        SampleFunds|array|null $sampleFunds = null,
        SepaInstantTransferAcceptance|array|null $sepaInstantTransferAcceptance = null,
        SwiftTransferIntention|array|null $swiftTransferIntention = null,
        SwiftTransferReturn|array|null $swiftTransferReturn = null,
        UkFasterPaymentSystemTransferAcceptance|array|null $ukFasterPaymentSystemTransferAcceptance = null,
        UkFasterPaymentSystemTransferReturn|array|null $ukFasterPaymentSystemTransferReturn = null,
        WireTransferIntention|array|null $wireTransferIntention = null,
    ): self {
        $self = new self;

        $self['category'] = $category;

        null !== $accountRevenuePayment && $self['accountRevenuePayment'] = $accountRevenuePayment;
        null !== $accountTransferIntention && $self['accountTransferIntention'] = $accountTransferIntention;
        null !== $achTransferIntention && $self['achTransferIntention'] = $achTransferIntention;
        null !== $achTransferRejection && $self['achTransferRejection'] = $achTransferRejection;
        null !== $achTransferReturn && $self['achTransferReturn'] = $achTransferReturn;
        null !== $blockchainOfframpTransferSettlement && $self['blockchainOfframpTransferSettlement'] = $blockchainOfframpTransferSettlement;
        null !== $blockchainOnrampTransferIntention && $self['blockchainOnrampTransferIntention'] = $blockchainOnrampTransferIntention;
        null !== $cardDisputeAcceptance && $self['cardDisputeAcceptance'] = $cardDisputeAcceptance;
        null !== $cardDisputeFinancial && $self['cardDisputeFinancial'] = $cardDisputeFinancial;
        null !== $cardDisputeLoss && $self['cardDisputeLoss'] = $cardDisputeLoss;
        null !== $cardDisputeProvisionalCredit && $self['cardDisputeProvisionalCredit'] = $cardDisputeProvisionalCredit;
        null !== $cardFinancial && $self['cardFinancial'] = $cardFinancial;
        null !== $cardPushTransferAcceptance && $self['cardPushTransferAcceptance'] = $cardPushTransferAcceptance;
        null !== $cardRefund && $self['cardRefund'] = $cardRefund;
        null !== $cardRevenuePayment && $self['cardRevenuePayment'] = $cardRevenuePayment;
        null !== $cardSettlement && $self['cardSettlement'] = $cardSettlement;
        null !== $cashbackPayment && $self['cashbackPayment'] = $cashbackPayment;
        null !== $checkDepositAcceptance && $self['checkDepositAcceptance'] = $checkDepositAcceptance;
        null !== $checkDepositReturn && $self['checkDepositReturn'] = $checkDepositReturn;
        null !== $checkTransferDeposit && $self['checkTransferDeposit'] = $checkTransferDeposit;
        null !== $fednowTransferAcknowledgement && $self['fednowTransferAcknowledgement'] = $fednowTransferAcknowledgement;
        null !== $fednowTransferReturn && $self['fednowTransferReturn'] = $fednowTransferReturn;
        null !== $feePayment && $self['feePayment'] = $feePayment;
        null !== $inboundACHTransfer && $self['inboundACHTransfer'] = $inboundACHTransfer;
        null !== $inboundACHTransferReturnIntention && $self['inboundACHTransferReturnIntention'] = $inboundACHTransferReturnIntention;
        null !== $inboundCheckAdjustment && $self['inboundCheckAdjustment'] = $inboundCheckAdjustment;
        null !== $inboundCheckDepositReturnIntention && $self['inboundCheckDepositReturnIntention'] = $inboundCheckDepositReturnIntention;
        null !== $inboundFednowTransferConfirmation && $self['inboundFednowTransferConfirmation'] = $inboundFednowTransferConfirmation;
        null !== $inboundFednowTransferReturnAcknowledgement && $self['inboundFednowTransferReturnAcknowledgement'] = $inboundFednowTransferReturnAcknowledgement;
        null !== $inboundRealTimePaymentsTransferConfirmation && $self['inboundRealTimePaymentsTransferConfirmation'] = $inboundRealTimePaymentsTransferConfirmation;
        null !== $inboundWireReversal && $self['inboundWireReversal'] = $inboundWireReversal;
        null !== $inboundWireTransfer && $self['inboundWireTransfer'] = $inboundWireTransfer;
        null !== $inboundWireTransferReversal && $self['inboundWireTransferReversal'] = $inboundWireTransferReversal;
        null !== $interestPayment && $self['interestPayment'] = $interestPayment;
        null !== $internalSource && $self['internalSource'] = $internalSource;
        null !== $loanDistribution && $self['loanDistribution'] = $loanDistribution;
        null !== $loanDraw && $self['loanDraw'] = $loanDraw;
        null !== $loanPayment && $self['loanPayment'] = $loanPayment;
        null !== $loanPurchase && $self['loanPurchase'] = $loanPurchase;
        null !== $other && $self['other'] = $other;
        null !== $realTimePaymentsTransferAcknowledgement && $self['realTimePaymentsTransferAcknowledgement'] = $realTimePaymentsTransferAcknowledgement;
        null !== $sampleFunds && $self['sampleFunds'] = $sampleFunds;
        null !== $sepaInstantTransferAcceptance && $self['sepaInstantTransferAcceptance'] = $sepaInstantTransferAcceptance;
        null !== $swiftTransferIntention && $self['swiftTransferIntention'] = $swiftTransferIntention;
        null !== $swiftTransferReturn && $self['swiftTransferReturn'] = $swiftTransferReturn;
        null !== $ukFasterPaymentSystemTransferAcceptance && $self['ukFasterPaymentSystemTransferAcceptance'] = $ukFasterPaymentSystemTransferAcceptance;
        null !== $ukFasterPaymentSystemTransferReturn && $self['ukFasterPaymentSystemTransferReturn'] = $ukFasterPaymentSystemTransferReturn;
        null !== $wireTransferIntention && $self['wireTransferIntention'] = $wireTransferIntention;

        return $self;
    }

    /**
     * The type of the resource. We may add additional possible values for this enum over time; your application should be able to handle such additions gracefully.
     *
     * @param Category|value-of<Category> $category
     */
    public function withCategory(Category|string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * An Account Revenue Payment object. This field will be present in the JSON response if and only if `category` is equal to `account_revenue_payment`. An Account Revenue Payment represents a payment made to an account from the bank. Account revenue is a type of non-interest income.
     *
     * @param AccountRevenuePayment|AccountRevenuePaymentShape|null $accountRevenuePayment
     */
    public function withAccountRevenuePayment(
        AccountRevenuePayment|array|null $accountRevenuePayment
    ): self {
        $self = clone $this;
        $self['accountRevenuePayment'] = $accountRevenuePayment;

        return $self;
    }

    /**
     * An Account Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `account_transfer_intention`. Two Account Transfer Intentions are created from each Account Transfer. One decrements the source account, and the other increments the destination account.
     *
     * @param AccountTransferIntention|AccountTransferIntentionShape|null $accountTransferIntention
     */
    public function withAccountTransferIntention(
        AccountTransferIntention|array|null $accountTransferIntention
    ): self {
        $self = clone $this;
        $self['accountTransferIntention'] = $accountTransferIntention;

        return $self;
    }

    /**
     * An ACH Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `ach_transfer_intention`. An ACH Transfer Intention is created from an ACH Transfer. It reflects the intention to move money into or out of an Increase account via the ACH network.
     *
     * @param ACHTransferIntention|ACHTransferIntentionShape|null $achTransferIntention
     */
    public function withACHTransferIntention(
        ACHTransferIntention|array|null $achTransferIntention
    ): self {
        $self = clone $this;
        $self['achTransferIntention'] = $achTransferIntention;

        return $self;
    }

    /**
     * An ACH Transfer Rejection object. This field will be present in the JSON response if and only if `category` is equal to `ach_transfer_rejection`. An ACH Transfer Rejection is created when an ACH Transfer is rejected by Increase. It offsets the ACH Transfer Intention. These rejections are rare.
     *
     * @param ACHTransferRejection|ACHTransferRejectionShape|null $achTransferRejection
     */
    public function withACHTransferRejection(
        ACHTransferRejection|array|null $achTransferRejection
    ): self {
        $self = clone $this;
        $self['achTransferRejection'] = $achTransferRejection;

        return $self;
    }

    /**
     * An ACH Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `ach_transfer_return`. An ACH Transfer Return is created when an ACH Transfer is returned by the receiving bank. It offsets the ACH Transfer Intention. ACH Transfer Returns usually occur within the first two business days after the transfer is initiated, but can occur much later. The return appears as a new posted Transaction; no Pending Transaction is created.
     *
     * @param ACHTransferReturn|ACHTransferReturnShape|null $achTransferReturn
     */
    public function withACHTransferReturn(
        ACHTransferReturn|array|null $achTransferReturn
    ): self {
        $self = clone $this;
        $self['achTransferReturn'] = $achTransferReturn;

        return $self;
    }

    /**
     * A Blockchain Off-Ramp Transfer Settlement object. This field will be present in the JSON response if and only if `category` is equal to `blockchain_offramp_transfer_settlement`.
     *
     * @param BlockchainOfframpTransferSettlement|BlockchainOfframpTransferSettlementShape|null $blockchainOfframpTransferSettlement
     */
    public function withBlockchainOfframpTransferSettlement(
        BlockchainOfframpTransferSettlement|array|null $blockchainOfframpTransferSettlement,
    ): self {
        $self = clone $this;
        $self['blockchainOfframpTransferSettlement'] = $blockchainOfframpTransferSettlement;

        return $self;
    }

    /**
     * A Blockchain On-Ramp Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `blockchain_onramp_transfer_intention`.
     *
     * @param BlockchainOnrampTransferIntention|BlockchainOnrampTransferIntentionShape|null $blockchainOnrampTransferIntention
     */
    public function withBlockchainOnrampTransferIntention(
        BlockchainOnrampTransferIntention|array|null $blockchainOnrampTransferIntention,
    ): self {
        $self = clone $this;
        $self['blockchainOnrampTransferIntention'] = $blockchainOnrampTransferIntention;

        return $self;
    }

    /**
     * A Legacy Card Dispute Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_acceptance`. Contains the details of a successful Card Dispute.
     *
     * @param CardDisputeAcceptance|CardDisputeAcceptanceShape|null $cardDisputeAcceptance
     */
    public function withCardDisputeAcceptance(
        CardDisputeAcceptance|array|null $cardDisputeAcceptance
    ): self {
        $self = clone $this;
        $self['cardDisputeAcceptance'] = $cardDisputeAcceptance;

        return $self;
    }

    /**
     * A Card Dispute Financial object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_financial`. Financial event related to a Card Dispute.
     *
     * @param CardDisputeFinancial|CardDisputeFinancialShape|null $cardDisputeFinancial
     */
    public function withCardDisputeFinancial(
        CardDisputeFinancial|array|null $cardDisputeFinancial
    ): self {
        $self = clone $this;
        $self['cardDisputeFinancial'] = $cardDisputeFinancial;

        return $self;
    }

    /**
     * A Legacy Card Dispute Loss object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_loss`. Contains the details of a lost Card Dispute.
     *
     * @param CardDisputeLoss|CardDisputeLossShape|null $cardDisputeLoss
     */
    public function withCardDisputeLoss(
        CardDisputeLoss|array|null $cardDisputeLoss
    ): self {
        $self = clone $this;
        $self['cardDisputeLoss'] = $cardDisputeLoss;

        return $self;
    }

    /**
     * A Card Dispute Provisional Credit object. This field will be present in the JSON response if and only if `category` is equal to `card_dispute_provisional_credit`. A provisional credit given to the cardholder while a Card Dispute is investigated, or its reversal. Two Transactions are created: one on the cardholder's Account, and the other on the provisional credit funding Account.
     *
     * @param CardDisputeProvisionalCredit|CardDisputeProvisionalCreditShape|null $cardDisputeProvisionalCredit
     */
    public function withCardDisputeProvisionalCredit(
        CardDisputeProvisionalCredit|array|null $cardDisputeProvisionalCredit
    ): self {
        $self = clone $this;
        $self['cardDisputeProvisionalCredit'] = $cardDisputeProvisionalCredit;

        return $self;
    }

    /**
     * A Card Financial object. This field will be present in the JSON response if and only if `category` is equal to `card_financial`. Card Financials are card transactions that have cleared and settled. Unlike a Card Settlement, which clears a previous authorization, a Card Financial is usually authorized and cleared in a single message. On single-message networks, an acquirer can instead send an authorization followed by a non-declinable advice to complete it. In that case, the Card Financial has an `actioner` of `network` and completes the earlier Card Authorization on the same Card Payment.
     *
     * @param CardFinancial|CardFinancialShape|null $cardFinancial
     */
    public function withCardFinancial(
        CardFinancial|array|null $cardFinancial
    ): self {
        $self = clone $this;
        $self['cardFinancial'] = $cardFinancial;

        return $self;
    }

    /**
     * A Card Push Transfer Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `card_push_transfer_acceptance`. A Card Push Transfer Acceptance is created when an Outbound Card Push Transfer sent from Increase is accepted by the receiving bank.
     *
     * @param CardPushTransferAcceptance|CardPushTransferAcceptanceShape|null $cardPushTransferAcceptance
     */
    public function withCardPushTransferAcceptance(
        CardPushTransferAcceptance|array|null $cardPushTransferAcceptance
    ): self {
        $self = clone $this;
        $self['cardPushTransferAcceptance'] = $cardPushTransferAcceptance;

        return $self;
    }

    /**
     * A Card Refund object. This field will be present in the JSON response if and only if `category` is equal to `card_refund`. Card Refunds move money back to the cardholder. While they are usually connected to a Card Settlement, an acquirer can also refund money directly to a card without relation to a transaction.
     *
     * @param CardRefund|CardRefundShape|null $cardRefund
     */
    public function withCardRefund(CardRefund|array|null $cardRefund): self
    {
        $self = clone $this;
        $self['cardRefund'] = $cardRefund;

        return $self;
    }

    /**
     * A Card Revenue Payment object. This field will be present in the JSON response if and only if `category` is equal to `card_revenue_payment`. Card Revenue Payments reflect earnings from fees on card transactions.
     *
     * @param CardRevenuePayment|CardRevenuePaymentShape|null $cardRevenuePayment
     */
    public function withCardRevenuePayment(
        CardRevenuePayment|array|null $cardRevenuePayment
    ): self {
        $self = clone $this;
        $self['cardRevenuePayment'] = $cardRevenuePayment;

        return $self;
    }

    /**
     * A Card Settlement object. This field will be present in the JSON response if and only if `category` is equal to `card_settlement`. Card Settlements are card transactions that have cleared and settled. While a settlement is usually preceded by an authorization, an acquirer can also directly clear a transaction without first authorizing it.
     *
     * @param CardSettlement|CardSettlementShape|null $cardSettlement
     */
    public function withCardSettlement(
        CardSettlement|array|null $cardSettlement
    ): self {
        $self = clone $this;
        $self['cardSettlement'] = $cardSettlement;

        return $self;
    }

    /**
     * A Cashback Payment object. This field will be present in the JSON response if and only if `category` is equal to `cashback_payment`. A Cashback Payment represents the cashback paid to a cardholder for a given period. Cashback is usually paid monthly for the prior month's transactions.
     *
     * @param CashbackPayment|CashbackPaymentShape|null $cashbackPayment
     */
    public function withCashbackPayment(
        CashbackPayment|array|null $cashbackPayment
    ): self {
        $self = clone $this;
        $self['cashbackPayment'] = $cashbackPayment;

        return $self;
    }

    /**
     * A Check Deposit Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `check_deposit_acceptance`. A Check Deposit Acceptance is created when a Check Deposit is processed and its details confirmed. Check Deposits may be returned by the receiving bank, which will appear as a Check Deposit Return.
     *
     * @param CheckDepositAcceptance|CheckDepositAcceptanceShape|null $checkDepositAcceptance
     */
    public function withCheckDepositAcceptance(
        CheckDepositAcceptance|array|null $checkDepositAcceptance
    ): self {
        $self = clone $this;
        $self['checkDepositAcceptance'] = $checkDepositAcceptance;

        return $self;
    }

    /**
     * A Check Deposit Return object. This field will be present in the JSON response if and only if `category` is equal to `check_deposit_return`. A Check Deposit Return is created when a Check Deposit is returned by the bank holding the account it was drawn against. Check Deposits may be returned for a variety of reasons, including insufficient funds or a mismatched account number. Usually, checks are returned within the first 7 days after the deposit is made.
     *
     * @param CheckDepositReturn|CheckDepositReturnShape|null $checkDepositReturn
     */
    public function withCheckDepositReturn(
        CheckDepositReturn|array|null $checkDepositReturn
    ): self {
        $self = clone $this;
        $self['checkDepositReturn'] = $checkDepositReturn;

        return $self;
    }

    /**
     * A Check Transfer Deposit object. This field will be present in the JSON response if and only if `category` is equal to `check_transfer_deposit`. An Inbound Check is a check drawn on an Increase account that has been deposited by an external bank account. These types of checks are not pre-registered.
     *
     * @param CheckTransferDeposit|CheckTransferDepositShape|null $checkTransferDeposit
     */
    public function withCheckTransferDeposit(
        CheckTransferDeposit|array|null $checkTransferDeposit
    ): self {
        $self = clone $this;
        $self['checkTransferDeposit'] = $checkTransferDeposit;

        return $self;
    }

    /**
     * A FedNow Transfer Acknowledgement object. This field will be present in the JSON response if and only if `category` is equal to `fednow_transfer_acknowledgement`. A FedNow Transfer Acknowledgement is created when a FedNow Transfer sent from Increase is acknowledged by the receiving bank.
     *
     * @param FednowTransferAcknowledgement|FednowTransferAcknowledgementShape|null $fednowTransferAcknowledgement
     */
    public function withFednowTransferAcknowledgement(
        FednowTransferAcknowledgement|array|null $fednowTransferAcknowledgement
    ): self {
        $self = clone $this;
        $self['fednowTransferAcknowledgement'] = $fednowTransferAcknowledgement;

        return $self;
    }

    /**
     * A FedNow Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `fednow_transfer_return`. A FedNow Transfer Return is created when a FedNow Transfer sent from Increase is returned by the recipient's bank.
     *
     * @param FednowTransferReturn|FednowTransferReturnShape|null $fednowTransferReturn
     */
    public function withFednowTransferReturn(
        FednowTransferReturn|array|null $fednowTransferReturn
    ): self {
        $self = clone $this;
        $self['fednowTransferReturn'] = $fednowTransferReturn;

        return $self;
    }

    /**
     * A Fee Payment object. This field will be present in the JSON response if and only if `category` is equal to `fee_payment`. A Fee Payment represents a payment made to Increase.
     *
     * @param FeePayment|FeePaymentShape|null $feePayment
     */
    public function withFeePayment(FeePayment|array|null $feePayment): self
    {
        $self = clone $this;
        $self['feePayment'] = $feePayment;

        return $self;
    }

    /**
     * An Inbound ACH Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_ach_transfer`. An Inbound ACH Transfer Intention is created when an ACH transfer is initiated at another bank and received by Increase.
     *
     * @param InboundACHTransfer|InboundACHTransferShape|null $inboundACHTransfer
     */
    public function withInboundACHTransfer(
        InboundACHTransfer|array|null $inboundACHTransfer
    ): self {
        $self = clone $this;
        $self['inboundACHTransfer'] = $inboundACHTransfer;

        return $self;
    }

    /**
     * An Inbound ACH Transfer Return Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_ach_transfer_return_intention`. An Inbound ACH Transfer Return Intention is created when an ACH transfer is initiated at another bank and returned by Increase.
     *
     * @param InboundACHTransferReturnIntention|InboundACHTransferReturnIntentionShape|null $inboundACHTransferReturnIntention
     */
    public function withInboundACHTransferReturnIntention(
        InboundACHTransferReturnIntention|array|null $inboundACHTransferReturnIntention,
    ): self {
        $self = clone $this;
        $self['inboundACHTransferReturnIntention'] = $inboundACHTransferReturnIntention;

        return $self;
    }

    /**
     * An Inbound Check Adjustment object. This field will be present in the JSON response if and only if `category` is equal to `inbound_check_adjustment`. An Inbound Check Adjustment is created when Increase receives an adjustment for a check or return deposited through Check 21.
     *
     * @param InboundCheckAdjustment|InboundCheckAdjustmentShape|null $inboundCheckAdjustment
     */
    public function withInboundCheckAdjustment(
        InboundCheckAdjustment|array|null $inboundCheckAdjustment
    ): self {
        $self = clone $this;
        $self['inboundCheckAdjustment'] = $inboundCheckAdjustment;

        return $self;
    }

    /**
     * An Inbound Check Deposit Return Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_check_deposit_return_intention`. An Inbound Check Deposit Return Intention is created when Increase receives an Inbound Check and the User requests that it be returned.
     *
     * @param InboundCheckDepositReturnIntention|InboundCheckDepositReturnIntentionShape|null $inboundCheckDepositReturnIntention
     */
    public function withInboundCheckDepositReturnIntention(
        InboundCheckDepositReturnIntention|array|null $inboundCheckDepositReturnIntention,
    ): self {
        $self = clone $this;
        $self['inboundCheckDepositReturnIntention'] = $inboundCheckDepositReturnIntention;

        return $self;
    }

    /**
     * An Inbound FedNow Transfer Confirmation object. This field will be present in the JSON response if and only if `category` is equal to `inbound_fednow_transfer_confirmation`. An Inbound FedNow Transfer Confirmation is created when a FedNow transfer is initiated at another bank and received by Increase.
     *
     * @param InboundFednowTransferConfirmation|InboundFednowTransferConfirmationShape|null $inboundFednowTransferConfirmation
     */
    public function withInboundFednowTransferConfirmation(
        InboundFednowTransferConfirmation|array|null $inboundFednowTransferConfirmation,
    ): self {
        $self = clone $this;
        $self['inboundFednowTransferConfirmation'] = $inboundFednowTransferConfirmation;

        return $self;
    }

    /**
     * An Inbound FedNow Transfer Return Acknowledgement object. This field will be present in the JSON response if and only if `category` is equal to `inbound_fednow_transfer_return_acknowledgement`. An Inbound FedNow Transfer Return Acknowledgement is created when a return of an Inbound FedNow Transfer has been accepted and settled by the FedNow Service.
     *
     * @param InboundFednowTransferReturnAcknowledgement|InboundFednowTransferReturnAcknowledgementShape|null $inboundFednowTransferReturnAcknowledgement
     */
    public function withInboundFednowTransferReturnAcknowledgement(
        InboundFednowTransferReturnAcknowledgement|array|null $inboundFednowTransferReturnAcknowledgement,
    ): self {
        $self = clone $this;
        $self['inboundFednowTransferReturnAcknowledgement'] = $inboundFednowTransferReturnAcknowledgement;

        return $self;
    }

    /**
     * An Inbound Real-Time Payments Transfer Confirmation object. This field will be present in the JSON response if and only if `category` is equal to `inbound_real_time_payments_transfer_confirmation`. An Inbound Real-Time Payments Transfer Confirmation is created when a Real-Time Payments transfer is initiated at another bank and received by Increase.
     *
     * @param InboundRealTimePaymentsTransferConfirmation|InboundRealTimePaymentsTransferConfirmationShape|null $inboundRealTimePaymentsTransferConfirmation
     */
    public function withInboundRealTimePaymentsTransferConfirmation(
        InboundRealTimePaymentsTransferConfirmation|array|null $inboundRealTimePaymentsTransferConfirmation,
    ): self {
        $self = clone $this;
        $self['inboundRealTimePaymentsTransferConfirmation'] = $inboundRealTimePaymentsTransferConfirmation;

        return $self;
    }

    /**
     * An Inbound Wire Reversal object. This field will be present in the JSON response if and only if `category` is equal to `inbound_wire_reversal`. An Inbound Wire Reversal represents a reversal of a wire transfer that was initiated via Increase. The other bank is sending the money back. This most often happens when the original destination account details were incorrect.
     *
     * @param InboundWireReversal|InboundWireReversalShape|null $inboundWireReversal
     */
    public function withInboundWireReversal(
        InboundWireReversal|array|null $inboundWireReversal
    ): self {
        $self = clone $this;
        $self['inboundWireReversal'] = $inboundWireReversal;

        return $self;
    }

    /**
     * An Inbound Wire Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_wire_transfer`. An Inbound Wire Transfer Intention is created when a wire transfer is initiated at another bank and received by Increase.
     *
     * @param InboundWireTransfer|InboundWireTransferShape|null $inboundWireTransfer
     */
    public function withInboundWireTransfer(
        InboundWireTransfer|array|null $inboundWireTransfer
    ): self {
        $self = clone $this;
        $self['inboundWireTransfer'] = $inboundWireTransfer;

        return $self;
    }

    /**
     * An Inbound Wire Transfer Reversal Intention object. This field will be present in the JSON response if and only if `category` is equal to `inbound_wire_transfer_reversal`. An Inbound Wire Transfer Reversal Intention is created when Increase has received a wire and the User requests that it be reversed.
     *
     * @param InboundWireTransferReversal|InboundWireTransferReversalShape|null $inboundWireTransferReversal
     */
    public function withInboundWireTransferReversal(
        InboundWireTransferReversal|array|null $inboundWireTransferReversal
    ): self {
        $self = clone $this;
        $self['inboundWireTransferReversal'] = $inboundWireTransferReversal;

        return $self;
    }

    /**
     * An Interest Payment object. This field will be present in the JSON response if and only if `category` is equal to `interest_payment`. An Interest Payment represents a payment of interest on an account. Interest is usually paid monthly.
     *
     * @param InterestPayment|InterestPaymentShape|null $interestPayment
     */
    public function withInterestPayment(
        InterestPayment|array|null $interestPayment
    ): self {
        $self = clone $this;
        $self['interestPayment'] = $interestPayment;

        return $self;
    }

    /**
     * An Internal Source object. This field will be present in the JSON response if and only if `category` is equal to `internal_source`. A transaction between the user and Increase. See the `reason` attribute for more information.
     *
     * @param InternalSource|InternalSourceShape|null $internalSource
     */
    public function withInternalSource(
        InternalSource|array|null $internalSource
    ): self {
        $self = clone $this;
        $self['internalSource'] = $internalSource;

        return $self;
    }

    /**
     * A Loan Distribution object. This field will be present in the JSON response if and only if `category` is equal to `loan_distribution`. A Loan Distribution returns collected funds on purchased receivables to the owner of those receivables.
     *
     * @param LoanDistribution|LoanDistributionShape|null $loanDistribution
     */
    public function withLoanDistribution(
        LoanDistribution|array|null $loanDistribution
    ): self {
        $self = clone $this;
        $self['loanDistribution'] = $loanDistribution;

        return $self;
    }

    /**
     * A Loan Draw Account Settlement object. This field will be present in the JSON response if and only if `category` is equal to `loan_draw`. A Loan Draw Account Settlement is created when a Loan Draw deposits funds into an Account.
     *
     * @param array<string,mixed>|null $loanDraw
     */
    public function withLoanDraw(?array $loanDraw): self
    {
        $self = clone $this;
        $self['loanDraw'] = $loanDraw;

        return $self;
    }

    /**
     * A Loan Payment Account Settlement object. This field will be present in the JSON response if and only if `category` is equal to `loan_payment`. A Loan Payment Account Settlement is created when a Loan Payment moves funds out of an Account.
     *
     * @param array<string,mixed>|null $loanPayment
     */
    public function withLoanPayment(?array $loanPayment): self
    {
        $self = clone $this;
        $self['loanPayment'] = $loanPayment;

        return $self;
    }

    /**
     * A Loan Purchase Offer Purchase object. This field will be present in the JSON response if and only if `category` is equal to `loan_purchase`. A Loan Purchase Offer Purchase is created when a Loan Purchase Offer is purchased. Increase moves the funds out of the source Account.
     *
     * @param LoanPurchase|LoanPurchaseShape|null $loanPurchase
     */
    public function withLoanPurchase(
        LoanPurchase|array|null $loanPurchase
    ): self {
        $self = clone $this;
        $self['loanPurchase'] = $loanPurchase;

        return $self;
    }

    /**
     * If the category of this object is equal to `other`, this field will contain an empty object, otherwise it will contain null.
     *
     * @param Other|OtherShape|null $other
     */
    public function withOther(Other|array|null $other): self
    {
        $self = clone $this;
        $self['other'] = $other;

        return $self;
    }

    /**
     * A Real-Time Payments Transfer Acknowledgement object. This field will be present in the JSON response if and only if `category` is equal to `real_time_payments_transfer_acknowledgement`. A Real-Time Payments Transfer Acknowledgement is created when a Real-Time Payments Transfer sent from Increase is acknowledged by the receiving bank.
     *
     * @param RealTimePaymentsTransferAcknowledgement|RealTimePaymentsTransferAcknowledgementShape|null $realTimePaymentsTransferAcknowledgement
     */
    public function withRealTimePaymentsTransferAcknowledgement(
        RealTimePaymentsTransferAcknowledgement|array|null $realTimePaymentsTransferAcknowledgement,
    ): self {
        $self = clone $this;
        $self['realTimePaymentsTransferAcknowledgement'] = $realTimePaymentsTransferAcknowledgement;

        return $self;
    }

    /**
     * A Sample Funds object. This field will be present in the JSON response if and only if `category` is equal to `sample_funds`. Sample funds for testing purposes.
     *
     * @param SampleFunds|SampleFundsShape|null $sampleFunds
     */
    public function withSampleFunds(SampleFunds|array|null $sampleFunds): self
    {
        $self = clone $this;
        $self['sampleFunds'] = $sampleFunds;

        return $self;
    }

    /**
     * A SEPA Instant Transfer Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `sepa_instant_transfer_acceptance`. A SEPA Instant Transfer Acceptance is created when a SEPA Instant Transfer sent from Increase is accepted by the recipient's bank.
     *
     * @param SepaInstantTransferAcceptance|SepaInstantTransferAcceptanceShape|null $sepaInstantTransferAcceptance
     */
    public function withSepaInstantTransferAcceptance(
        SepaInstantTransferAcceptance|array|null $sepaInstantTransferAcceptance
    ): self {
        $self = clone $this;
        $self['sepaInstantTransferAcceptance'] = $sepaInstantTransferAcceptance;

        return $self;
    }

    /**
     * A Swift Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `swift_transfer_intention`. A Swift Transfer initiated via Increase.
     *
     * @param SwiftTransferIntention|SwiftTransferIntentionShape|null $swiftTransferIntention
     */
    public function withSwiftTransferIntention(
        SwiftTransferIntention|array|null $swiftTransferIntention
    ): self {
        $self = clone $this;
        $self['swiftTransferIntention'] = $swiftTransferIntention;

        return $self;
    }

    /**
     * A Swift Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `swift_transfer_return`. A Swift Transfer Return is created when a Swift Transfer is returned by the receiving bank.
     *
     * @param SwiftTransferReturn|SwiftTransferReturnShape|null $swiftTransferReturn
     */
    public function withSwiftTransferReturn(
        SwiftTransferReturn|array|null $swiftTransferReturn
    ): self {
        $self = clone $this;
        $self['swiftTransferReturn'] = $swiftTransferReturn;

        return $self;
    }

    /**
     * An UK Faster Payment System Transfer Acceptance object. This field will be present in the JSON response if and only if `category` is equal to `uk_faster_payment_system_transfer_acceptance`. A UK Faster Payment System Transfer Acceptance is created when a UK Faster Payment System Transfer sent from Increase is accepted by the recipient's bank.
     *
     * @param UkFasterPaymentSystemTransferAcceptance|UkFasterPaymentSystemTransferAcceptanceShape|null $ukFasterPaymentSystemTransferAcceptance
     */
    public function withUkFasterPaymentSystemTransferAcceptance(
        UkFasterPaymentSystemTransferAcceptance|array|null $ukFasterPaymentSystemTransferAcceptance,
    ): self {
        $self = clone $this;
        $self['ukFasterPaymentSystemTransferAcceptance'] = $ukFasterPaymentSystemTransferAcceptance;

        return $self;
    }

    /**
     * An UK Faster Payment System Transfer Return object. This field will be present in the JSON response if and only if `category` is equal to `uk_faster_payment_system_transfer_return`. A UK Faster Payment System Transfer Return is created when a UK Faster Payment System Transfer sent from Increase is returned by the recipient's bank after it was accepted.
     *
     * @param UkFasterPaymentSystemTransferReturn|UkFasterPaymentSystemTransferReturnShape|null $ukFasterPaymentSystemTransferReturn
     */
    public function withUkFasterPaymentSystemTransferReturn(
        UkFasterPaymentSystemTransferReturn|array|null $ukFasterPaymentSystemTransferReturn,
    ): self {
        $self = clone $this;
        $self['ukFasterPaymentSystemTransferReturn'] = $ukFasterPaymentSystemTransferReturn;

        return $self;
    }

    /**
     * A Wire Transfer Intention object. This field will be present in the JSON response if and only if `category` is equal to `wire_transfer_intention`. A Wire Transfer initiated via Increase and sent to a different bank.
     *
     * @param WireTransferIntention|WireTransferIntentionShape|null $wireTransferIntention
     */
    public function withWireTransferIntention(
        WireTransferIntention|array|null $wireTransferIntention
    ): self {
        $self = clone $this;
        $self['wireTransferIntention'] = $wireTransferIntention;

        return $self;
    }
}
