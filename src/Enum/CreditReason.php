<?php

declare(strict_types=1);

namespace Checkslip\Enum;

/**
 * Why the credit balance changed.
 */
enum CreditReason: string
{
    case TesterGrant = 'TESTER_GRANT';
    case Purchase = 'PURCHASE';
    case SlipCharge = 'SLIP_CHARGE';
    case SlipFree = 'SLIP_FREE';
    case Expire = 'EXPIRE';
    case StaffAdjust = 'STAFF_ADJUST';
    case AccountDeleted = 'ACCOUNT_DELETED';
    case AccountRestored = 'ACCOUNT_RESTORED';
    case DevGrant = 'DEV_GRANT';
    case CampaignGrant = 'CAMPAIGN_GRANT';
    case CampaignExpire = 'CAMPAIGN_EXPIRE';
    case CampaignReclaim = 'CAMPAIGN_RECLAIM';
    /**
     * Our team moved the expiry of credits that did not come from a campaign to
     * a later date. The number of credits did not change: `delta` is 0.
     * `expiresAtAfter` is the latest expiry among the account's remaining
     * credits after the change.
     */
    case ExpiryExtended = 'EXPIRY_EXTENDED';
}
