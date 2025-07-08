<?php

namespace Modules\Catalog\Enums;

enum ClientRequestStatus: int
{
    case LIKE = 1;
    case LIKE_REPLY = 2;
    case ASK_FOR_PHOTOS_ACCESS = 3;
    case ACCEPTED_PHOTOS_ACCESS = 4;
    case ASK_FOR_MEETING = 5;
    case ACCEPTED_MEETING = 6;
    case REQUEST_PAID = 7;
    case MEETING_WAITING = 8;
    case MEETING_COMPLETED = 9;
    case ASK_EXCHANGE_PHONES = 10;
    case ACCEPTED_EXCHANGE_PHONES = 11;
    case REJECTED = 12;
    case COMPLETED = 13;

    const activeActions = [
        self::LIKE,
        self::LIKE_REPLY,
        self::ASK_FOR_PHOTOS_ACCESS,
        self::ACCEPTED_PHOTOS_ACCESS,
        self::ASK_FOR_MEETING,
        self::ACCEPTED_MEETING,
        self::REQUEST_PAID,
        self::MEETING_WAITING,
        self::MEETING_COMPLETED,
        self::ASK_EXCHANGE_PHONES,
    ];

    const rejectedActions = [
        self::REJECTED,
    ];

    const completedActions = [
        self::ACCEPTED_EXCHANGE_PHONES,
        self::COMPLETED,
    ];

    const senderAvailableActions = [
        self::LIKE,
        self::ASK_FOR_PHOTOS_ACCESS,
        self::REQUEST_PAID,
        self::ASK_FOR_MEETING,
        self::ASK_EXCHANGE_PHONES,
    ];

    const receiverAvailableActions = [
        self::LIKE_REPLY,
        self::ACCEPTED_PHOTOS_ACCESS,
        self::ACCEPTED_MEETING,
        self::ACCEPTED_EXCHANGE_PHONES,
        self::REQUEST_PAID,
    ];

    const availableActionsForUpdate = [
        self::LIKE_REPLY,
        self::ASK_FOR_PHOTOS_ACCESS,
        self::ACCEPTED_PHOTOS_ACCESS,
        self::ASK_FOR_MEETING,
        self::ACCEPTED_MEETING,
        self::REQUEST_PAID,
        self::ASK_EXCHANGE_PHONES,
        self::ACCEPTED_EXCHANGE_PHONES,
        self::REJECTED,
    ];

    const feedbackInActions = [
        self::MEETING_COMPLETED
    ];

    const updateMeetingDataInActions = [
        self::REQUEST_PAID,
        self::MEETING_WAITING
    ];

    const accessPrivatePhotosInActions = [
        self::ACCEPTED_PHOTOS_ACCESS,
        self::ASK_FOR_MEETING,
        self::ACCEPTED_MEETING,
        self::REQUEST_PAID,
        self::MEETING_WAITING,
        self::MEETING_COMPLETED,
        self::ASK_EXCHANGE_PHONES,
        self::ACCEPTED_EXCHANGE_PHONES,
        self::COMPLETED
    ];

    const accessPhonesInActions = [
        self::ACCEPTED_EXCHANGE_PHONES,
        self::COMPLETED
    ];

    public static function color(self $method): string
    {
        return match ($method) {
            self::LIKE                     => 'warning',
            self::LIKE_REPLY               => 'success',
            self::ASK_FOR_PHOTOS_ACCESS    => 'warning',
            self::ACCEPTED_PHOTOS_ACCESS  => 'success',
            self::ASK_FOR_MEETING          => 'warning',
            self::ACCEPTED_MEETING         => 'success',
            self::REQUEST_PAID            => 'success',
            self::MEETING_WAITING          => 'info',
            self::MEETING_COMPLETED        => 'info',
            self::ASK_EXCHANGE_PHONES      => 'warning',
            self::ACCEPTED_EXCHANGE_PHONES => 'success',
            self::REJECTED                 => 'danger',
            self::COMPLETED               => 'success',
        };
    }

