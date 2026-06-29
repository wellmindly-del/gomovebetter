<?php $__env->startSection('title', 'Payments'); ?>
<?php $__env->startSection('page_title', 'Payment & Transactions'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-credit-card"></i> All Transactions</h3>
        <div class="header-actions">
            <div class="summary-pills">
                <span class="summary-pill success">
                    <i class="fas fa-check-circle"></i> Success: <?php echo e($payments->where('status', 'success')->count()); ?>

                </span>
                <span class="summary-pill pending">
                    <i class="fas fa-clock"></i> Pending: <?php echo e($payments->where('status', 'pending')->count()); ?>

                </span>
                <span class="summary-pill failed">
                    <i class="fas fa-times-circle"></i> Failed: <?php echo e($payments->where('status', 'failed')->count()); ?>

                </span>
            </div>
        </div>
    </div>

            
    <div class="table-controls">
        <div class="controls-left">
            <div class="entries-wrapper">
                <select class="entries-select" onchange="window.location.href='?entries='+this.value+'&status=<?php echo e(request('status', 'all')); ?>'">
                    <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($num); ?>" <?php echo e(request('entries', 10) == $num ? 'selected' : ''); ?>><?php echo e($num); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <span class="entries-label">entries per page</span>
            </div>
        </div>
        <div class="controls-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search..." value="<?php echo e(request('search')); ?>" 
                    onkeyup="if(event.key==='Enter') window.location.href='?search='+this.value+'&status=<?php echo e(request('status', 'all')); ?>'">
            </div>
            <div class="export-buttons">
                <button class="btn-export" title="Copy" onclick="alert('Copy functionality')"><i class="fas fa-copy"></i></button>
                <button class="btn-export" title="Excel" onclick="alert('Excel export')"><i class="fas fa-file-excel"></i></button>
                <button class="btn-export" title="PDF" onclick="alert('PDF export')"><i class="fas fa-file-pdf"></i></button>
                <button class="btn-export" title="Print" onclick="window.print()"><i class="fas fa-print"></i></button>
                <button class="btn-export" title="CSV" onclick="alert('CSV export')"><i class="fas fa-file-csv"></i></button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>SR NO.</th>
                    <th>Payment ID</th>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="row-num"><?php echo e($payments->firstItem() + $loop->index); ?></span></td>
                    <td>
                        <span class="payment-id"><?php echo e($payment->payment_id ?? 'N/A'); ?></span>
                    </td>
                    <td>
                        <span class="booking-ref">#<?php echo e($payment->booking_id); ?></span>
                    </td>
                    <td>
                        <div class="user-cell-large">
                            <div class="user-avatar-md" style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 36px; height: 36px; font-size: 14px;">
                                <?php echo e(strtoupper(substr($payment->name ?? 'U', 0, 1))); ?>

                            </div>
                            <div>
                                <div class="user-name" style="font-size: 13px;"><?php echo e($payment->name ?? 'N/A'); ?></div>
                                <div class="user-email" style="font-size: 11px;"><?php echo e($payment->email ?? ''); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="amount-large"><?php echo e($payment->currency ?? 'INR'); ?> <?php echo e(number_format($payment->amount, 2)); ?></span>
                    </td>
                    <td>
                        <span class="method-badge">
                            <i class="fas fa-<?php echo e($payment->method == 'card' ? 'credit-card' : ($payment->method == 'upi' ? 'mobile-alt' : 'wallet')); ?>"></i>
                            <?php echo e(ucfirst($payment->method ?? 'Online')); ?>

                        </span>
                    </td>
                    <td>
                        <span class="tx-status-badge <?php echo e($payment->status); ?>">
                            <i class="fas fa-<?php echo e($payment->status == 'success' ? 'check' : ($payment->status == 'pending' ? 'clock' : 'times')); ?>"></i>
                            <?php echo e(ucfirst($payment->status)); ?>

                        </span>
                    </td>
                    <td>
                        <span class="date-text"><?php echo e($payment->paid_at ? $payment->paid_at->format('d M Y, h:i A') : 'N/A'); ?></span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon">💳</div>
                        <h4>No transactions found</h4>
                        <p>No payments recorded yet.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($payments->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($payments->links()); ?>

    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .summary-pills { display: flex; gap: 10px; }
    .summary-pill {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .summary-pill.success { background: #dcfce7; color: #166534; }
    .summary-pill.pending { background: #fef3c7; color: #92400e; }
    .summary-pill.failed { background: #fee2e2; color: #991b1b; }

    .payment-id {
        font-family: monospace;
        font-weight: 700;
        color: #0f172a;
        font-size: 13px;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .booking-ref {
        font-family: monospace;
        font-weight: 700;
        color: #3b82f6;
        font-size: 13px;
    }

    .amount-large {
        font-weight: 800;
        color: #0f172a;
        font-size: 15px;
    }

    .method-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #eff6ff;
        color: #3b82f6;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .tx-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }
    .tx-status-badge.success { background: #dcfce7; color: #166534; }
    .tx-status-badge.pending { background: #fef3c7; color: #92400e; }
    .tx-status-badge.failed { background: #fee2e2; color: #991b1b; }

    .user-cell-large { display: flex; align-items: center; gap: 10px; }
    .user-avatar-md { border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; }
    .user-name { font-weight: 700; color: #0f172a; }
    .user-email { color: #94a3b8; }

    .date-text { font-size: 13px; color: #64748b; }

    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h4 { color: #334155; margin-bottom: 8px; }
    .empty-state p { color: #94a3b8; font-size: 14px; }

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
.pagination-custom [aria-disabled="true"] .relative.inline-flex,
.pagination-custom span.relative.inline-flex.cursor-default {
    opacity: 0.25;
    cursor: not-allowed;
    background: #f8fafc !important;
    color: #cbd5e1 !important;
    border-color: #e2e8f0 !important;
    transform: none !important;
    box-shadow: none !important;
}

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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/payments/index.blade.php ENDPATH**/ ?>