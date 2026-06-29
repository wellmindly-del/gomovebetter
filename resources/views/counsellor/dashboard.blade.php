@extends('homenew.template.layout')

@section('title', 'Professional Dashboard')

@section('content')

<div class="ph-head" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
    <div class="wrap">
        <h1>Welcome, {{ Auth::user()->name }}</h1>
        <p>Manage your practice and client sessions.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 900px;">

        {{-- Approval Status Alert --}}
        @if($therapist && $therapist->aproovestatus === 'pending')
            <div class="alert alert-warning" style="background:#fff3cd; color:#856404; padding:16px 20px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:12px;">
                <span style="font-size:24px;">⏳</span>
                <div>
                    <strong>Profile Under Review</strong>
                    <p style="margin:0; font-size:14px;">Your application is being reviewed. You'll be notified once approved.</p>
                </div>
            </div>
        @endif

        @if($therapist && $therapist->aproovestatus === 'approved')
            <div class="alert alert-success" style="background:#d1fae5; color:#065f46; padding:16px 20px; border-radius:12px; margin-bottom:24px; display:flex; align-items:center; gap:12px;">
                <span style="font-size:24px;">✅</span>
                <div>
                    <strong>Profile Approved</strong>
                    <p style="margin:0; font-size:14px;">You are now visible to clients. Start accepting bookings!</p>
                </div>
            </div>
        @endif

        {{-- Wallet Balance Banner --}}
        @if($therapist)
        <div class="wallet-card">
            <div class="wallet-left">
                <span class="wallet-label">💰 Available Balance</span>
                <span class="wallet-amount">₹{{ number_format($therapist->wallet ?? 0, 2) }}</span>
                <span class="wallet-sub">Earned from completed sessions</span>
            </div>

             <div class="wallet-right">
                <a href="{{ route('counsellor.transactions') }}" class="earn-badge">📊 My Earnings</a>
            </div>

            <div class="wallet-right">
                <a href="{{ route('counsellor.withdrawals') }}" class="wallet-badge">Ready to Withdraw</a>
            </div>
        </div>
        @endif

        {{-- Stats Cards --}}
        <div class="dash-stats">
            <a href="{{ route('counsellor.bookings') }}">
            <div class="dash-stat-card" style="border-top:4px solid #1976d2;">
                <span class="dash-stat-num" style="color:#1976d2;">{{ $totalBookings }}</span>
                <span class="dash-stat-label">Total Sessions</span>
            </div>
            </a>

            <a href="{{ route('counsellor.bookings', ['status' => 'pending']) }}">
            <div class="dash-stat-card" style="border-top:4px solid #f59e0b;">
                <span class="dash-stat-num" style="color:#f59e0b;">{{ $pendingBookings }}</span>
                <span class="dash-stat-label">Pending Requests</span>
            </div>
            </a>

            <a href="{{ route('counsellor.bookings', ['status' => 'confirmed']) }}">
            <div class="dash-stat-card" style="border-top:4px solid #10b981;">
                <span class="dash-stat-num" style="color:#10b981;">{{ $confirmedBookings }}</span>
                <span class="dash-stat-label">Confirmed</span>
            </div>
            </a>

            <div class="dash-stat-card" style="border-top:4px solid #8b5cf6;">
                <span class="dash-stat-num" style="color:#8b5cf6;">{{ $therapist?->fee ? '₹'.$therapist->fee : 'Free' }}</span>
                <span class="dash-stat-label">Session Fee</span>
            </div>
        </div>

        {{-- Quick Actions --}}
        <h3 style="margin: 32px 0 16px; font-size: 20px;">Quick Actions</h3>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px;">
            <a href="{{ route('counsellor.profile') }}" class="action-card">
                <span style="font-size:32px;">👤</span>
                <strong>Edit Profile</strong>
                <span>Update your information</span>
            </a>
            <a href="{{ route('counsellor.availability') }}" class="action-card">
                <span style="font-size:32px;">📅</span>
                <strong>Availability</strong>
                <span>Manage your schedule</span>
            </a>
            <a href="{{ route('counsellor.bookings') }}" class="action-card">
                <span style="font-size:32px;">📋</span>
                <strong>Bookings</strong>
                <span>View all sessions</span>
            </a>
        </div>

        {{-- Average Rating Header --}}
<div class="rating-header" style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
    <div style="text-align: center;">
        <div style="font-size: 48px; font-weight: 800; color: #1a1a1a; line-height: 1;">{{ number_format($avgRating, 1) }}</div>
        <div style="font-size: 14px; color: #888;">out of 5</div>
    </div>
    <div style="flex: 1;">
        <div style="font-size: 24px; color: #f59e0b; margin-bottom: 4px;">
            @for($i=1; $i<=5; $i++)
                <span style="{{ $i <= round($avgRating) ? '' : 'color: #e0e0e0;' }}">★</span>
            @endfor
        </div>
        <div style="font-size: 14px; color: #666;">{{ $totalReviews }} reviews</div>
    </div>
