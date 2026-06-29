<?php $__env->startSection('title', 'Coupons'); ?>

<?php $__env->startSection('content'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-header">
    <h1>🎫 Coupons</h1>
    <p>Manage discount codes for customers</p>
</div>


<div class="cp-stats-row">
    <div class="cp-stat-box">
        <span class="cp-icon">🎫</span>
        <div>
            <strong><?php echo e($stats['total']); ?></strong>
            <span>Total</span>
        </div>
    </div>
    <div class="cp-stat-box active">
        <span class="cp-icon">✅</span>
        <div>
            <strong><?php echo e($stats['active']); ?></strong>
            <span>Active</span>
        </div>
    </div>
    <div class="cp-stat-box expired">
        <span class="cp-icon">❌</span>
        <div>
            <strong><?php echo e($stats['expired']); ?></strong>
            <span>Expired/Used</span>
        </div>
    </div>
    <div class="cp-stat-box used">
        <span class="cp-icon">🔥</span>
        <div>
            <strong><?php echo e($stats['total_used']); ?></strong>
            <span>Times Used</span>
        </div>
    </div>
</div>


<div class="cp-actions">
    <a href="<?php echo e(route('admin.coupon.create')); ?>" class="cp-btn-primary">
        + Create New Coupon
    </a>
</div>


<div class="cp-table-card">
    <div class="table-responsive">
        <table class="cp-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Usage</th>
                    <th>Valid Period</th>
                    <th>Status</th>
                    <th>Once/User</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coupon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $isExpired = ($coupon->end_date && now()->gt($coupon->end_date)) 
                              || $coupon->used_count >= $coupon->usage_limit;
                ?>
                <tr>
                    <td>
                        <code class="cp-code"><?php echo e($coupon->code); ?></code>
                    </td>
                    <td>
                        <strong class="cp-discount"><?php echo e($coupon->discount_percent); ?>%</strong>
                    </td>
                    <td>
                        <div class="cp-usage">
                            <span><?php echo e($coupon->used_count); ?> / <?php echo e($coupon->usage_limit); ?></span>
                            <div class="cp-progress">
                                <div class="cp-progress-bar" style="width: <?php echo e(min(100, ($coupon->used_count / $coupon->usage_limit) * 100)); ?>%"></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="cp-dates">
                            <span><?php echo e($coupon->start_date ? $coupon->start_date->format('d M Y') : 'Now'); ?></span>
                            <span>→ <?php echo e($coupon->end_date ? $coupon->end_date->format('d M Y') : 'No expiry'); ?></span>
                        </div>
                    </td>
                    <td>
                        <?php if($isExpired): ?>
                            <span class="cp-badge cp-badge-expired">Expired</span>
                        <?php elseif($coupon->status): ?>
                            <span class="cp-badge cp-badge-active">Active</span>
                        <?php else: ?>
                            <span class="cp-badge cp-badge-inactive">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($coupon->once_per_user): ?>
                            <span class="cp-badge cp-badge-yes">Yes</span>
                        <?php else: ?>
                            <span class="cp-badge cp-badge-no">No</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="cp-action-btns">
                            <form action="<?php echo e(route('admin.coupon.toggle', $coupon->id)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="cp-btn-toggle" title="Toggle status">
                                    <?php echo e($coupon->status ? '🚫' : '✅'); ?>

                                </button>
                            </form>
                            <?php if($coupon->used_count == 0): ?>
                            <form action="<?php echo e(route('admin.coupon.delete', $coupon->id)); ?>" method="POST" style="display:inline;" 
                                  onsubmit="return confirmDelete(event)">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="cp-btn-delete" title="Delete">🗑️</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="cp-empty">
                        <span>🎫</span>
                        <p>No coupons yet.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination-custom">
        <?php echo e($coupons->links()); ?>                     
    </div>

</div>

<script>
function confirmDelete(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Delete Coupon?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: {
            popup: 'premium-modal',
            confirmButton: 'swal-btn swal-btn-reject',
            cancelButton: 'swal-btn swal-btn-cancel'
        }
    }).then((result) => {
        if (result.isConfirmed) e.target.submit();
    });
    return false;
}

// Flash messages
<?php if(session('success')): ?>
Swal.fire({
    toast: true, position: 'top-end', icon: 'success',
    title: '<?php echo e(session('success')); ?>', showConfirmButton: false,
    timer: 4000, timerProgressBar: true,
    background: '#ecfdf5', color: '#065f46', iconColor: '#10b981',
    customClass: { popup: 'premium-toast premium-toast-success' }
});
<?php endif; ?>
<?php if(session('error')): ?>
Swal.fire({
    toast: true, position: 'top-end', icon: 'error',
    title: '<?php echo e(session('error')); ?>', showConfirmButton: false,
    timer: 4000, timerProgressBar: true,
    background: '#fef2f2', color: '#991b1b', iconColor: '#ef4444',
    customClass: { popup: 'premium-toast premium-toast-error' }
});
<?php endif; ?>
</script>

