<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TherapistReview extends Model
{
    protected $fillable = [
        'booking_id',
        'therapist_id',
        'customer_id',
        'rating',
        'review',
        'is_visible',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function booking()
    {
        return $this->belongsTo(TherapyBooking::class, 'booking_id');
    }

    public function therapist()
    {
        return $this->belongsTo(User::class, 'therapist_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get star rating as HTML
     */
    public function getStarsHtmlAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->rating 
                ? '<span class="star filled">★</span>' 
                : '<span class="star">★</span>';
        }
        return $stars;
    }
}