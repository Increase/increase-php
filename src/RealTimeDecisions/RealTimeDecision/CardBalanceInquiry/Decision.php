<?php

declare(strict_types=1);

namespace Increase\RealTimeDecisions\RealTimeDecision\CardBalanceInquiry;

/**
 * Whether or not the balance inquiry was approved.
 */
enum Decision: string
{
    case APPROVE = 'approve';

    case DECLINE = 'decline';
}
