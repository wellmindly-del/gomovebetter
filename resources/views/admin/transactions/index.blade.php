@extends('admin.template.layout')

@section('title', 'Therapist Transactions')
@section('page_title', 'Therapist Transactions')


@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-header">
    <h1>💰 Therapist Transactions</h1>
    <p>Complete earnings & withdrawal history</p>
</div>

{{-- Stats Row --}}
<div class="tx-stats-row">
    <div class="tx-stat-box credit">
        <div class="tx-stat-icon">📈</div>
        <div class="tx-stat-info">
            <strong>₹{{ number_format($stats['total_credit'], 2) }}</strong>
            <span>Total Credited</span>
        </div>
    </div>
    <div class="tx-stat-box debit">
        <div class="tx-stat-icon">📉</div>
        <div class="tx-stat-info">
            <strong>₹{{ number_format($stats['total_debit'], 2) }}</strong>
            <span>Total Debited</span>
        </div>
    </div>
   {{-- <div class="tx-stat-box net">
        <div class="tx-stat-icon">💵</div>
        <div class="tx-stat-info">
            <strong>₹{{ number_format($stats['net_payout'], 2) }}</strong>
            <span>Net in System</span>
        </div>
    </div> --}}
    <div class="tx-stat-box count">
        <div class="tx-stat-icon">📝</div>
        <div class="tx-stat-info">
            <strong>{{ number_format($stats['total_count']) }}</strong>
            <span>Total Records</span>
        </div>
    </div>
</div>

