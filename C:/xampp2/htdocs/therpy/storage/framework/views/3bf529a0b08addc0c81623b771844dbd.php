<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page_title', 'Dashboard Overview'); ?>

<?php $__env->startSection('content'); ?>


<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3><?php echo e(number_format($totalUsers)); ?></h3>
        </div>
        <div class="stat-trend up">Total Customers</div>
    </div>

    <div class="stat-card purple">
        <div class="stat-icon"><i class="fas fa-user-md"></i></div>
        <div class="stat-info">
            <h3><?php echo e(number_format($totalTherapists)); ?></h3>
            <!-- <p>Therapists</p> -->
        </div>
        <div class="stat-trend up">Therapists</div>
    </div>

    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info">
            <h3><?php echo e(number_format($totalBookings)); ?></h3>
            <!-- <p>Total Bookings</p> -->
        </div>
        <div class="stat-trend up">Total Bookings</div>
    </div>

    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info">
            <h3>₹<?php echo e(number_format($totalRevenue, 0)); ?></h3>
            <!-- <p>Total Revenue</p> -->
        </div>
        <div class="stat-trend up">Total Revenue</div>

        <!-- <div class="stat-trend up">+24% <i class="fas fa-arrow-up"></i></div> -->
    </div>
</div>


<div class="alert-cards">
    <div class="alert-card warning">
        <div class="alert-icon"><i class="fas fa-clock"></i></div>
        <div>
            <strong><?php echo e($pendingApprovals); ?></strong> Therapist approval<?php echo e($pendingApprovals != 1 ? 's' : ''); ?> pending
        </div>
        <a href="<?php echo e(route('admin.therapists')); ?>" class="alert-action">Review</a>
    </div>
    <div class="alert-card info">
        <div class="alert-icon"><i class="fas fa-calendar-day"></i></div>
        <div>
            <strong><?php echo e($todayBookings); ?></strong> Session<?php echo e($todayBookings != 1 ? 's' : ''); ?> scheduled today
        </div>
        <a href="<?php echo e(route('admin.bookings')); ?>" class="alert-action">View</a>
    </div>
</div>


<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-history"></i> Recent Bookings</h3>
        <a href="<?php echo e(route('admin.bookings')); ?>" class="btn-view-all">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Therapist</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="booking-id"><?php echo e($booking->id); ?></span></td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar-sm"><?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?></div>
                            <span><?php echo e($booking->customer->name ?? 'N/A'); ?></span>
                        </div>
                    </td>
                    <td><?php echo e($booking->therapist->name ?? 'N/A'); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y')); ?></td>
                    <td><strong><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->price, 2)); ?></strong></td>
                    <td><span class="status-badge status-<?php echo e(strtolower($booking->status)); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('admin.bookings.detail', $booking->id)); ?>" class="btn-sm">View</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center" style="padding: 40px; color: #94a3b8;">No bookings yet</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
    }

    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    .stat-card.blue::before { background: #3b82f6; }
    .stat-card.purple::before { background: #8b5cf6; }
    .stat-card.green::before { background: #10b981; }
    .stat-card.orange::before { background: #f59e0b; }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    .stat-card.blue .stat-icon { background: #eff6ff; color: #3b82f6; }
    .stat-card.purple .stat-icon { background: #f5f3ff; color: #8b5cf6; }
    .stat-card.green .stat-icon { background: #ecfdf5; color: #10b981; }
    .stat-card.orange .stat-icon { background: #fffbeb; color: #f59e0b; }

    .stat-info h3 {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .stat-info p {
        font-size: 14px;
        color: #64748b;
        margin: 4px 0 0 0;
    }
    .stat-trend {
        margin-left: auto;
        font-size: 13px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 8px;
    }
    .stat-trend.up {
        background: #dcfce7;
        color: #166534;
    }

    /* Alert Cards */
    .alert-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .alert-cards { grid-template-columns: 1fr; }
    }
    .alert-card {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 24px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        font-size: 14px;
        color: #475569;
    }
    .alert-card.warning {
        border-left: 4px solid #f59e0b;
        background: linear-gradient(90deg, #fffbeb 0%, #fff 100%);
    }
    .alert-card.info {
        border-left: 4px solid #3b82f6;
        background: linear-gradient(90deg, #eff6ff 0%, #fff 100%);
    }
    .alert-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .alert-card.warning .alert-icon { background: #fef3c7; color: #f59e0b; }
    .alert-card.info .alert-icon { background: #dbeafe; color: #3b82f6; }
    .alert-card strong { color: #0f172a; font-size: 18px; }
    .alert-action {
        margin-left: auto;
        padding: 8px 16px;
        background: #0f172a;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .alert-action:hover {
        background: #334155;
        transform: translateY(-1px);
    }

    /* Content Card */
    .content-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .card-header-flex h3 {
        margin: 0;
        font-size: 18px;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn-view-all {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-view-all:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Table */
    .table-responsive { overflow-x: auto; }
    .admin-table {
        width: 100%;
        border-collapse: collapse;
    }
    .admin-table th {
        text-align: left;
        padding: 14px 16px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #f1f5f9;
    }
    .admin-table td {
        padding: 14px 16px;
        font-size: 14px;
        color: #334155;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }
    .admin-table tr:hover td {
        background: #f8fafc;
    }

    .booking-id {
        font-family: monospace;
        font-weight: 700;
        color: #3b82f6;
        background: #eff6ff;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 13px;
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar-sm {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-confirmed { background: #dbeafe; color: #1e40af; }
    .status-paid { background: #d1fae5; color: #065f46; }
    .status-scheduled { background: #e0e7ff; color: #3730a3; }
    .status-completed { background: #f3e8ff; color: #6b21a8; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .btn-sm {
        display: inline-block;
        padding: 6px 14px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-sm:hover {
        background: #0f172a;
        color: #fff;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>