

<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>SR NO.</th>
                <th>Payment ID</th>
                <th>Booking</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td><span class="row-num">{{ $payments->firstItem() + $loop->index }}</span></td>
                <td>
                    <span class="payment-id">{{ $payment->payment_id ?? 'N/A' }}</span>
                </td>
                <td>
                    <span class="booking-ref">#{{ $payment->booking_id }}</span>
                </td>
                <td>
                    <div class="user-cell-large">
                        <div class="user-avatar-md" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            {{ strtoupper(substr($payment->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="user-name">{{ $payment->name ?? 'N/A' }}</div>
                            <div class="user-email">{{ $payment->email ?? '' }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="amount-large">
                        {{ $payment->currency ?? 'INR' }} {{ number_format($payment->amount, 2) }}
                    </span>
                </td>
                <td>
                    <span class="tx-status-badge {{ $payment->status }}">
                        <i class="fas fa-{{ $payment->status == 'success' ? 'check' : ($payment->status == 'pending' ? 'clock' : 'times') }}"></i>
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td>
                    <span class="date-text">
                        {{ $payment->created_at ? $payment->created_at->format('d M Y, h:i A') : 'N/A' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-state">
                    <div class="empty-icon">💳</div>
                    <h4>No transactions found</h4>
                    <p>No payments match your filters.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($payments->hasPages())
<div class="pagination-custom">
    {{ $payments->links() }}
</div>
@endif