<?php

declare(strict_types=1);

namespace Increase\Events\UnwrapWebhookEvent;

/**
 * The category of the Event. We may add additional possible values for this enum over time; your application should be able to handle such additions gracefully.
 */
enum Category: string
{
    case ACCOUNT_CREATED = 'account.created';

    case ACCOUNT_UPDATED = 'account.updated';

    case ACCOUNT_NUMBER_CREATED = 'account_number.created';

    case ACCOUNT_NUMBER_UPDATED = 'account_number.updated';

    case ACCOUNT_STATEMENT_CREATED = 'account_statement.created';

    case ACCOUNT_TRANSFER_CREATED = 'account_transfer.created';

    case ACCOUNT_TRANSFER_UPDATED = 'account_transfer.updated';

    case ACH_PRENOTIFICATION_CREATED = 'ach_prenotification.created';

    case ACH_PRENOTIFICATION_UPDATED = 'ach_prenotification.updated';

    case ACH_TRANSFER_CREATED = 'ach_transfer.created';

    case ACH_TRANSFER_UPDATED = 'ach_transfer.updated';

    case BLOCKCHAIN_ADDRESS_CREATED = 'blockchain_address.created';

    case BLOCKCHAIN_ADDRESS_UPDATED = 'blockchain_address.updated';

    case BLOCKCHAIN_OFFRAMP_TRANSFER_CREATED = 'blockchain_offramp_transfer.created';

    case BLOCKCHAIN_OFFRAMP_TRANSFER_UPDATED = 'blockchain_offramp_transfer.updated';

    case BLOCKCHAIN_ONRAMP_TRANSFER_CREATED = 'blockchain_onramp_transfer.created';

    case BLOCKCHAIN_ONRAMP_TRANSFER_UPDATED = 'blockchain_onramp_transfer.updated';

    case BOOKKEEPING_ACCOUNT_CREATED = 'bookkeeping_account.created';

    case BOOKKEEPING_ACCOUNT_UPDATED = 'bookkeeping_account.updated';

    case BOOKKEEPING_ENTRY_SET_UPDATED = 'bookkeeping_entry_set.updated';

    case CARD_CREATED = 'card.created';

    case CARD_UPDATED = 'card.updated';

    case CARD_DISPUTE_CREATED = 'card_dispute.created';

    case CARD_DISPUTE_UPDATED = 'card_dispute.updated';

    case CARD_PAYMENT_CREATED = 'card_payment.created';

    case CARD_PAYMENT_UPDATED = 'card_payment.updated';

    case CARD_PROFILE_CREATED = 'card_profile.created';

    case CARD_PROFILE_UPDATED = 'card_profile.updated';

    case CARD_PURCHASE_SUPPLEMENT_CREATED = 'card_purchase_supplement.created';

    case CARD_PUSH_TRANSFER_CREATED = 'card_push_transfer.created';

    case CARD_PUSH_TRANSFER_UPDATED = 'card_push_transfer.updated';

    case CARD_VALIDATION_CREATED = 'card_validation.created';

    case CARD_VALIDATION_UPDATED = 'card_validation.updated';

    case CHECK_DEPOSIT_CREATED = 'check_deposit.created';

    case CHECK_DEPOSIT_UPDATED = 'check_deposit.updated';

    case CHECK_TRANSFER_CREATED = 'check_transfer.created';

    case CHECK_TRANSFER_UPDATED = 'check_transfer.updated';

    case CHECKBOOK_CREATED = 'checkbook.created';

    case CHECKBOOK_UPDATED = 'checkbook.updated';

    case DECLINED_TRANSACTION_CREATED = 'declined_transaction.created';

    case DIGITAL_CARD_PROFILE_CREATED = 'digital_card_profile.created';

    case DIGITAL_CARD_PROFILE_UPDATED = 'digital_card_profile.updated';

    case DIGITAL_WALLET_TOKEN_CREATED = 'digital_wallet_token.created';

    case DIGITAL_WALLET_TOKEN_UPDATED = 'digital_wallet_token.updated';

    case DIGITAL_WALLET_TOKEN_REQUEST_CREATED = 'digital_wallet_token_request.created';

    case ENTITY_CREATED = 'entity.created';

    case ENTITY_UPDATED = 'entity.updated';

    case EVENT_SUBSCRIPTION_CREATED = 'event_subscription.created';

