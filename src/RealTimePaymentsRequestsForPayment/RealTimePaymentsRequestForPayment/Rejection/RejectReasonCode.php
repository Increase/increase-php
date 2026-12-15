<?php

declare(strict_types=1);

namespace Increase\RealTimePaymentsRequestsForPayment\RealTimePaymentsRequestForPayment\Rejection;

/**
 * The reason the request for payment was rejected as provided by the recipient bank or the Real-Time Payments network.
 */
enum RejectReasonCode: string
{
    case ACCOUNT_CLOSED = 'account_closed';

    case ACCOUNT_BLOCKED = 'account_blocked';

    case INVALID_CREDITOR_ACCOUNT_TYPE = 'invalid_creditor_account_type';

    case INVALID_CREDITOR_ACCOUNT_NUMBER = 'invalid_creditor_account_number';

    case INVALID_CREDITOR_FINANCIAL_INSTITUTION_IDENTIFIER = 'invalid_creditor_financial_institution_identifier';

    case END_CUSTOMER_DECEASED = 'end_customer_deceased';

    case NARRATIVE = 'narrative';

    case TRANSACTION_FORBIDDEN = 'transaction_forbidden';

    case TRANSACTION_TYPE_NOT_SUPPORTED = 'transaction_type_not_supported';

    case UNEXPECTED_AMOUNT = 'unexpected_amount';

    case AMOUNT_EXCEEDS_BANK_LIMITS = 'amount_exceeds_bank_limits';

    case INVALID_CREDITOR_ADDRESS = 'invalid_creditor_address';

    case UNKNOWN_END_CUSTOMER = 'unknown_end_customer';

    case INVALID_DEBTOR_ADDRESS = 'invalid_debtor_address';

    case TIMEOUT = 'timeout';

    case UNSUPPORTED_MESSAGE_FOR_RECIPIENT = 'unsupported_message_for_recipient';

    case RECIPIENT_CONNECTION_NOT_AVAILABLE = 'recipient_connection_not_available';

    case REAL_TIME_PAYMENTS_SUSPENDED = 'real_time_payments_suspended';

    case INSTRUCTED_AGENT_SIGNED_OFF = 'instructed_agent_signed_off';

    case INSTRUCTED_AGENT_SUSPENDED = 'instructed_agent_suspended';

    case PROCESSING_ERROR = 'processing_error';

    case OTHER = 'other';
}