    public static function backgroundColor(self $method): string
    {
        return match ($method) {
            self::LIKE                     => '#FFA500',
            self::LIKE_REPLY               => '#28A745',
            self::ASK_FOR_PHOTOS_ACCESS    => '#FFA500',
            self::ACCEPTED_PHOTOS_ACCESS   => '#28A745',
            self::ASK_FOR_MEETING          => '#FFA500',
            self::ACCEPTED_MEETING         => '#28A745',
            self::REQUEST_PAID             => '#28A745',
            self::MEETING_WAITING          => '#17A2B8',
            self::MEETING_COMPLETED        => '#17A2B8',
            self::ASK_EXCHANGE_PHONES      => '#FFA500',
            self::ACCEPTED_EXCHANGE_PHONES => '#28A745',
            self::REJECTED                 => '#DC3545',
            self::COMPLETED                => '#28A745',
        };
    }

    public static function label(self $method): string
    {
        return match ($method) {
            self::LIKE                     => __('Like'),
            self::LIKE_REPLY               => __('Like reply'),
            self::ASK_FOR_PHOTOS_ACCESS    => __('Ask to see photos'),
            self::ACCEPTED_PHOTOS_ACCESS   => __('Accepted seeing photos'),
            self::ASK_FOR_MEETING          => __('Ask for meeting'),
            self::ACCEPTED_MEETING         => __('Accepted meeting'),
            self::REQUEST_PAID             => __('Request paid'),
            self::MEETING_WAITING          => __('Meeting waiting'),
            self::MEETING_COMPLETED        => __('Meeting completed'),
            self::ASK_EXCHANGE_PHONES      => __('Ask exchange phones'),
            self::ACCEPTED_EXCHANGE_PHONES => __('Accepted exchange phones'),
            self::COMPLETED                => __('Completed'),
            self::REJECTED                 => __('Rejected'),
        };
    }

    public static function toTitle(self $method): string
    {
        return match ($method) {
            self::LIKE                     => 'like',
            self::LIKE_REPLY               => 'like_reply',
            self::ASK_FOR_PHOTOS_ACCESS    => 'ask_for_photos_access',
            self::ACCEPTED_PHOTOS_ACCESS   => 'accepted_photos_access',
            self::ASK_FOR_MEETING          => 'ask_for_meeting',
            self::ACCEPTED_MEETING         => 'accepted_meeting',
            self::REQUEST_PAID             => 'request_paid',
            self::MEETING_WAITING          => 'meeting_waiting',
            self::MEETING_COMPLETED        => 'meeting_completed',
            self::ASK_EXCHANGE_PHONES      => 'ask_exchange_phones',
            self::ACCEPTED_EXCHANGE_PHONES => 'accept_exchange_phones',
            self::COMPLETED                => 'completed',
            self::REJECTED                 => 'rejected',
        };
    }

    public static function titleToIndex($method)
    {
        return match ($method) {
            'like'                         => self::LIKE,
            'like_reply'                   => self::LIKE_REPLY,
            'ask_for_photos_access'        => self::ASK_FOR_PHOTOS_ACCESS,
            'accepted_photos_access'       => self::ACCEPTED_PHOTOS_ACCESS,
            'ask_for_meeting'              => self::ASK_FOR_MEETING,
            'accepted_meeting'             => self::ACCEPTED_MEETING,
            'request_paid'                 => self::REQUEST_PAID,
            'meeting_waiting'              => self::MEETING_WAITING,
            'meeting_completed'            => self::MEETING_COMPLETED,
            'ask_exchange_phones'          => self::ASK_EXCHANGE_PHONES,
            'accept_exchange_phones'       => self::ACCEPTED_EXCHANGE_PHONES,
            'completed'                    => self::COMPLETED,
            'rejected'                     => self::REJECTED,
            default => null
        };
    }

    public static function upcomingStatus($currentStatusValue)
    {
        return match ($currentStatusValue) {
            self::LIKE                            => self::LIKE_REPLY,
            self::LIKE_REPLY                      => self::ASK_FOR_PHOTOS_ACCESS,
            self::ASK_FOR_PHOTOS_ACCESS           => self::ACCEPTED_PHOTOS_ACCESS,
            self::ACCEPTED_PHOTOS_ACCESS          => self::ASK_FOR_MEETING,
            self::ASK_FOR_MEETING                 => self::ACCEPTED_MEETING,
            self::ACCEPTED_MEETING                => self::REQUEST_PAID,
            self::REQUEST_PAID                    => self::MEETING_WAITING,
            self::MEETING_WAITING                 => self::MEETING_COMPLETED,
            self::MEETING_COMPLETED               => self::ASK_EXCHANGE_PHONES,
            self::ASK_EXCHANGE_PHONES             => self::ACCEPTED_EXCHANGE_PHONES,
            self::ACCEPTED_EXCHANGE_PHONES        => self::COMPLETED,
            default => null
        };
    }