<style>
.content-header { margin-bottom: 24px; }
.content-header h1 { font-size: 26px; font-weight: 700; color: #1f2937; }
.content-header p { color: #6b7280; font-size: 14px; }

.cp-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.cp-stat-box {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    border-left: 4px solid #e5e7eb;
}
.cp-stat-box.active { border-color: #10b981; }
.cp-stat-box.expired { border-color: #ef4444; }
.cp-stat-box.used { border-color: #f59e0b; }
.cp-icon {
    width: 44px; height: 44px;
    background: #f3f4f6;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
}
.cp-stat-box div { display: flex; flex-direction: column; }
.cp-stat-box strong { font-size: 22px; font-weight: 700; color: #1f2937; }
.cp-stat-box span { font-size: 12px; color: #6b7280; }

.cp-actions { margin-bottom: 20px; }
.cp-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    box-shadow: 0 4px 16px rgba(16,185,129,0.25);
    transition: all 0.2s;
}
.cp-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16,185,129,0.35);
}

.cp-table-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    overflow: hidden;
}
.cp-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.cp-table th {
    text-align: left;
    padding: 16px;
    background: #f9fafb;
    color: #6b7280;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e5e7eb;
}
.cp-table td {
    padding: 16px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}
.cp-table tr:hover td { background: #fafafa; }

.cp-code {
    padding: 8px 16px;
    background: #1f2937;
    color: #fff;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1px;
}
.cp-discount { color: #059669; font-size: 18px; }

.cp-usage { display: flex; flex-direction: column; gap: 6px; }
.cp-usage span { font-size: 13px; color: #6b7280; }
.cp-progress {
    width: 100px;
    height: 6px;
    background: #e5e7eb;
    border-radius: 999px;
    overflow: hidden;
}
.cp-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #34d399);
    border-radius: 999px;
    transition: width 0.3s;
}

.cp-dates { display: flex; flex-direction: column; gap: 2px; }
.cp-dates span { font-size: 13px; color: #4b5563; }

.cp-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}
.cp-badge-active { background: #d1fae5; color: #065f46; }
.cp-badge-inactive { background: #f3f4f6; color: #6b7280; }
.cp-badge-expired { background: #fee2e2; color: #991b1b; }
.cp-badge-yes { background: #dbeafe; color: #1e40af; }
.cp-badge-no { background: #f3f4f6; color: #9ca3af; }

.cp-action-btns { display: flex; gap: 8px; }
.cp-btn-toggle, .cp-btn-delete {
    padding: 8px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 16px;
    background: #f3f4f6;
    transition: all 0.2s;
}
.cp-btn-toggle:hover { background: #e5e7eb; }
.cp-btn-delete:hover { background: #fee2e2; }

.cp-empty { text-align: center; padding: 60px; color: #9ca3af; }
.cp-empty span { font-size: 48px; }
.cp-empty p { margin-top: 12px; }

.cp-pagination { padding: 20px; }

/* SweetAlert */
.premium-toast {
    border-radius: 16px !important;
    padding: 14px 20px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15) !important;
}
.premium-toast-success { border-left: 4px solid #10b981 !important; }
.premium-toast-error { border-left: 4px solid #ef4444 !important; }
.premium-modal {
    border-radius: 24px !important;
    padding: 28px !important;
    background: #fff !important;
    box-shadow: 0 25px 80px rgba(0,0,0,0.2) !important;
}
.swal-btn {
    padding: 10px 24px !important;
    border-radius: 10px !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    border: none !important;
}
.swal-btn-reject {
    background: linear-gradient(135deg, #dc2626, #ef4444) !important;
    color: #fff !important;
}
.swal-btn-cancel {
    background: #f3f4f6 !important;
    color: #4b5563 !important;
    border: 1px solid #e5e7eb !important;
}

@media (max-width: 1024px) {
    .cp-stats-row { grid-template-columns: repeat(2, 1fr); }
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
       cursor: not-allowed;
    /* background: #f8fafc !important; */
    color: #fff !important;
    border-color: #e2e8f0 !important;
    transform: none !important;
    box-shadow: none !important;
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/coupons/index.blade.php ENDPATH**/ ?>