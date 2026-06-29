<?php $__env->startSection('title', 'My Bookings'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);">
    <div class="wrap">
        <h1>My Bookings</h1>
        <p>Track your sessions and manage appointments.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 1000px;">

    
<div class="booking-filter-bar"> 
    <div class="booking-tabs">
        <a href="?status=all&date=<?php echo e(request('date')); ?>" class="tab <?php echo e($statusFilter == 'all' ? 'active' : ''); ?>">All</a>
        <a href="?status=pending&date=<?php echo e(request('date')); ?>" class="tab <?php echo e($statusFilter == 'pending' ? 'active' : ''); ?>">Pending</a>
        <a href="?status=confirmed&date=<?php echo e(request('date')); ?>" class="tab <?php echo e($statusFilter == 'confirmed' ? 'active' : ''); ?>">Confirmed</a>
        <a href="?status=paid&date=<?php echo e(request('date')); ?>" class="tab <?php echo e($statusFilter == 'paid' ? 'active' : ''); ?>">Paid</a>
        <a href="?status=scheduled&date=<?php echo e(request('date')); ?>" class="tab <?php echo e($statusFilter == 'scheduled' ? 'active' : ''); ?>">Scheduled</a>
        <a href="?status=completed&date=<?php echo e(request('date')); ?>" class="tab <?php echo e($statusFilter == 'completed' ? 'active' : ''); ?>">Completed</a>
    </div>

    <form method="GET" action="<?php echo e(route('my.bookings')); ?>" class="date-filter-form">
        <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
        <input type="date" name="date" value="<?php echo e($dateFilter); ?>" class="date-input" placeholder="Select Date">
        <button type="submit" class="btn-filter">Filter</button>
        <?php if($dateFilter): ?>
            <a href="<?php echo e(route('my.bookings')); ?>?status=<?php echo e($statusFilter); ?>" class="btn-clear">Clear</a>
        <?php endif; ?>
    </form>
</div>

        <?php if($bookings->count()): ?>

        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:60px;">SR NO.</th>
                            <th>THERAPIST</th>
                            <th>DATE</th>
                            <th>TIME SLOT</th>
                            <th>AMOUNT</th>
                            <th>NOTES</th>
                            <th class="text-center">STATUS</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>

                            <td class="text-center">
                                <?php echo e(($bookings->currentPage() - 1) * $bookings->perPage() + $loop->iteration); ?>

                            </td>

                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <?php if($booking->therapistDetails && $booking->therapistDetails->profile_photo): ?>
                                        <img src="<?php echo e(asset('public/'.$booking->therapistDetails->profile_photo)); ?>"
                                             style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                                    <?php else: ?>
                                        <div class="booking-placeholder">
                                            <?php echo e(strtoupper(substr($booking->therapistDetails->first_name ?? 'T', 0, 1))); ?>

                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <strong>
                                            <?php echo e($booking->therapistDetails->full_name ?? 'Support Professional'); ?>

                                        </strong>
                                        <br>
                                        <small>
                                            <?php echo e($booking->therapistDetails->specialization ?? ''); ?>

                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <?php echo e(\Carbon\Carbon::parse($booking->meeting_date)->format('d M Y')); ?>

                            </td>

                            <td>
                                <?php echo e($booking->meeting_slot); ?>

                            </td>

                            <td>
                                <?php echo e($booking->currency); ?>

                                <?php echo e(number_format($booking->price, 2)); ?>

                            </td>

                            <td>
                                <?php echo e($booking->notes ?: 'N/A'); ?>

                            </td>

                           <td class="text-center">
    <span class="booking-status status-<?php echo e(strtolower($booking->status)); ?>">
        <?php echo e(ucfirst($booking->status)); ?>

    </span>

    
    <?php if($booking->status === 'confirmed'): ?>
        <div style="margin-top:8px;">
            <a href="<?php echo e(route('razorpay.payment', encryptId($booking->id))); ?>" class="btn-pay">
    💳 Pay Now
</a>
        </div>
    <?php endif; ?>

    
    <?php if($booking->status === 'paid'): ?>
        <?php
            $zoom = $booking->zoommetting ?? null;
        ?>
        <?php if($zoom): ?>
            <div style="margin-top:8px;">
                <a href="<?php echo e($zoom->join_url); ?>" target="_blank" class="btn-join">
                    🎥 Join
                </a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</td>