    public static function upcomingStatusAlert($upcomingStatus)
    {
        return match ($upcomingStatus) {
            self::LIKE_REPLY               => __("You are waiting for a like reply, can't do any action"),
            self::ASK_FOR_PHOTOS_ACCESS    => __("You are waiting for photo access request, can't do any action"),
            self::ACCEPTED_PHOTOS_ACCESS   => __("You are waiting for accepted photo access, can't do any action"),
            self::ASK_FOR_MEETING          => __("You are waiting for a meeting request, can't do any action"),
            self::ACCEPTED_MEETING         => __("You are waiting for accepted meeting, can't do any action"),
            self::REQUEST_PAID             => __("You are waiting for payment request, can't do any action"),
            self::MEETING_WAITING          => __("You are waiting for a meeting, can't do any action"),
            self::MEETING_COMPLETED        => __("You are waiting for a meeting, can't do any action"),
            self::ASK_EXCHANGE_PHONES      => __("You are waiting for phone exchange request, can't do any action"),
            self::ACCEPTED_EXCHANGE_PHONES => __("You are waiting for accepted phone exchange, can't do any action"),
            self::COMPLETED                => __("You are waiting for completion, can't do any action"),
            default => null
        };
    }

    public static function notificationTitle($currentStatus, $name)
    {
        return match ($currentStatus) {
            self::LIKE               => __("You have a new like"),
            self::LIKE_REPLY               => $name . ' ' . __("Replied to your like"),
            self::ASK_FOR_PHOTOS_ACCESS    => $name . ' ' . __("Asked to see private photos"),
            self::ACCEPTED_PHOTOS_ACCESS   => $name . ' ' . __("Accepted to see private photos"),
            self::ASK_FOR_MEETING          => $name . ' ' . __("Asked for a meeting"),
            self::ACCEPTED_MEETING         => $name . ' ' . __("Accepted your meeting request"),
            self::REQUEST_PAID             => $name . ' ' . __("Paid for the meeting"),
            self::ASK_EXCHANGE_PHONES      => $name . ' ' . __("Asked to exchange phones"),
            self::ACCEPTED_EXCHANGE_PHONES => $name . ' ' . __("Accepted to exchange phones"),
            default => null
        };
    }

    public static function notificationBody($currentStatus, $name)
    {
        return match ($currentStatus) {
            self::LIKE               => $name . ' ' . __('liked your profile'),
            self::LIKE_REPLY               => $name . ' ' . __("Replied to your like"),
            self::ASK_FOR_PHOTOS_ACCESS    => $name . ' ' . __("Asked to see private photos"),
            self::ACCEPTED_PHOTOS_ACCESS   => $name . ' ' . __("Accepted to see private photos"),
            self::ASK_FOR_MEETING          => $name . ' ' . __("Asked for a meeting"),
            self::ACCEPTED_MEETING         => $name . ' ' . __("Accepted your meeting request"),
            self::REQUEST_PAID             => $name . ' ' . __("Paid for the meeting"),
            self::ASK_EXCHANGE_PHONES      => $name . ' ' . __("Asked to exchange phones"),
            self::ACCEPTED_EXCHANGE_PHONES => $name . ' ' . __("Accepted to exchange phones"),
            default => null
        };
    }

    public static function canSenderDoUpcomingAction(self $currentStatus): bool
    {
        $upcomingStatus = self::upcomingStatus($currentStatus);
        return in_array($upcomingStatus, self::senderAvailableActions);
    }

    public static function canReceiverDoUpcomingAction(self $currentStatus): bool
    {
        $upcomingStatus = self::upcomingStatus($currentStatus);
        return in_array($upcomingStatus, self::receiverAvailableActions);
    }

    public static function canFeedback(self $currentStatus): bool
    {
        return in_array($currentStatus, self::feedbackInActions);
    }

    public static function canUpdateMeeting(self $currentStatus): bool
    {
        return in_array($currentStatus, self::updateMeetingDataInActions);
    }

    public static function canAccessPrivatePhotos(self $currentStatus): bool
    {
        return in_array($currentStatus, self::accessPrivatePhotosInActions);
    }

    public static function canAccessPhones(self $currentStatus): bool
    {
        return in_array($currentStatus, self::accessPhonesInActions);
    }
}
