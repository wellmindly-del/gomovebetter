<?php $__env->startSection('title', 'My Transactions'); ?>

<?php $__env->startSection('content'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="ph-head" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
    <div class="wrap">
        <h1 style="color: #fff;">My Earnings</h1>
        <p style="color: #94a3b8;">Complete transaction history & balance</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 900px;">

        
        <div class="my-wallet-hero">
            <div class="mwh-left">
                <span>Available Balance</span>
                <strong>₹<?php echo e(number_format($therapist->wallet ?? 0, 2)); ?></strong>
            </div>
            <div class="mwh-right">
                <div class="mwh-stat">
                    <span>Earned</span>
                    <strong>₹<?php echo e(number_format($stats['total_earned'], 2)); ?></strong>
                </div>
                <div class="mwh-stat">
                    <span>Withdrawn</span>
                    <strong>₹<?php echo e(number_format($stats['total_withdrawn'], 2)); ?></strong>
                </div>
            </div>
        </div>

        
        <div class="tx-filter-tabs">
            <a href="<?php echo e(route('counsellor.transactions')); ?>" class="tx-tab <?php echo e(!request('type') ? 'active' : ''); ?>">All</a>
            <a href="?type=credit" class="tx-tab <?php echo e(request('type') == 'credit' ? 'active' : ''); ?>">Credits</a>
            <a href="?type=debit" class="tx-tab <?php echo e(request('type') == 'debit' ? 'active' : ''); ?>">Debits</a>
        </div>

        
        <div class="my-timeline">
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $isCredit = $tx->amount > 0;
                $amount = abs($tx->amount);
                
                $desc = match($tx->keyword) {
                    'session_complete' => 'Session Completed',
                    'withdrawal' => 'Withdrawal to Bank',
                    'refund' => 'Refund',
                    'bonus' => 'Bonus',
                    default => ucfirst(str_replace('_', ' ', $tx->keyword))
                };
                
                $icon = match($tx->keyword) {
                    'session_complete' => '🎯',
                    'withdrawal' => '🏦',
                    'refund' => '↩️',
                    'bonus' => '🎁',
                    default => '💰'
                };
                
                $color = $isCredit ? '#10b981' : '#ef4444';
                $bg = $isCredit ? '#ecfdf5' : '#fef2f2';
            ?>
            <div class="timeline-item">
                <div class="tl-icon" style="background: <?php echo e($bg); ?>; color: <?php echo e($color); ?>;">
                    <?php echo e($icon); ?>

                </div>
                <div class="tl-content">
                    <div class="tl-header">
                        <strong><?php echo e($desc); ?></strong>
                        <span class="tl-amount <?php echo e($isCredit ? 'tl-plus' : 'tl-minus'); ?>">
                            <?php echo e($isCredit ? '+' : '-'); ?>₹<?php echo e(number_format($amount, 2)); ?>

                        </span>
                    </div>
                    <div class="tl-meta">
                        <span><?php echo e($tx->created_at->format('d M Y • h:i A')); ?></span>
                        <?php if($tx->booking): ?>
                        <span>Booking #<?php echo e($tx->booking->id); ?></span>
                        <?php endif; ?>
                        <?php if($tx->keyword == 'withdrawal'): ?>
                        <span>Withdrawal #<?php echo e($tx->rel_id); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if($tx->payment_type): ?>
                    <div class="tl-type"><?php echo e($tx->payment_type); ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="tl-empty">
                <span>📭</span>
                <p>No transactions yet.</p>
                <p style="font-size: 13px; color: #9ca3af; margin-top: 4px;">Complete a session to see earnings here.</p>
            </div>
            <?php endif; ?>
        </div>

        <div style="margin-top: 20px;">
            <?php echo e($transactions->appends(request()->query())->links()); ?>

        </div>

    </div>
</section>

<style>
.my-wallet-hero {
    background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    border-radius: 24px;
    padding: 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    box-shadow: 0 20px 60px rgba(16, 185, 129, 0.25);
    position: relative;
    overflow: hidden;
    color: #fff;
}
.my-wallet-hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 200px; height: 200px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.mwh-left { position: relative; z-index: 1; }
.mwh-left span {
    font-size: 13px;
    color: rgba(255,255,255,0.85);
    text-transform: uppercase;
    letter-spacing: 1px;
}
.mwh-left strong {
    display: block;
    font-size: 36px;
    font-weight: 800;
    margin-top: 4px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.mwh-right {
    display: flex;
    gap: 24px;
    position: relative;
    z-index: 1;
}
.mwh-stat {
    text-align: center;
    padding: 12px 20px;
    background: rgba(255,255,255,0.15);
    border-radius: 12px;
    backdrop-filter: blur(10px);
}
.mwh-stat span {
    display: block;
    font-size: 11px;
    color: rgba(255,255,255,0.8);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.mwh-stat strong {
    display: block;
    font-size: 18px;
    font-weight: 700;
    margin-top: 4px;
}

.tx-filter-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
}
.tx-tab {
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #6b7280;
    background: #fff;
    text-decoration: none;
    border: 1px solid #e5e7eb;
    transition: all 0.2s;
}
.tx-tab:hover { background: #f9fafb; }
.tx-tab.active {
    background: #1f2937;
    color: #fff;
    border-color: #1f2937;
}

.my-timeline {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.timeline-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    transition: all 0.2s;
}
.timeline-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}
.tl-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
}
.tl-content { flex: 1; }
.tl-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
}
.tl-header strong { font-size: 15px; color: #1f2937; }
.tl-amount { font-size: 16px; font-weight: 700; }
.tl-plus { color: #059669; }
.tl-minus { color: #dc2626; }
.tl-meta {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.tl-meta span {
    font-size: 12px;
    color: #9ca3af;
    padding: 4px 10px;
    background: #f9fafb;
    border-radius: 6px;
}
.tl-type {
    display: inline-block;
    margin-top: 8px;
    padding: 4px 12px;
    background: #f3f4f6;
    border-radius: 6px;
    font-size: 11px;
    color: #6b7280;
    text-transform: uppercase;
    font-weight: 600;
}

.tl-empty {
    text-align: center;
    padding: 60px 20px;
    color: #9ca3af;
    background: #fff;
    border-radius: 16px;
}
.tl-empty span { font-size: 48px; }
.tl-empty p { margin-top: 12px; font-size: 15px; }

@media (max-width: 640px) {
    .my-wallet-hero { flex-direction: column; gap: 20px; text-align: center; }
    .mwh-right { width: 100%; justify-content: center; }
    .mwh-left strong { font-size: 28px; }
    .timeline-item { padding: 16px; }
    .tl-header { flex-direction: column; align-items: flex-start; gap: 8px; }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/counsellor/transactions.blade.php ENDPATH**/ ?>