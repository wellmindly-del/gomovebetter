<?php

namespace App\Services;

use App\Models\AdminNotification;

class AdminNotificationService
{
    /**
     * Create a new notification
     */
    public static function notify(string $type, string $title, string $message, array $options = [])
    {
        return AdminNotification::create([
            'type'       => $type,
            'title'      => $title,
            'message'    => $message,
            'icon'       => $options['icon'] ?? self::getIconForType($type),
            'icon_color' => $options['icon_color'] ?? self::getColorForType($type),
            'link'       => $options['link'] ?? null,
            'meta_data'  => $options['meta'] ?? null,
        ]);
    }

    /**
     * Counsellor Registration Notification
     */
    public static function counsellorRegistered($therapist)
    {
        return self::notify(
            'counsellor_registration',
            'New Counsellor Registration',
            "{$therapist->full_name} has registered and is awaiting approval.",
            [
                'icon'  => 'fas fa-user-doctor',
                'icon_color' => '#8b5cf6',
                'link'  => route('admin.therapists', ['status' => 'pending']),
                'meta'  => [
                    'counsellor_id' => $therapist->id,
                    'counsellor_name' => $therapist->full_name,
                    'email' => $therapist->email,
                ],
            ]
        );
    }

    /**
     * New Booking Notification (Admin ke liye)
     */
    public static function newBooking($booking)
    {
        $customerName = $booking->customer->name ?? 'A customer';
        $therapistName = $booking->therapistDetails->full_name ?? 'a counsellor';
        
        return self::notify(
            'new_booking',
            'New Booking Received',
            "{$customerName} booked a session with {$therapistName}.",
            [
                'icon'  => 'fas fa-calendar-check',
                'icon_color' => '#10b981',
                'link'  => route('admin.bookings'),
                'meta'  => [
                    'booking_id' => $booking->id,
                    'customer_name' => $customerName,
                    'therapist_name' => $therapistName,
                    'amount' => $booking->price,
                    'date' => $booking->meeting_date,
                ],
            ]
        );
    }

    /**
     * New Booking Notification for Therapist (Counsellor ke liye alag)
     */
    public static function newBookingForTherapist($booking)
    {
        $customerName = $booking->customer->name ?? 'A customer';
        
        return self::notify(
            'new_booking_therapist',
            'New Session Booking',
            "You have a new booking from {$customerName} on " . \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') . " at {$booking->meeting_slot}",
            [
                'icon'  => 'fas fa-calendar-check',
                'icon_color' => '#10b981',
                'link'  => route('counsellor.bookings'),
                'meta'  => [
                    'booking_id' => $booking->id,
                    'customer_name' => $customerName,
                    'date' => $booking->meeting_date,
                    'slot' => $booking->meeting_slot,
                    'amount' => $booking->price,
                ],
            ]
        );
    }

    /**
     * Booking Status Change Notification
     */
    public static function bookingStatusChanged($booking, $oldStatus, $newStatus)
    {
        $statusColors = [
            'confirmed' => '#3b82f6',
            'paid' => '#10b981',
            'completed' => '#a855f7',
            'cancelled' => '#ef4444',
            'rejected' => '#ef4444',
        ];

        return self::notify(
            'booking_status',
            'Booking Status Updated',
            "Booking #{$booking->id} status changed from " . ucfirst($oldStatus) . " to " . ucfirst($newStatus),
            [
                'icon'  => 'fas fa-sync',
                'icon_color' => $statusColors[$newStatus] ?? '#64748b',
                'link'  => route('admin.bookings.detail', $booking->id),
                'meta'  => [
                    'booking_id' => $booking->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ],
            ]
        );
    }

    /**
 * New User Registration Notification
 */
public static function userRegistered($user)
{
    return self::notify(
        'user_registration',
        'New User Registered',
        "{$user->name} has just signed up on the platform.",
        [
            'icon' => 'fas fa-user-plus',
            'icon_color' => '#3b82f6',
            'link' => route('admin.users'),
            'meta' => [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'email' => $user->email,
            ],
        ]
    );
}

    /**
     * Withdrawal Request Notification
     */
    public static function withdrawalRequest($withdrawal)
    {
        $therapistName = $withdrawal->therapistdetail->full_name ?? 'A counsellor';
        
        return self::notify(
            'withdrawal_request',
            'New Withdrawal Request',
            "{$therapistName} requested withdrawal of ₹" . number_format($withdrawal->amount, 2),
            [
                'icon'  => 'fas fa-money-bill-wave',
                'icon_color' => '#f59e0b',
                'link'  => route('admin.withdrawals'),
                'meta'  => [
                    'withdrawal_id' => $withdrawal->id,
                    'therapist_name' => $therapistName,
                    'amount' => $withdrawal->amount,
                    'bank_name' => $withdrawal->bank_name,
                ],
            ]
        );
    }

    /**
     * Payment Received Notification
     */
    public static function paymentReceived($payment)
    {
        return self::notify(
            'payment_received',
            'Payment Received',
            "Payment of ₹" . number_format($payment->amount, 2) . " received successfully.",
            [
                'icon'  => 'fas fa-credit-card',
                'icon_color' => '#10b981',
                'link'  => route('admin.payments'),
                'meta'  => [
                    'payment_id' => $payment->id,
                    'amount' => $payment->amount,
                    'booking_id' => $payment->booking_id,
                ],
            ]
        );
    }

    // Helper methods
    private static function getIconForType($type)
    {
        $icons = [
            'counsellor_registration' => 'fas fa-user-doctor',
            'new_booking' => 'fas fa-calendar-check',
            'new_booking_therapist' => 'fas fa-calendar-check',
            'booking_status' => 'fas fa-sync',
            'withdrawal_request' => 'fas fa-money-bill-wave',
            'payment_received' => 'fas fa-credit-card',
        ];
        return $icons[$type] ?? 'fas fa-bell';
    }

    private static function getColorForType($type)
    {
        $colors = [
            'counsellor_registration' => '#8b5cf6',
            'new_booking' => '#10b981',
            'new_booking_therapist' => '#10b981',
            'booking_status' => '#3b82f6',
            'withdrawal_request' => '#f59e0b',
            'payment_received' => '#10b981',
        ];
        return $colors[$type] ?? '#3b82f6';
    }
}