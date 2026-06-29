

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
                        <div class="user-avatar-md" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <?php echo e(strtoupper(substr($payment->name ?? 'U', 0, 1))); ?>

                        </div>
                        <div>
                            <div class="user-name"><?php echo e($payment->name ?? 'N/A'); ?></div>
                            <div class="user-email"><?php echo e($payment->email ?? ''); ?></div>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="amount-large">
                        <?php echo e($payment->currency ?? 'INR'); ?> <?php echo e(number_format($payment->amount, 2)); ?>

                    </span>
                </td>
                <td>
                    <span class="tx-status-badge <?php echo e($payment->status); ?>">
                        <i class="fas fa-<?php echo e($payment->status == 'success' ? 'check' : ($payment->status == 'pending' ? 'clock' : 'times')); ?>"></i>
                        <?php echo e(ucfirst($payment->status)); ?>

                    </span>
                </td>
                <td>
                    <span class="date-text">
                        <?php echo e($payment->created_at ? $payment->created_at->format('d M Y, h:i A') : 'N/A'); ?>

                    </span>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="empty-state">
                    <div class="empty-icon">💳</div>
                    <h4>No transactions found</h4>
                    <p>No payments match your filters.</p>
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
<?php endif; ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/payments/table.blade.php ENDPATH**/ ?>