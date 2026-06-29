<?php $__env->startSection('title', 'Therapist Transactions - ' . $therapist->full_name); ?>

<?php $__env->startSection('page_title', 'Therapist Transactions'); ?>


<?php $__env->startSection('content'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-header">
    <div class="header-flex">
        <div>
            <h1>💰 <?php echo e($therapist->full_name); ?></h1>
            <p>Complete transaction history</p>
        </div>
        <a href="<?php echo e(route('admin.therapist.transactions')); ?>" class="back-btn">← All Transactions</a>
    </div>
</div>


<div class="therapist-profile-bar">
    <div class="tp-avatar"><?php echo e(substr($therapist->full_name, 0, 1)); ?></div>
    <div class="tp-info">
        <strong><?php echo e($therapist->full_name); ?></strong>
        <span><?php echo e($therapist->email); ?> • <?php echo e($therapist->specialization ?? 'No specialization'); ?></span>
    </div>
    <div class="tp-wallet">
        <span>Current Balance</span>
        <strong>₹<?php echo e(number_format($stats['current_balance'], 2)); ?></strong>
    </div>
</div>


<div class="tx-stats-row">
    <div class="tx-stat-box credit">
        <div class="tx-stat-icon">💵</div>
        <div class="tx-stat-info">
            <strong>₹<?php echo e(number_format($stats['total_earned'], 2)); ?></strong>
            <span>Total Earned</span>
        </div>
    </div>
    <div class="tx-stat-box debit">
        <div class="tx-stat-icon">🏦</div>
        <div class="tx-stat-info">
            <strong>₹<?php echo e(number_format($stats['total_withdrawn'], 2)); ?></strong>
            <span>Total Withdrawn</span>
        </div>
    </div>
    <div class="tx-stat-box net">
        <div class="tx-stat-icon">📊</div>
        <div class="tx-stat-info">
            <strong><?php echo e($stats['session_count']); ?></strong>
            <span>Sessions Completed</span>
        </div>
    </div>
</div>


<div class="tx-table-card">
    <div class="table-responsive">
        <table class="tx-table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Transaction</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Running Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $runningBalance = 0;
                    // Calculate running balance from oldest to newest
                    $allTx = \App\Models\TherapistEarning::where('therapist_id', $therapist->user_id)
                        ->orderBy('created_at', 'asc')
                        ->get();
                    $balanceMap = [];
                    foreach($allTx as $t) {
                        $runningBalance += $t->amount;
                        $balanceMap[$t->id] = $runningBalance;
                    }
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $isCredit = $tx->amount > 0;
                    $amount = abs($tx->amount);
                    
                    $desc = match($tx->keyword) {
                        'session_complete' => 'Session Completed',
                        'withdrawal' => 'Withdrawal to Bank',
                        'refund' => 'Refund Processed',
                        'bonus' => 'Bonus Credited',
                        default => ucfirst(str_replace('_', ' ', $tx->keyword))
                    };
                    
                    $icon = match($tx->keyword) {
                        'session_complete' => '🎯',
                        'withdrawal' => '🏦',
                        'refund' => '↩️',
                        'bonus' => '🎁',
                        default => '💰'
                    };
                ?>
                <tr>
                    <td>
                        <div class="tx-date">
                            <strong><?php echo e($tx->created_at->format('d M Y')); ?></strong>
                            <span><?php echo e($tx->created_at->format('h:i A')); ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="tx-type-cell">
                            <span class="tx-type-icon <?php echo e($isCredit ? 'icon-credit' : 'icon-debit'); ?>"><?php echo e($icon); ?></span>
                            <div>
                                <strong class="tx-type-label <?php echo e($isCredit ? 'text-credit' : 'text-debit'); ?>">
                                    <?php echo e($isCredit ? 'CREDITED' : 'DEBITED'); ?>

                                </strong>
                                <span class="tx-type-sub"><?php echo e($tx->payment_type ?? 'N/A'); ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="tx-desc">
                            <strong><?php echo e($desc); ?></strong>
                            <?php if($tx->booking): ?>
                            <span>Booking #<?php echo e($tx->booking->id); ?></span>
                            <?php endif; ?>
                            <?php if($tx->rel_id && $tx->keyword == 'withdrawal'): ?>
                            <span>Withdrawal Req #<?php echo e($tx->rel_id); ?></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span class="tx-amount <?php echo e($isCredit ? 'tx-amount-plus' : 'tx-amount-minus'); ?>">
                            <?php echo e($isCredit ? '+' : '-'); ?>₹<?php echo e(number_format($amount, 2)); ?>

                        </span>
                    </td>
                    <td>
                        <span class="tx-running-balance">
                            ₹<?php echo e(number_format($balanceMap[$tx->id] ?? 0, 2)); ?>

                        </span>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="tx-empty">
                        <span>📭</span>
                        <p>No transactions yet.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="tx-pagination">
        <?php echo e($transactions->links()); ?>

    </div>
</div>

<style>
.content-header { margin-bottom: 24px; }
.header-flex { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
.content-header h1 { font-size: 24px; font-weight: 700; color: #1f2937; margin-bottom: 4px; }
.content-header p { color: #6b7280; font-size: 14px; }
.back-btn {
    padding: 10px 20px;
    background: #f3f4f6;
    color: #4b5563;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s;
}
.back-btn:hover { background: #e5e7eb; }

.therapist-profile-bar {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border-radius: 16px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
    color: #fff;
}
.tp-avatar {
    width: 52px; height: 52px;
    background: linear-gradient(135deg, #d02245, #d23ab9);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; font-weight: 700;
}
.tp-info { flex: 1; }
.tp-info strong { display: block; font-size: 18px; margin-bottom: 4px; }
.tp-info span { font-size: 13px; color: #94a3b8; }
.tp-wallet {
    text-align: right;
    padding: 12px 20px;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    backdrop-filter: blur(10px);
}
.tp-wallet span { display: block; font-size: 12px; color: #94a3b8; }
.tp-wallet strong { font-size: 22px; font-weight: 700; }

.tx-stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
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

.tx-type-cell { display: flex; align-items: center; gap: 10px; }
.tx-type-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
}
.icon-credit { background: #d1fae5; }
.icon-debit { background: #fee2e2; }
.text-credit { color: #059669; }
.text-debit { color: #dc2626; }
.tx-type-label { display: block; font-size: 12px; font-weight: 700; }
.tx-type-sub { font-size: 11px; color: #9ca3af; }

.tx-running-balance {
    font-size: 14px;
    font-weight: 700;
    color: #1f2937;
    padding: 6px 12px;
    background: #f3f4f6;
    border-radius: 8px;
}

.tx-empty { text-align: center; padding: 60px 20px; color: #9ca3af; }
.tx-empty span { font-size: 48px; }
.tx-empty p { margin-top: 12px; font-size: 15px; }

.tx-pagination { padding: 20px; }

@media (max-width: 768px) {
    .tx-stats-row { grid-template-columns: 1fr; }
    .therapist-profile-bar { flex-direction: column; text-align: center; }
    .tp-wallet { text-align: center; }
    .header-flex { flex-direction: column; align-items: flex-start; }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/transactions/detail.blade.php ENDPATH**/ ?>