    case EVENT_SUBSCRIPTION_UPDATED = 'event_subscription.updated';

    case EXPORT_CREATED = 'export.created';

    case EXPORT_UPDATED = 'export.updated';

    case EXTERNAL_ACCOUNT_CREATED = 'external_account.created';

    case EXTERNAL_ACCOUNT_UPDATED = 'external_account.updated';

    case FEDNOW_TRANSFER_CREATED = 'fednow_transfer.created';

    case FEDNOW_TRANSFER_UPDATED = 'fednow_transfer.updated';

    case FILE_CREATED = 'file.created';

    case GROUP_HEARTBEAT = 'group.heartbeat';

    case GROUP_UPDATED = 'group.updated';

    case INBOUND_ACH_TRANSFER_CREATED = 'inbound_ach_transfer.created';

    case INBOUND_ACH_TRANSFER_UPDATED = 'inbound_ach_transfer.updated';

    case INBOUND_ACH_TRANSFER_RETURN_CREATED = 'inbound_ach_transfer_return.created';

    case INBOUND_ACH_TRANSFER_RETURN_UPDATED = 'inbound_ach_transfer_return.updated';

    case INBOUND_CHECK_DEPOSIT_CREATED = 'inbound_check_deposit.created';

    case INBOUND_CHECK_DEPOSIT_UPDATED = 'inbound_check_deposit.updated';

    case INBOUND_FEDNOW_TRANSFER_CREATED = 'inbound_fednow_transfer.created';

    case INBOUND_FEDNOW_TRANSFER_UPDATED = 'inbound_fednow_transfer.updated';

    case INBOUND_MAIL_ITEM_CREATED = 'inbound_mail_item.created';

    case INBOUND_MAIL_ITEM_UPDATED = 'inbound_mail_item.updated';

    case INBOUND_REAL_TIME_PAYMENTS_REQUEST_FOR_PAYMENT_CREATED = 'inbound_real_time_payments_request_for_payment.created';

    case INBOUND_REAL_TIME_PAYMENTS_REQUEST_FOR_PAYMENT_UPDATED = 'inbound_real_time_payments_request_for_payment.updated';

    case INBOUND_REAL_TIME_PAYMENTS_TRANSFER_CREATED = 'inbound_real_time_payments_transfer.created';

    case INBOUND_REAL_TIME_PAYMENTS_TRANSFER_UPDATED = 'inbound_real_time_payments_transfer.updated';

    case INBOUND_WIRE_DRAWDOWN_REQUEST_CREATED = 'inbound_wire_drawdown_request.created';

    case INBOUND_WIRE_TRANSFER_CREATED = 'inbound_wire_transfer.created';

    case INBOUND_WIRE_TRANSFER_UPDATED = 'inbound_wire_transfer.updated';

    case INTEREST_RATE_PLAN_CREATED = 'interest_rate_plan.created';

    case INTEREST_RATE_PLAN_UPDATED = 'interest_rate_plan.updated';

    case INTRAFI_ACCOUNT_ENROLLMENT_CREATED = 'intrafi_account_enrollment.created';

    case INTRAFI_ACCOUNT_ENROLLMENT_UPDATED = 'intrafi_account_enrollment.updated';

    case INTRAFI_EXCLUSION_CREATED = 'intrafi_exclusion.created';

    case INTRAFI_EXCLUSION_UPDATED = 'intrafi_exclusion.updated';

    case LOAN_APPLICATION_CREATED = 'loan_application.created';

    case LOAN_APPLICATION_UPDATED = 'loan_application.updated';

    case LOAN_DISTRIBUTION_CREATED = 'loan_distribution.created';

    case LOAN_DRAW_CREATED = 'loan_draw.created';

    case LOAN_HOLD_CREATED = 'loan_hold.created';

    case LOAN_HOLD_UPDATED = 'loan_hold.updated';

    case LOAN_OBLIGATION_CREATED = 'loan_obligation.created';

    case LOAN_OFFER_CREATED = 'loan_offer.created';

    case LOAN_OFFER_UPDATED = 'loan_offer.updated';

    case LOAN_PAYMENT_CREATED = 'loan_payment.created';

    case LOAN_PURCHASE_OFFER_CREATED = 'loan_purchase_offer.created';

    case LOAN_PURCHASE_OFFER_UPDATED = 'loan_purchase_offer.updated';

