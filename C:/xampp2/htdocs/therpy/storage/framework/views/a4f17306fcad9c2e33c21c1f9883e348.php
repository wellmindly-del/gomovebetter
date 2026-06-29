<?php $__env->startSection('title', 'All Reviews'); ?>
<?php $__env->startSection('page_title', 'Review Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-star-half-alt"></i> All Reviews</h3>
        <div class="header-actions">
            
        </div>
    </div>

    
    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; padding: 24px 24px 0;">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 14px; padding: 20px; color: #fff;">
            <div style="font-size: 28px; font-weight: 800;"><?php echo e($stats['total']); ?></div>
            <div style="font-size: 13px; opacity: 0.9;">Total Reviews</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 14px; padding: 20px; color: #fff;">
            <div style="font-size: 28px; font-weight: 800;"><?php echo e($stats['customer_to_therapist']); ?></div>
            <div style="font-size: 13px; opacity: 0.9;">Customer → Professional</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 14px; padding: 20px; color: #fff;">
            <div style="font-size: 28px; font-weight: 800;"><?php echo e($stats['therapist_to_customer']); ?></div>
            <div style="font-size: 13px; opacity: 0.9;">Professional → Customer</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 14px; padding: 20px; color: #fff;">
            <div style="font-size: 28px; font-weight: 800;">⭐ <?php echo e($stats['avg_rating_customer']); ?></div>
            <div style="font-size: 13px; opacity: 0.9;">Avg Customer Rating</div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #fa709a, #fee140); border-radius: 14px; padding: 20px; color: #fff;">
            <div style="font-size: 28px; font-weight: 800;">⭐ <?php echo e($stats['avg_rating_therapist']); ?></div>
            <div style="font-size: 13px; opacity: 0.9;">Avg Professional Rating</div>
        </div>
        <div class="stat-card" style="background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 14px; padding: 20px;">
            <div style="font-size: 28px; font-weight: 800; color: #0f172a;"><?php echo e($stats['hidden']); ?></div>
            <div style="font-size: 13px; color: #64748b;">Hidden Reviews</div>
        </div>
    </div>

    
    <div style="padding: 20px 24px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <a href="?type=all<?php echo e(request('search') ? '&search='.request('search') : ''); ?>" 
           class="filter-pill <?php echo e($type === 'all' ? 'active' : ''); ?>">
            All Reviews
        </a>
        <a href="?type=customer_to_therapist<?php echo e(request('search') ? '&search='.request('search') : ''); ?>" 
           class="filter-pill <?php echo e($type === 'customer_to_therapist' ? 'active' : ''); ?>">
            Customer → Professional
        </a>
        <a href="?type=therapist_to_customer<?php echo e(request('search') ? '&search='.request('search') : ''); ?>" 
           class="filter-pill <?php echo e($type === 'therapist_to_customer' ? 'active' : ''); ?>">
            Professional → Customer
        </a>
        
        <div style="margin-left: auto; display: flex; gap: 8px; align-items: center;">
            <span style="font-size: 13px; color: #64748b;">Filter by Rating:</span>
            <?php for($i=5; $i>=1; $i--): ?>
                <a href="?rating=<?php echo e($i); ?>&type=<?php echo e($type); ?><?php echo e(request('search') ? '&search='.request('search') : ''); ?>" 
                   class="rating-filter <?php echo e($ratingFilter == $i ? 'active' : ''); ?>">
                    <?php echo e($i); ?>★
                </a>
            <?php endfor; ?>
            <?php if($ratingFilter): ?>
                <a href="?type=<?php echo e($type); ?><?php echo e(request('search') ? '&search='.request('search') : ''); ?>" 
                   class="rating-filter clear">Clear</a>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="table-responsive" style="padding: 0 24px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <!-- <th>Type</th> -->
                    <th>From</th>
                    <th>To</th>
                    <th>Booking</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="width: 120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="<?php echo e(!$review->is_visible ? 'row-hidden' : ''); ?>">
                    <td>
                        <span class="row-num"><?php echo e(($reviews->currentPage() - 1) * $reviews->perPage() + $index + 1); ?></span>
                    </td>
                    
                  
                    <td>
                        <div class="reviewer-cell">
                            <div class="reviewer-avatar">
                                <?php echo e(strtoupper(substr(
                                    $review->review_type === 'customer_to_therapist' 
                                        ? ($review->customer->name ?? 'C') 
                                        : ($review->therapist->name ?? 'T'), 0, 1))); ?>

                            </div>
                            <div>
                                <div class="reviewer-name">


                                   <?php echo e($review->review_type === 'customer_to_therapist' 
                                        ? ($review->customer->name ?? 'N/A') 
                                        : ($review->therapist->name ?? 'N/A')); ?> 
                                </div>
                                <div class="reviewer-email">
                                    <?php echo e($review->review_type === 'customer_to_therapist' 
                                        ? ($review->customer->email ?? '') 
                                        : ($review->therapist->email ?? '')); ?>

                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="reviewer-cell">
                            <div class="reviewer-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">
                                <?php echo e(strtoupper(substr(
                                    $review->review_type === 'customer_to_therapist' 
                                        ? ($review->therapist->name ?? 'T') 
                                        : ($review->customer->name ?? 'C'), 0, 1))); ?>

                            </div>
                            <div>
                                <div class="reviewer-name">
                                    <?php echo e($review->review_type === 'customer_to_therapist' 
                                        ? ($review->therapist->name ?? 'N/A') 
                                        : ($review->customer->name ?? 'N/A')); ?>

                                </div>
                                <div class="reviewer-email">
                                    <?php echo e($review->review_type === 'customer_to_therapist' 
                                        ? ($review->therapist->email ?? '') 
                                        : ($review->customer->email ?? '')); ?>

                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.bookings.detail', $review->booking_id)); ?>" class="booking-link">
                            #<?php echo e($review->booking_id); ?>

                        </a>
                    </td>
                    <td>
                        <div class="stars-cell">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star <?php echo e($i <= $review->rating ? 'filled' : ''); ?>"></i>
                            <?php endfor; ?>
                            <span class="rating-num"><?php echo e($review->rating); ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="review-text-cell" title="<?php echo e($review->review); ?>">
                            <?php echo e(Str::limit($review->review ?? 'No comment', 60)); ?>

                        </div>
                    </td>
                    <td>
                        <?php if($review->is_visible): ?>
                            <span class="status-pill active">Visible</span>
                        <?php else: ?>
                            <span class="status-pill inactive">Hidden</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="date-text"><?php echo e($review->created_at->format('d M Y')); ?></span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <form action="<?php echo e(route('admin.reviews.toggle', $review->id)); ?>?review_type=<?php echo e($review->review_type); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn-icon <?php echo e($review->is_visible ? 'hide' : 'show'); ?>" title="<?php echo e($review->is_visible ? 'Hide' : 'Show'); ?>">
                                    <i class="fas <?php echo e($review->is_visible ? 'fa-eye-slash' : 'fa-eye'); ?>"></i>
                                </button>
                            </form>
                            <form action="<?php echo e(route('admin.reviews.delete', $review->id)); ?>?review_type=<?php echo e($review->review_type); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Delete this review?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="10" class="empty-state">
                        <div class="empty-icon">⭐</div>
                        <h4>No reviews found</h4>
                        <p>No reviews match your current filters.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($reviews->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($reviews->links()); ?>

    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .filter-pill {
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        background: #f1f5f9;
        color: #64748b;
        transition: all 0.2s;
        border: 2px solid transparent;
    }
    .filter-pill:hover {
        background: #e2e8f0;
        color: #475569;
    }
    .filter-pill.active {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: #fff;
        border-color: transparent;
    }

    .rating-filter {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        background: #fef3c7;
        color: #92400e;
        transition: all 0.2s;
    }
    .rating-filter:hover {
        background: #fde68a;
    }
    .rating-filter.active {
        background: #f59e0b;
        color: #fff;
    }
    .rating-filter.clear {
        background: #fee2e2;
        color: #991b1b;
    }

    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .type-badge.customer {
        background: #dbeafe;
        color: #1e40af;
    }
    .type-badge.therapist {
        background: #d1fae5;
        color: #065f46;
    }

    .reviewer-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .reviewer-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .reviewer-name {
        font-weight: 700;
        font-size: 13px;
        color: #0f172a;
    }
    .reviewer-email {
        font-size: 11px;
        color: #94a3b8;
    }

    .stars-cell {
        display: flex;
        align-items: center;
        gap: 2px;
    }
    .stars-cell .fa-star {
        font-size: 12px;
        color: #e2e8f0;
    }
    .stars-cell .fa-star.filled {
        color: #f59e0b;
    }
    .rating-num {
        margin-left: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    .review-text-cell {
        font-size: 13px;
        color: #475569;
        max-width: 200px;
    }

    .booking-link {
        color: #3b82f6;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }
    .booking-link:hover {
        text-decoration: underline;
    }

    .action-btns {
        display: flex;
        gap: 6px;
    }
    .btn-icon.hide {
        background: #fef3c7;
        color: #92400e;
    }
    .btn-icon.hide:hover {
        background: #fde68a;
    }
    .btn-icon.show {
        background: #d1fae5;
        color: #065f46;
    }
    .btn-icon.show:hover {
        background: #a7f3d0;
    }
    .btn-icon.delete {
        background: #fee2e2;
        color: #991b1b;
    }
    .btn-icon.delete:hover {
        background: #fecaca;
    }

    .row-hidden {
        background: #f8fafc;
        opacity: 0.7;
    }
    .row-hidden td {
        text-decoration: line-through;
        text-decoration-color: #cbd5e1;
    }
    .row-hidden .stars-cell .fa-star.filled {
        color: #cbd5e1;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-icon {
        font-size: 48px;
        margin-bottom: 16px;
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

.status-select{
    border:none;
    padding:8px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
}

.status-select.active{
    background:#dcfce7;
    color:#166534;
}

.status-select.inactive{
    background:#fee2e2;
    color:#991b1b;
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/reviews/index.blade.php ENDPATH**/ ?>