</div>

{{-- Rating Bars --}}
<div class="rating-bars" style="margin-bottom: 24px;">
    @foreach($ratingStats as $star => $count)
        @php $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0; @endphp
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <span style="font-size: 13px; color: #666; width: 40px;">{{ $star }} star</span>
            <div style="flex: 1; height: 8px; background: #f0f0f0; border-radius: 4px; overflow: hidden;">
                <div style="width: {{ $percentage }}%; height: 100%; background: linear-gradient(90deg, #f59e0b, #fbbf24); border-radius: 4px; transition: width 0.5s;"></div>
            </div>
            <span style="font-size: 13px; color: #888; width: 30px; text-align: right;">{{ $count }}</span>
        </div>
    @endforeach
</div>

{{-- Individual Reviews --}}
<div class="reviews-list">
    @forelse($reviews as $review)
        <div style="padding: 20px; border-bottom: 1px solid #f0f0f0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700;">
                    {{ strtoupper(substr($review->customer->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight: 600; font-size: 14px;">{{ $review->customer->name ?? 'Anonymous' }} </div>


                    <div style="font-size: 12px; color: #888;">{{ $review->created_at->format('d M Y') }}</div>


                </div>
                <div style="margin-left: auto; font-size: 16px; color: #f59e0b;">
                    @for($i=1; $i<=5; $i++)
                        <span style="{{ $i <= $review->rating ? '' : 'color: #e0e0e0;' }}">★</span>
                    @endfor

                              {{-- Booking ID Badge --}}
                        @if($review->booking_id)
                            <span style="background: #f0f0f0; color: #666; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                                Booking #{{ $review->booking_id }}
                            </span>
                        @endif
                </div>
            </div>
            <p style="margin: 0; font-size: 14px; color: #555; line-height: 1.6;">{{ $review->review }}</p>

            
        </div>
    @empty
        <div style="text-align: center; padding: 40px; color: #888;">
            <div style="font-size: 48px; margin-bottom: 12px;">⭐</div>
            <p>No reviews yet</p>
        </div>
    @endforelse
</div>

{{ $reviews->links() }}

        {{-- Profile Summary --}}
        @if($therapist)
        <div class="profile-summary">
            <h3 style="margin-bottom: 16px;">Profile Summary</h3>
            <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                <div class="summary-item">
                    <span>Specialization</span>
                    <strong>{{ $therapist->specialization ?: 'Not set' }}</strong>
                </div>
                <div class="summary-item">
                    <span>Experience</span>
                    <strong>{{ $therapist->experience ?: 'Not set' }}</strong>
                </div>
                <div class="summary-item">
                    <span>Qualification</span>
                    <strong>{{ $therapist->qualification ?: 'Not set' }}</strong>
                </div>
                <div class="summary-item">
                    <span>Status</span>
                    <strong style="text-transform:capitalize; color: {{ $therapist->status === 1 ? '#10b981' : '#f59e0b' }};">
                      @if($therapist->status == 1)
    <span class="px-2 py-1 text-white rounded" style="color:white; background:#10b981;">
        Active
    </span>
@else
    <span class="px-2 py-1 text-white bg-red-500 rounded">
        Inactive
    </span>
@endif
                    </strong>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>

<style>
.dash-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}
.dash-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.dash-stat-num {
    display: block;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 4px;
}
.dash-stat-label {
    font-size: 13px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Premium Wallet Card */
.wallet-card {
    background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    border-radius: 20px;
    padding: 28px 32px;
    margin-bottom: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 40px rgba(16, 185, 129, 0.25), 
                0 4px 12px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.wallet-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 48px rgba(16, 185, 129, 0.35), 
                0 6px 16px rgba(0,0,0,0.1);
}
.wallet-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    pointer-events: none;
}
.wallet-left {
    display: flex;
    flex-direction: column;
    gap: 4px;
    z-index: 1;
}
.wallet-label {
    color: rgba(255,255,255,0.9);
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.3px;
}
.wallet-amount {
    color: #fff;
    font-size: 36px;
    font-weight: 800;
    line-height: 1.2;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.wallet-sub {
    color: rgba(255,255,255,0.75);
    font-size: 12px;
    margin-top: 2px;
}
.wallet-right {
    z-index: 1;
}
.wallet-badge {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.3);
    white-space: nowrap;
}

.earn-badge {
    background: rgba(31, 215, 202, 0.2);
    backdrop-filter: blur(10px);
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.3);
    white-space: nowrap;
}

.action-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 8px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.action-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}
.action-card strong {
    font-size: 16px;
    color: #1a1a1a;
}
.action-card span {
    font-size: 13px;
    color: #888;
}
.profile-summary {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.summary-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.summary-item span {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.summary-item strong {
    font-size: 15px;
    color: #333;
}

@media (max-width: 640px) {
    .dash-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    .wallet-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        padding: 22px;
    }
    .wallet-amount {
        font-size: 28px;
    }
}
</style>

@endsection