    case LOAN_STATEMENT_CREATED = 'loan_statement.created';

    case LOCKBOX_CREATED = 'lockbox.created';

    case LOCKBOX_UPDATED = 'lockbox.updated';

    case LOCKBOX_ADDRESS_CREATED = 'lockbox_address.created';

    case LOCKBOX_ADDRESS_UPDATED = 'lockbox_address.updated';

    case OAUTH_CONNECTION_CREATED = 'oauth_connection.created';

    case OAUTH_CONNECTION_DEACTIVATED = 'oauth_connection.deactivated';

    case PENDING_TRANSACTION_CREATED = 'pending_transaction.created';

    case PENDING_TRANSACTION_UPDATED = 'pending_transaction.updated';

    case PHYSICAL_CARD_CREATED = 'physical_card.created';

    case PHYSICAL_CARD_UPDATED = 'physical_card.updated';

    case PHYSICAL_CARD_PROFILE_CREATED = 'physical_card_profile.created';

    case PHYSICAL_CARD_PROFILE_UPDATED = 'physical_card_profile.updated';

    case PHYSICAL_CHECK_CREATED = 'physical_check.created';

    case PHYSICAL_CHECK_UPDATED = 'physical_check.updated';

    case PLAID_PROCESSOR_TOKEN_CREATED = 'plaid_processor_token.created';

    case PROGRAM_CREATED = 'program.created';

    case PROGRAM_UPDATED = 'program.updated';

    case PROOF_OF_AUTHORIZATION_REQUEST_CREATED = 'proof_of_authorization_request.created';

    case PROOF_OF_AUTHORIZATION_REQUEST_UPDATED = 'proof_of_authorization_request.updated';

    case REAL_TIME_DECISION_CARD_AUTHENTICATION_CHALLENGE_REQUESTED = 'real_time_decision.card_authentication_challenge_requested';

    case REAL_TIME_DECISION_CARD_AUTHENTICATION_REQUESTED = 'real_time_decision.card_authentication_requested';

    case REAL_TIME_DECISION_CARD_AUTHORIZATION_REQUESTED = 'real_time_decision.card_authorization_requested';

    case REAL_TIME_DECISION_CARD_BALANCE_INQUIRY_REQUESTED = 'real_time_decision.card_balance_inquiry_requested';

    case REAL_TIME_DECISION_DIGITAL_WALLET_AUTHENTICATION_REQUESTED = 'real_time_decision.digital_wallet_authentication_requested';

    case REAL_TIME_DECISION_DIGITAL_WALLET_TOKEN_REQUESTED = 'real_time_decision.digital_wallet_token_requested';

    case REAL_TIME_PAYMENTS_REQUEST_FOR_PAYMENT_CREATED = 'real_time_payments_request_for_payment.created';

    case REAL_TIME_PAYMENTS_REQUEST_FOR_PAYMENT_UPDATED = 'real_time_payments_request_for_payment.updated';

    case REAL_TIME_PAYMENTS_TRANSFER_CREATED = 'real_time_payments_transfer.created';

    case REAL_TIME_PAYMENTS_TRANSFER_UPDATED = 'real_time_payments_transfer.updated';

    case SECURITY_AUDIT_LOG_CREATED = 'security_audit_log.created';

    case SEPA_INSTANT_TRANSFER_CREATED = 'sepa_instant_transfer.created';

    case SEPA_INSTANT_TRANSFER_UPDATED = 'sepa_instant_transfer.updated';

    case SWIFT_TRANSFER_CREATED = 'swift_transfer.created';

    case SWIFT_TRANSFER_UPDATED = 'swift_transfer.updated';

    case TRANSACTION_CREATED = 'transaction.created';

    case UK_FASTER_PAYMENT_SYSTEM_TRANSFER_CREATED = 'uk_faster_payment_system_transfer.created';

    case UK_FASTER_PAYMENT_SYSTEM_TRANSFER_UPDATED = 'uk_faster_payment_system_transfer.updated';

    case WIRE_DRAWDOWN_REQUEST_CREATED = 'wire_drawdown_request.created';

    case WIRE_DRAWDOWN_REQUEST_UPDATED = 'wire_drawdown_request.updated';

    case WIRE_TRANSFER_CREATED = 'wire_transfer.created';

    case WIRE_TRANSFER_UPDATED = 'wire_transfer.updated';
}
