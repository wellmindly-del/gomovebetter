<?php $__env->startSection('title', 'My Sessions'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
    <div class="wrap">
        <h1>My Sessions</h1>
        <p>Manage your client appointments.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 1000px;">

        
        <div class="booking-tabs">
            <a href="?status=all" class="tab <?php echo e(request('status', 'all') == 'all' ? 'active' : ''); ?>">All</a>
            <a href="?status=pending" class="tab <?php echo e(request('status') == 'pending' ? 'active' : ''); ?>">Pending</a>
            <a href="?status=confirmed" class="tab <?php echo e(request('status') == 'confirmed' ? 'active' : ''); ?>">Confirmed</a>
            <a href="?status=paid" class="tab <?php echo e(request('status') == 'paid' ? 'active' : ''); ?>">Paid</a>
          
            <a href="?status=completed" class="tab <?php echo e(request('status') == 'completed' ? 'active' : ''); ?>">Completed</a>

              
    <form method="GET" action="<?php echo e(route('counsellor.bookings')); ?>" class="date-filter-form" style="display: flex; align-items: center; gap: 8px; margin-left: auto;">
        <input type="hidden" name="status" value="<?php echo e(request('status', 'all')); ?>">
        <input type="date" name="date" value="<?php echo e(request('date')); ?>" class="date-input" placeholder="Select Date">
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <?php if(request('date')): ?>
            <a href="<?php echo e(route('counsellor.bookings')); ?>?status=<?php echo e(request('status', 'all')); ?>" class="btn btn-soft btn-sm">Clear</a>
        <?php endif; ?>
    </form>

        </div>

        <?php
            $statusFilter = request('status', 'all');
            $dateFilter = request('date'); 

            $filteredBookings = $statusFilter == 'all'
                ? $bookings
                : $bookings->filter(fn($b) => $b->status == $statusFilter);

                  // Date filter 👇 YEH ADD KAR 
    if ($dateFilter) {
        $filteredBookings = $filteredBookings->filter(fn($b) => $b->meeting_date == $dateFilter);
    }
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $filteredBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="session-card">
                <div class="session-header">
                    <div class="session-client">
                       <div class="client-avatar">
    <?php if(!empty($booking->customerDetails->profile_photo)): ?>
        <img src="<?php echo e(asset('public/'.$booking->customerDetails->profile_photo)); ?>"
             alt="<?php echo e($booking->customer->name); ?>"
             class="avatar-img">
    <?php else: ?>
        <?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?>

    <?php endif; ?>
</div>
                        <div>
                            <h4><?php echo e($booking->customer->name ?? 'Client'); ?></h4>
                            <p><?php echo e($booking->customer->email ?? ''); ?></p>
                        </div>
                    </div>
                    <span class="session-status status-<?php echo e($booking->status); ?>">
                        <?php echo e(ucfirst($booking->status)); ?>

                    </span>
                </div>

                <div class="session-body">
                    <div class="session-detail">
                        <span>Meeting Date</span>
                        <strong><?php echo e(date('d M Y', strtotime($booking->meeting_date))); ?></strong>
                    </div>
                    <div class="session-detail">
                        <span>Time</span>
                        <strong><?php echo e($booking->meeting_slot); ?></strong>
                    </div>
                    <div class="session-detail">
                        <span>Amount</span>
                        <strong><?php echo e($booking->currency); ?> <?php echo e(number_format($booking->price, 2)); ?></strong>
                    </div>
                    <div class="session-detail">
                        <span>Service</span>
                        <strong><?php echo e($booking->service->service_name ?? 'General Support'); ?></strong>
                    </div>
                </div>

                <?php if($booking->notes): ?>
                <div class="session-notes">
                    <span>Client Notes:</span> <?php echo e($booking->notes); ?>

                </div>
                <?php endif; ?>

                
                <div class="session-actions">
                    <?php if($booking->status === 'pending'): ?>
                        <form action="<?php echo e(route('counsellor.booking.confirm', $booking->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-success btn-sm">✅ Confirm</button>
                        </form>
                        <form action="<?php echo e(route('counsellor.booking.reject', $booking->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-danger btn-sm">❌ Reject</button>
                        </form>
                    <?php endif; ?>

                    <?php if($booking->status === 'confirmed'): ?>
                        <span class="status-hint">Waiting for customer payment...</span>
                    <?php endif; ?>

                    <?php if($booking->status === 'paid'): ?>
                        <a href="<?php echo e(route('counsellor.booking.start.meeting', $booking->id)); ?>" class="btn btn-primary btn-sm">🎥 Start Meeting</a>
                        <span class="status-hint">Payment received! Click to start Zoom.</span>
                    <?php endif; ?>

                    <?php if($booking->status === 'paid'): ?>
                        <form action="<?php echo e(route('counsellor.booking.complete', $booking->id)); ?>"
                            method="POST"
                            class="complete-booking-form"
                            style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="btn btn-success btn-sm">
                                    
                                ✅ Complete Session 
                            </button>
                        </form> 
                    <?php endif; ?>
 
                    <?php if($booking->status === 'scheduled'): ?>
                        <?php
                            $zoomMeeting = \App\Models\ZoomMeeting::where('booking_id', $booking->id)->first();
                        ?>
                        <?php if($zoomMeeting): ?>
                            <a href="<?php echo e($zoomMeeting->start_url); ?>" target="_blank" class="btn btn-primary btn-sm">🎥 Join Meeting</a>
                            <a href="<?php echo e($zoomMeeting->join_url); ?>" target="_blank" class="btn btn-soft btn-sm">Copy Client Link</a>
                        <?php endif; ?>
                    <?php endif; ?>

                <a href="<?php echo e(route('counsellor.booking.detail', $booking->id)); ?>" class="btn btn-soft btn-sm" style="margin-left: auto; background: rgba(25,118,210,0.1); color: #1976d2; border: 1px solid rgba(25,118,210,0.2);">
    👁 View Details
</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-sessions">
                <div style="font-size: 48px; margin-bottom: 16px;">📅</div>
                <h3>No sessions found</h3>
                <p>No bookings in this category.</p>
            </div>
        <?php endif; ?>

        <?php if($bookings->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($bookings->appends([
            'status' => request('status', 'all'),
            'date' => request('date')
        ])->links()); ?>

    </div>
<?php endif; ?>

      

    </div>
</section>

<style>
.booking-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 24px;
    flex-wrap: wrap;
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
.session-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}

.btn-view-detail {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 20px;
    background: rgba(25,118,210,0.08);
    color: #1976d2;
    border: 1px solid rgba(25,118,210,0.2);
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.2s;
    margin-left: auto;
}
.btn-view-detail:hover {
    background: #1976d2;
    color: #fff;
    transform: translateY(-1px);
}

.date-filter-form {
    margin-left: auto;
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


.session-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}
.session-client {
    display: flex;
    align-items: center;
    gap: 14px;
}
.client-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #e3f2fd;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: 700;
    color: #1976d2;
}
.session-client h4 {
    font-size: 16px;
    margin-bottom: 2px;
    color: #1a1a1a;
}
.session-client p {
    font-size: 13px;
    color: #888;
    margin: 0;
}
.session-status {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
}
.status-pending { background: #fff3cd; color: #856404; }
.status-confirmed { background: #dbeafe; color: #1e40af; }
.status-paid { background: #d1fae5; color: #065f46; }
.status-scheduled { background: #e0e7ff; color: #3730a3; }
.status-completed { background: #f3e8ff; color: #6b21a8; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.session-body {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}
.session-detail {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.session-detail span {
    font-size: 12px;
    color: #888;
}
.session-detail strong {
    font-size: 14px;
    color: #333;
}
.session-notes {
    padding: 12px;
    background: #f8faf8;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 14px;
    color: #555;
}
.session-notes span {
    font-weight: 600;
    color: #333;
}
.session-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}
.status-hint {
    font-size: 13px;
    color: #888;
    font-style: italic;
}
.empty-sessions {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.empty-sessions h3 {
    font-size: 20px;
    margin-bottom: 8px;
    color: #333;
}
.empty-sessions p {
    color: #888;
}
.pagination-wrapper {
    margin-top: 24px;
    display: flex;
    justify-content: center;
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
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.complete-booking-form').forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({
                title: 'Complete Session?',
                text: "This booking will be marked as completed.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#dc2626',
                confirmButtonText: 'Yes, Complete',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/counsellor/bookings.blade.php ENDPATH**/ ?>