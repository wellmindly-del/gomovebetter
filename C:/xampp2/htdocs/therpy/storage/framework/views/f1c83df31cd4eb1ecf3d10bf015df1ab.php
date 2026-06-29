<?php $__env->startSection('title', 'Bookings'); ?>
<?php $__env->startSection('page_title', 'Booking Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    
    <div class="card-header-flex">
        <h3><i class="fas fa-calendar-check"></i> All Bookings</h3>
        <div class="header-actions">
            <div class="filter-tabs">
                <a href="?status=all" class="filter-tab <?php echo e(request('status', 'all') == 'all' ? 'active' : ''); ?>">All</a>
                <a href="?status=pending" class="filter-tab <?php echo e(request('status') == 'pending' ? 'active' : ''); ?>">Pending</a>
                <a href="?status=confirmed" class="filter-tab <?php echo e(request('status') == 'confirmed' ? 'active' : ''); ?>">Confirmed</a>
                <a href="?status=paid" class="filter-tab <?php echo e(request('status') == 'paid' ? 'active' : ''); ?>">Paid</a>
                <a href="?status=scheduled" class="filter-tab <?php echo e(request('status') == 'scheduled' ? 'active' : ''); ?>">Scheduled</a>
                <a href="?status=completed" class="filter-tab <?php echo e(request('status') == 'completed' ? 'active' : ''); ?>">Completed</a>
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
                    <th>SR No.</th>
                    <th>Customer</th>
                    <th>Therapist</th>
                    <th>Service</th>
                    <th>Appointment</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span class="id-badge"><?php echo e($index + 1 + (($bookings->currentPage() - 1) * $bookings->perPage())); ?></span>
                    </td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar">
                                <?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?>

                            </div>
                            <div class="user-meta">
                                <span class="user-name"><?php echo e($booking->customer->name ?? 'N/A'); ?></span>
                                <span class="user-email"><?php echo e($booking->customer->email ?? ''); ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar green">
                                <?php echo e(strtoupper(substr($booking->therapist->name ?? 'T', 0, 1))); ?>

                            </div>
                            <div class="user-meta">
                                <span class="user-name"><?php echo e($booking->therapist->name ?? 'N/A'); ?></span>
                                <span class="user-role"><?php echo e($booking->therapistDetails->specialization ?? 'General'); ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="info-tag"><?php echo e($booking->service->service_name ?? 'General Support'); ?></span>
                    </td>
                    <td>
                        <div class="datetime-cell">
                            <span class="date"><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y')); ?></span>
                            <span class="time"><i class="far fa-clock"></i> <?php echo e($booking->meeting_slot); ?></span>
                        </div>
                    </td>
                    <td>
                        <span class="amount-text"><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->price, 2)); ?></span>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo e(strtolower($booking->status)); ?>">
                            <?php echo e(ucfirst($booking->status)); ?>

                        </span>
                    </td>
                    <td>
                        <div class="actions-group">
                            <a href="<?php echo e(route('admin.bookings.detail', $booking->id)); ?>" class="btn-icon" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="empty-state">
                        <div class="empty-icon">📅</div>
                        <h4>No bookings found</h4>
                        <p>No sessions booked yet.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($bookings->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($bookings->appends(request()->query())->links()); ?>

    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .filter-tab { padding: 8px 16px; border-radius: 8px; background: #f1f5f9; color: #64748b; text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s; }
    .filter-tab:hover { background: #e2e8f0; }
    .filter-tab.active { background: #0f172a; color: #fff; }

    .booking-id { font-family: monospace; font-weight: 700; color: #3b82f6; background: #eff6ff; padding: 4px 10px; border-radius: 6px; font-size: 13px; }

    .therapist-name { font-weight: 600; color: #334155; font-size: 14px; }
    .service-name { font-size: 13px; color: #64748b; background: #f8fafc; padding: 4px 10px; border-radius: 6px; }

    .datetime-cell { display: flex; flex-direction: column; gap: 2px; }
    .datetime-cell .date { font-weight: 600; color: #334155; font-size: 13px; }
    .datetime-cell .time { font-size: 12px; color: #94a3b8; }

    .amount-text { font-weight: 700; color: #0f172a; font-size: 14px; }

    .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: capitalize; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-confirmed { background: #dbeafe; color: #1e40af; }
    .status-paid { background: #d1fae5; color: #065f46; }
    .status-scheduled { background: #e0e7ff; color: #3730a3; }
    .status-completed { background: #f3e8ff; color: #6b21a8; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .user-cell-large { display: flex; align-items: center; gap: 14px; }
    .user-avatar-md { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; font-weight: 700; }
    .user-name { font-weight: 700; color: #0f172a; font-size: 14px; }
    .user-email { font-size: 12px; color: #94a3b8; margin-top: 2px; }

    .btn-icon { width: 36px; height: 36px; border-radius: 10px; background: #f1f5f9; color: #64748b; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s; }
    .btn-icon:hover { background: #3b82f6; color: #fff; }

    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h4 { color: #334155; margin-bottom: 8px; }
    .empty-state p { color: #94a3b8; font-size: 14px; }

/* ===== PREMIUM GLASSMORPHISM PAGINATION ===== */
.pagination-custom .pagination {
    display: flex;
    padding: 0;
    margin: 2rem 0;
    list-style: none;
    gap: 8px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.pagination-custom .page-item {
    position: relative;
}

.pagination-custom .page-link {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 14px;
    font-size: 14px;
    font-weight: 600;
    color: #4a5568;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 
        0 4px 6px -1px rgba(0, 0, 0, 0.05),
        0 2px 4px -1px rgba(0, 0, 0, 0.03),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    overflow: hidden;
}

/* Hover Effect */
.pagination-custom .page-item:not(.disabled):not(.active) .page-link:hover {
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 
        0 10px 15px -3px rgba(0, 0, 0, 0.08),
        0 4px 6px -2px rgba(0, 0, 0, 0.04),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    color: #2d3748;
    border-color: rgba(99, 102, 241, 0.3);
}

/* Active Page */
.pagination-custom .page-item.active .page-link {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
    color: #ffffff;
    border-color: transparent;
    box-shadow: 
        0 4px 14px 0 rgba(99, 102, 241, 0.4),
        0 2px 4px rgba(0, 0, 0, 0.1);
    font-weight: 700;
    transform: scale(1.05);
}

/* Disabled State */
.pagination-custom .page-item.disabled .page-link {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none !important;
    background: rgba(241, 245, 249, 0.5);
}

/* Previous/Next Arrows */
.pagination-custom .page-item:first-child .page-link,
.pagination-custom .page-item:last-child .page-link {
    padding: 0 18px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

/* SVG Icons inside prev/next */
.pagination-custom .page-link svg {
    width: 18px;
    height: 18px;
    stroke-width: 2.5; 
}

/* Ripple effect on click */
.pagination-custom .page-link:active {
    transform: scale(0.95);
}

/* Responsive */
@media (max-width: 640px) {
    .pagination-custom .page-link {
        min-width: 38px;
        height: 38px;
        padding: 0 10px;
        font-size: 13px;
        border-radius: 10px;
    }
    .pagination-custom .pagination {
        gap: 5px;
    }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/bookings/index.blade.php ENDPATH**/ ?>