<td>
    <div style="margin-top:8px;">
    <a href="<?php echo e(route('my.bookings.show', $booking->id)); ?>" class="btn-view">
        👁 View Details
    </a>
</div>
</td>

                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php else: ?>

        <div class="empty-bookings">
            <div style="font-size:48px;margin-bottom:16px;">📅</div>
            <h3>No bookings yet</h3>
            <p>You haven't booked any sessions yet.</p>

            <a href="<?php echo e(route('therapists.all')); ?>"
               class="btn btn-primary"
               style="margin-top:16px;">
                Find a Professional
            </a>
        </div>

        <?php endif; ?>

        <?php if($bookings->hasPages()): ?>
        <div class="pagination-wrapper">
            <?php echo e($bookings->links()); ?>

        </div>
        <?php endif; ?>

    </div>
</section>

<style>

    .btn-pay {
    display: inline-block;
    padding: 6px 14px;
    background: linear-gradient(135deg, #1976d2, #1565c0);
    color: #fff;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: opacity 0.2s;
}
.btn-pay:hover { opacity: 0.85; }

.btn-join {
    display: inline-block;
    padding: 6px 14px;
    background: linear-gradient(135deg, #388e3c, #2e7d32);
    color: #fff;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

/* Filter Bar */
.booking-filter-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}

/* Status Tabs */
.booking-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn-view {
    display: inline-block;
    padding: 6px 14px;
    background: linear-gradient(135deg, #3adec8, #13edf0);
    color: #fff;
    border-radius: 20px;
    font-size: 12px; 
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}
.btn-view:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.tab {
    padding: 8px 16px;
    border-radius: 20px;
    background: #fff;
    color: #666;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    border: 1px solid #e0e0e0;
    transition: all 0.2s;
}

.tab:hover {
    background: #f0f7f0;
}

.tab.active {
    background: #1976d2;
    color: #fff;
    border-color: #1976d2;
}

/* Date Filter */
.date-filter-form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.date-input {
    padding: 8px 12px;
    border: 1px solid #e0e0e0;
    border-radius: 20px;
    font-size: 13px;
    font-family: inherit;
    color: #333;
    background: #fff;
    outline: none;
}

.date-input:focus {
    border-color: #1976d2;
}

.btn-filter {
    padding: 8px 16px;
    border-radius: 20px;
    background: #1976d2;
    color: #fff;
    border: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity 0.2s;
}

.btn-filter:hover {
    opacity: 0.85;
}

.btn-clear {
    padding: 8px 16px;
    border-radius: 20px;
    background: #f5f5f5;
    color: #666;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-clear:hover {
    background: #e0e0e0;
}

.table-card{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 2px 12px rgba(0,0,0,.06);
}

.table-wrapper{
    overflow-x:auto;
}

.data-table{
    width:100%;
    border-collapse:collapse;
}

.data-table thead{
    background:#f8f9fa;
}

.data-table th{
    padding:16px;
    font-size:13px;
    font-weight:600;
    color:#555;
    text-align:left;
    border-bottom:1px solid #eee;
}

.data-table td{
    padding:16px;
    border-bottom:1px solid #f1f1f1;
    vertical-align:middle;
}

.text-center{
    text-align:center;
}

.booking-placeholder{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#e8f5e9;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    color:#4caf50;
}

.booking-status{
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    display:inline-block;
}

.status-pending{
    background:#fff3cd;
    color:#856404;
}

.status-confirmed{
    background:#d1fae5;
    color:#065f46;
}

.status-scheduled{
    background:#dbeafe;
    color:#1e40af;
}

.status-completed{
    background:#e0e7ff;
    color:#3730a3;
}

.status-cancelled{
    background:#fee2e2;
    color:#991b1b;
}

.empty-bookings{
    text-align:center;
    padding:60px 20px;
    background:#fff;
    border-radius:20px;
    box-shadow:0 2px 12px rgba(0,0,0,.06);
}

.pagination-wrapper{
    margin-top:24px;
    display:flex;
    justify-content:center;
}

</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/customer/bookings/index.blade.php ENDPATH**/ ?>