{{-- Filters --}}
{{-- <div class="tx-filters">
    <form method="GET" action="{{ route('admin.therapist.transactions') }}" class="tx-filter-form">
        <div class="filter-group">
            <select name="type" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="credit" {{ request('type') == 'credit' ? 'selected' : '' }}>Credits Only</option>
                <option value="debit" {{ request('type') == 'debit' ? 'selected' : '' }}>Debits Only</option>
            </select>
        </div>
        <div class="filter-group">
            <select name="therapist_id" onchange="this.form.submit()">
                <option value="">All Professional</option>
                @foreach($therapists as $t)
                <option value="{{ $t->user_id }}" {{ request('therapist_id') == $t->user_id ? 'selected' : '' }}>
                    {{ $t->first_name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="filter-group search-group">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search therapist...">
            <button type="submit">🔍</button>
        </div>
        @if(request()->hasAny(['type','therapist_id','search']))
        <a href="{{ route('admin.therapist.transactions') }}" class="clear-btn">Clear</a>
        @endif
    </form>
</div> --}}

{{-- Table --}}
<div class="tx-table-card">
    <div class="table-responsive">
        <table class="tx-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Professional</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Balance After</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                @php
                    $isCredit = $tx->amount > 0;
                    $amount = abs($tx->amount);
                    $typeLabel = $isCredit ? 'CREDIT' : 'DEBIT';
                    $typeClass = $isCredit ? 'tx-type-credit' : 'tx-type-debit';
                    
                    // Description based on keyword
                    $desc = match($tx->keyword) {
                        'session_complete' => 'Session Completed',
                        'withdrawal' => 'Withdrawal Request',
                        'refund' => 'Refund Processed',
                        'bonus' => 'Bonus Added',
                        default => ucfirst(str_replace('_', ' ', $tx->keyword))
                    };
                @endphp
                <tr>
                    <td>
                        <div class="tx-date">
                            <strong>{{ $tx->created_at->format('d M Y') }}</strong>
                            <span>{{ $tx->created_at->format('h:i A') }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="tx-therapist">
                            <div class="tx-avatar">{{ substr($tx->therapist?->full_name ?? 'T', 0, 1) }}</div>
                            <div>
                                <strong>{{ $tx->therapist?->full_name ?? 'Unknown' }}</strong>
                                <span>{{ $tx->therapist?->email ?? '' }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="tx-badge {{ $typeClass }}">
                            {{ $isCredit ? '⬇' : '⬆' }} {{ $typeLabel }}
                        </span> 
                    </td>
                    <td>
                        <div class="tx-desc">
                            <strong>{{ $desc }}</strong>
                            @if($tx->booking)
                            <span>Booking #{{ $tx->booking->id }}</span>
                            @endif
                            @if($tx->payment_type)
                            <span class="tx-payment-type">{{ $tx->payment_type }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="tx-amount {{ $isCredit ? 'tx-amount-plus' : 'tx-amount-minus' }}">
                            {{ $isCredit ? '+' : '-' }}₹{{ number_format($amount, 2) }}
                        </span>
                    </td>
                    <td>
                        <span class="tx-balance">₹{{ number_format($tx->therapist?->wallet ?? 0, 2) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('admin.therapist.transactions.detail', $tx->therapist_id) }}" class="tx-view-btn">
                            View All
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="tx-empty">
                        <span>📭</span>
                        <p>No transactions found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- <div class="tx-pagination">
        {{ $transactions->appends(request()->query())->links() }}
    </div> -->


    @if($transactions->hasPages())
    <div class="pagination-custom">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

<style>
.content-header { margin-bottom: 24px; }
.content-header h1 { font-size: 26px; font-weight: 700; color: #1f2937; margin-bottom: 4px; }
.content-header p { color: #6b7280; font-size: 14px; }

.tx-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.tx-stat-box {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    border-left: 4px solid;
}
.tx-stat-box.credit { border-color: #10b981; }
.tx-stat-box.debit { border-color: #ef4444; }
.tx-stat-box.net { border-color: #3b82f6; }
.tx-stat-box.count { border-color: #8b5cf6; }
.tx-stat-icon {
    width: 44px; height: 44px;
    background: #f3f4f6;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
}
.tx-stat-info { display: flex; flex-direction: column; }
.tx-stat-info strong { font-size: 20px; font-weight: 700; color: #1f2937; }
.tx-stat-info span { font-size: 12px; color: #6b7280; }

.tx-filters { margin-bottom: 20px; }
.tx-filter-form {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}
.filter-group select, .filter-group input {
    padding: 10px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 14px;
    background: #fff;
    color: #374151;
    cursor: pointer;
    min-width: 160px;
}
.filter-group select:focus, .filter-group input:focus {
    outline: none;
    border-color: #3b82f6;
}
.search-group {
    display: flex;
    gap: 0;
}
.search-group input {
    border-radius: 10px 0 0 10px;
    border-right: none;
    min-width: 200px;
}
.search-group button {
    padding: 10px 14px;
    background: #3b82f6;
    color: #fff;
    border: none;
    border-radius: 0 10px 10px 0;
    cursor: pointer;
    font-size: 14px;
}
.clear-btn {
    padding: 10px 18px;
    background: #fef2f2;
    color: #991b1b;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.tx-table-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    overflow: hidden;
}
.tx-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.tx-table th {
    text-align: left;
    padding: 16px;
    background: #f9fafb;
    color: #6b7280;
    font-weight: 600;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e5e7eb;
}
.tx-table td {
    padding: 16px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}
.tx-table tr:hover td { background: #fafafa; }

.tx-date strong { display: block; color: #1f2937; font-size: 13px; }
.tx-date span { font-size: 12px; color: #9ca3af; }

.tx-therapist { display: flex; align-items: center; gap: 10px; }
.tx-avatar {
    width: 36px; height: 36px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 14px;
}
.tx-therapist div strong { display: block; font-size: 13px; color: #1f2937; }
.tx-therapist div span { font-size: 11px; color: #9ca3af; }

.tx-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
}
.tx-type-credit { background: #d1fae5; color: #065f46; }
.tx-type-debit { background: #fee2e2; color: #991b1b; }

.tx-desc strong { display: block; font-size: 13px; color: #374151; }
.tx-desc span { font-size: 11px; color: #9ca3af; }
.tx-payment-type {
    display: inline-block;
    margin-top: 4px;
    padding: 2px 8px;
    background: #f3f4f6;
    border-radius: 4px;
    font-size: 10px;
    color: #6b7280;
    text-transform: uppercase;
}

.tx-amount { font-size: 15px; font-weight: 700; }
.tx-amount-plus { color: #059669; }
.tx-amount-minus { color: #dc2626; }
.tx-balance { font-size: 13px; color: #6b7280; font-weight: 500; }

.tx-view-btn {
    padding: 8px 14px;
    background: #f3f4f6;
    color: #4b5563;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.2s;
}
.tx-view-btn:hover { background: #e5e7eb; color: #1f2937; }

.tx-empty {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
}
.tx-empty span { font-size: 48px; }
.tx-empty p { margin-top: 12px; font-size: 15px; }

.tx-pagination { padding: 20px; }

@media (max-width: 1024px) {
    .tx-stats-row { grid-template-columns: repeat(2, 1fr); }
    .tx-table { font-size: 13px; }
    .tx-table th, .tx-table td { padding: 12px; }
}
@media (max-width: 640px) {
    .tx-filter-form { flex-direction: column; align-items: stretch; }
    .filter-group select, .filter-group input { width: 100%; }
}




/* ===== OCEAN TEAL GLOW PAGINATION ===== */
.pagination-custom {
    margin-top: 32px;
    display: flex;
    justify-content: flex-end;
}

.pagination-custom nav {
    display: flex;
    align-items: center;
}

.pagination-custom .sm\:hidden {
    display: none !important;
}

.pagination-custom .hidden.sm\:flex-1 {
    display: flex !important;
    flex: 1;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

.pagination-custom .text-sm.text-gray-700,
.pagination-custom .text-sm.dark\:text-gray-400 {
    font-size: 13px;
    font-weight: 500;
    color: #94a3b8 !important;
    margin: 0;
}

.pagination-custom .text-sm .font-medium {
    color: #0f172a;
    font-weight: 700;
}

.pagination-custom .relative.z-0 {
    display: flex;
    gap: 10px;
    box-shadow: none !important;
    border-radius: 0 !important;
    padding: 6px;
}

.pagination-custom .relative.inline-flex {
    display: flex !important;
    align-items: center;
    justify-content: center;
    min-width: 46px;
    height: 46px;
    padding: 0 16px;
    font-size: 14px;
    font-weight: 600;
    color: #475569 !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: 
        0 2px 4px rgba(0,0,0,0.02),
        0 4px 8px rgba(0,0,0,0.01) !important;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    text-decoration: none;
    margin: 0 !important;
    position: relative;
    overflow: hidden;
}

.pagination-custom .-ml-px {
    margin-left: 0 !important;
}

.pagination-custom .relative.inline-flex svg {
    width: 18px;
    height: 18px;
    color: #64748b;
    transition: all 0.3s;
}

/* HOVER - Teal Glow */
.pagination-custom a.relative.inline-flex:hover {
    background: #ffffff !important;
    color: #0f172a !important;
    border-color: #5eead4 !important;
    transform: translateY(-4px);
    box-shadow: 
        0 0 0 1px rgba(20, 184, 166, 0.15),
        0 8px 20px -4px rgba(20, 184, 166, 0.15),
        0 16px 40px -8px rgba(20, 184, 166, 0.08) !important;
    z-index: 10 !important;
}

.pagination-custom a.relative.inline-flex:hover svg {
    color: #0d9488;
}

/* ACTIVE - Ocean Gradient Glow */
.pagination-custom [aria-current="page"] .relative.inline-flex,
.pagination-custom span[aria-current="page"] .relative.inline-flex,
.pagination-custom .cursor-default[aria-current="page"] {
    background: linear-gradient(135deg, #0d9488 0%, #06b6d4 50%, #3b82f6 100%) !important;
    color: #ffffff !important;
    border-color: transparent !important;
    font-weight: 700 !important;
    box-shadow: 
        0 0 0 1px rgba(6, 182, 212, 0.3),
        0 4px 20px rgba(6, 182, 212, 0.3),
        0 8px 40px rgba(6, 182, 212, 0.2),
        0 0 60px rgba(6, 182, 212, 0.1) !important;
    transform: translateY(-4px) scale(1.05);
    z-index: 20 !important;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

/* Shimmer */
.pagination-custom [aria-current="page"] .relative.inline-flex::before,
.pagination-custom span[aria-current="page"] .relative.inline-flex::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shimmer 2s infinite;
    pointer-events: none;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* DISABLED */
/* .pagination-custom [aria-disabled="true"] .relative.inline-flex,
.pagination-custom span.relative.inline-flex.cursor-default {
    opacity: 0.25;
    cursor: not-allowed;
    background: #f8fafc !important;
    color: #cbd5e1 !important;
    border-color: #e2e8f0 !important;
    transform: none !important;
    box-shadow: none !important;
} */

/* PREV / NEXT */
.pagination-custom .relative.z-0 > span:first-child .relative.inline-flex,
.pagination-custom .relative.z-0 > a:first-child .relative.inline-flex,
.pagination-custom .relative.z-0 > span:last-child .relative.inline-flex,
.pagination-custom .relative.z-0 > a:last-child .relative.inline-flex {
    padding: 0 22px;
    font-weight: 700;
    background: #f8fafc !important;
}

.pagination-custom .relative.z-0 > a:first-child .relative.inline-flex:hover,
.pagination-custom .relative.z-0 > a:last-child .relative.inline-flex:hover {
    background: #ffffff !important;
}

/* CLICK */
.pagination-custom a.relative.inline-flex:active {
    transform: translateY(-1px) scale(0.97);
    transition-duration: 0.1s;
}

.pagination-custom .rounded-l-md,
.pagination-custom .rounded-r-md {
    border-radius: 14px !important;
}

.pagination-custom .focus\:ring,
.pagination-custom .focus\:outline-none {
    outline: none !important;
    box-shadow: none !important;
}

.pagination-custom .dark\:bg-gray-800,
.pagination-custom .dark\:border-gray-600,
.pagination-custom .dark\:text-gray-300,
.pagination-custom .dark\:text-gray-400,
.pagination-custom .dark\:text-gray-600 {
    background: #ffffff !important;
    border-color: #e2e8f0 !important;
    color: #475569 !important;
}

@media (max-width: 640px) {
    .pagination-custom { justify-content: center; }
    .pagination-custom .hidden.sm\:flex-1 { flex-direction: column; gap: 12px; }
    .pagination-custom .relative.inline-flex {
        min-width: 40px; height: 40px; padding: 0 12px;
        font-size: 12px; border-radius: 12px !important;
    }
}
</style>

@endsection