<?php $__env->startSection('title', 'My Withdrawals'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
    <div class="wrap">
        <h1>Withdrawals</h1>
        <p>Manage your earnings and bank transfers.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 1000px;">

        
        <div class="wallet-hero">
            <div class="wallet-hero-left">
                <span class="wallet-hero-label">Available Balance</span>
                <span class="wallet-hero-amount">₹<?php echo e(number_format($therapist->wallet ?? 0, 2)); ?></span>
                <span class="wallet-hero-sub">Minimum withdrawal: ₹100</span>
            </div>
            <?php if(!$pendingWithdrawal): ?>
            <a href="<?php echo e(route('counsellor.withdrawal.create')); ?>" class="wallet-hero-btn">
                <span>💸</span> Request Withdrawal
            </a>
        <?php else: ?>
           <span class="wallet-hero-btn disabled tooltip">
            <span>💸</span> Request Withdrawal

            <span class="tooltip-text">
                You cannot create a new withdrawal till you have 1 pending request already
            </span>
</span>
        <?php endif; ?>
        </div>

        
        <div class="withdrawal-stats">
            <div class="wstat-card pending">
                <span class="wstat-num"><?php echo e($withdrawals->where('status', 0)->count()); ?></span>
                <span class="wstat-label">Pending</span>
            </div>
            <div class="wstat-card approved">
                <span class="wstat-num"><?php echo e($withdrawals->where('status', 1)->count()); ?></span>
                <span class="wstat-label">Approved</span>
            </div>
            <div class="wstat-card rejected">
                <span class="wstat-num"><?php echo e($withdrawals->where('status', 2)->count()); ?></span>
                <span class="wstat-label">Rejected</span>
            </div>
            <div class="wstat-card total">
                <span class="wstat-num">₹<?php echo e(number_format($withdrawals->where('status', 1)->sum('amount'), 2)); ?></span>
                <span class="wstat-label">Total Paid</span>
            </div>
        </div>

        
        <div class="withdrawal-table-wrap">
            <h3 style="margin-bottom: 20px; font-size: 18px; color: #1f2937;">Withdrawal History</h3>
            
            <?php if($withdrawals->count() > 0): ?>
            <div class="table-responsive">
                <table class="withdrawal-table">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Bank</th>
                            <th>Account</th>
                            <th>IFSC</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $withdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong>₹<?php echo e(number_format($w->amount, 2)); ?></strong></td>
                            <td><?php echo e($w->bank_name); ?></td>
                            <td>****<?php echo e(substr($w->bank_account_number, -4)); ?></td>
                            <td><code><?php echo e($w->bank_ifsc_code); ?></code></td>
                            <td><?php echo e($w->created_at->format('d M Y')); ?></td>
                            <td>
                                <?php if($w->status == 0): ?>
                                    <span class="badge badge-pending">⏳ Pending</span>
                                <?php elseif($w->status == 1): ?>
                                    <span class="badge badge-approved">✅ Approved</span>
                                <?php else: ?>
                                    <span class="badge badge-rejected">❌ Rejected</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($w->status == 2 && $w->reject_reason): ?>
                                    <span class="hint-text" title="<?php echo e($w->reject_reason); ?>">Hover for reason</span>
                                <?php elseif($w->status == 1 && $w->action_at): ?>
                                    <span class="hint-text"><?php echo e($w->action_at->format('d M Y')); ?></span>
                                <?php else: ?>
                                    <span class="hint-text">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px;">
                <?php echo e($withdrawals->links()); ?>

            </div>
            <?php else: ?>
            <div class="empty-state">
                <span style="font-size: 48px;">🏦</span>
                <p>No withdrawal requests yet.</p>
                <a href="<?php echo e(route('counsellor.withdrawal.create')); ?>" class="wallet-hero-btn" style="padding: 10px 24px; font-size: 14px;">
                    Request your first withdrawal
                </a>
            </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<style>
.wallet-hero {
    background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    border-radius: 24px;
    padding: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    box-shadow: 0 20px 60px rgba(16, 185, 129, 0.25);
    position: relative;
    overflow: hidden;
}
.wallet-hero::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -5%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.wallet-hero-left {
    display: flex;
    flex-direction: column;
    gap: 6px;
    position: relative;
    z-index: 1;
}
.wallet-hero-label {
    color: rgba(255,255,255,0.9);
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.wallet-hero-amount {
    color: #fff;
    font-size: 42px;
    font-weight: 800;
    line-height: 1.1;
}
.wallet-hero-sub {
    color: rgba(255,255,255,0.75);
    font-size: 13px;
    margin-top: 4px;
}
.wallet-hero-btn {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.3);
    color: #fff;
    padding: 14px 28px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
    position: relative;
    z-index: 1;
    cursor: pointer;
}
.wallet-hero-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    color: #fff;
}

.withdrawal-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}
.wstat-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    border-top: 4px solid;
}
.wstat-card.pending { border-color: #f59e0b; }
.wstat-card.approved { border-color: #10b981; }
.wstat-card.rejected { border-color: #ef4444; }
.wstat-card.total { border-color: #8b5cf6; }
.wstat-num {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 4px;
}
.wstat-label {
    font-size: 12px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* .disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
} */

.tooltip {
    position: relative; 
    display: inline-block;
}

.tooltip-text {
    visibility: hidden;
    width: 260px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 8px;
    position: absolute;
    z-index: 1;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 12px;
}

.tooltip:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
}

.withdrawal-table-wrap {
    background: #fff;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
}
.table-responsive {
    overflow-x: auto;
}
.withdrawal-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.withdrawal-table th {
    text-align: left;
    padding: 14px 16px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #f3f4f6;
}
.withdrawal-table td {
    padding: 16px;
    border-bottom: 1px solid #f3f4f6;
    color: #374151;
    vertical-align: middle;
}
.withdrawal-table tr:hover td {
    background: #f9fafb;
}
.badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}
.badge-pending {
    background: #fef3c7;
    color: #92400e;
}
.badge-approved {
    background: #d1fae5;
    color: #065f46;
}
.badge-rejected {
    background: #fee2e2;
    color: #991b1b;
}
.hint-text {
    font-size: 12px;
    color: #9ca3af;
    cursor: help;
}
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
}
.empty-state p {
    margin: 16px 0 24px;
    font-size: 15px;
}

@media (max-width: 768px) {
    .wallet-hero {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        padding: 28px;
    }
    .wallet-hero-amount {
        font-size: 32px;
    }
    .withdrawal-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    .withdrawal-table {
        font-size: 13px;
    }
    .withdrawal-table th, .withdrawal-table td {
        padding: 12px;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/counsellor/withdrawals/index.blade.php ENDPATH**/ ?>