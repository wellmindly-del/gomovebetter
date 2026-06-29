<?php $__env->startSection('title', 'Therapist Availability'); ?>
<?php $__env->startSection('page_title', 'Availability Schedule'); ?>

<?php $__env->startSection('content'); ?>


<div class="availability-header">
    <div class="header-content">
        <div class="header-icon">
            <i class="fas fa-calendar-alt"></i>
        </div> 
        <div class="header-text">
            <h1>Therapist Availability</h1>
            <p>View and manage all therapist schedules in one place</p>
        </div>
    </div>
    <div class="header-stats">
        <div class="stat-pill">
            <i class="fas fa-user-md"></i>
            <span><?php echo e($therapists->total()); ?> Therapists</span>
        </div>
        <div class="stat-pill green">
            <i class="fas fa-check-circle"></i>
         <span><?php echo e($totalAvailableSlots); ?> Available Slots</span>    

        </div>
    </div>
</div>


<div class="filters-bar">
    <form method="GET" action="<?php echo e(route('admin.therapist.availability')); ?>" id="filterForm" style="display: contents;">
        <div class="filter-group">
            <label><i class="fas fa-search"></i></label>
            <input type="text" name="search" id="searchTherapist" value="<?php echo e(request('search')); ?>" placeholder="Search therapist name..." class="filter-input">
        </div>
        <div class="filter-group">
            <label><i class="fas fa-filter"></i></label>
            <select name="day" id="filterDay" class="filter-input" onchange="document.getElementById('filterForm').submit()">
                <option value="">All Days</option>
                <option value="Monday" <?php echo e(request('day') == 'Monday' ? 'selected' : ''); ?>>Monday</option>
                <option value="Tuesday" <?php echo e(request('day') == 'Tuesday' ? 'selected' : ''); ?>>Tuesday</option>
                <option value="Wednesday" <?php echo e(request('day') == 'Wednesday' ? 'selected' : ''); ?>>Wednesday</option>
                <option value="Thursday" <?php echo e(request('day') == 'Thursday' ? 'selected' : ''); ?>>Thursday</option>
                <option value="Friday" <?php echo e(request('day') == 'Friday' ? 'selected' : ''); ?>>Friday</option>
                <option value="Saturday" <?php echo e(request('day') == 'Saturday' ? 'selected' : ''); ?>>Saturday</option>
                <option value="Sunday" <?php echo e(request('day') == 'Sunday' ? 'selected' : ''); ?>>Sunday</option>
            </select>
        </div>
        <div class="filter-group">
            <label><i class="fas fa-toggle-on"></i></label>
            <select name="status" id="filterStatus" class="filter-input" onchange="document.getElementById('filterForm').submit()">
                <option value="">All Status</option>
                <option value="1" <?php echo e(request('status') == '1' ? 'selected' : ''); ?>>Available</option>
                <option value="0" <?php echo e(request('status') == '0' ? 'selected' : ''); ?>>Unavailable</option>
            </select>
        </div>
        <button type="submit" class="filter-submit" style="padding: 10px 20px; background: #3b82f6; color: #fff; border: none; border-radius: 10px; font-weight: 600; cursor: pointer;">
            <i class="fas fa-search"></i> Search
        </button>
        <?php if(request()->hasAny(['search', 'day', 'status'])): ?>
        <a href="<?php echo e(route('admin.therapist.availability')); ?>" class="filter-reset">
            <i class="fas fa-undo"></i> Reset
        </a>
        <?php endif; ?>
    </form>
</div>


<?php if(request()->hasAny(['search', 'day', 'status'])): ?>
<div class="active-filters" style="margin-bottom: 16px; padding: 12px 16px; background: #f0f9ff; border-radius: 10px; border-left: 4px solid #3b82f6;">
    <strong style="color: #1e40af; font-size: 13px;">Active Filters:</strong>
    <div style="display: flex; gap: 8px; margin-top: 6px; flex-wrap: wrap;">
        <?php if(request('search')): ?>
            <span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                Search: "<?php echo e(request('search')); ?>"
            </span>
        <?php endif; ?>
        <?php if(request('day')): ?>
            <span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                Day: <?php echo e(request('day')); ?>

            </span>
        <?php endif; ?>
        <?php if(request('status') !== null && request('status') !== ''): ?>
            <span style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                Status: <?php echo e(request('status') == '1' ? 'Available' : 'Unavailable'); ?>

            </span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>


<div class="therapists-availability-grid">
    <?php $__empty_1 = true; $__currentLoopData = $therapists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $therapist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
    <div class="therapist-availability-card">
        
        <div class="tac-header">
            <div class="tac-avatar">
                <?php if($therapist->profile_photo): ?>
                    <img src="<?php echo e(asset('public/'.$therapist->profile_photo)); ?>" alt="<?php echo e($therapist->full_name); ?>">
                <?php else: ?>
                    <?php echo e(strtoupper(substr($therapist->first_name ?? 'T', 0, 1))); ?>

                <?php endif; ?>
            </div>
            <div class="tac-info">
                <h3><?php echo e($therapist->full_name ?? 'N/A'); ?></h3>
                <span class="tac-specialization"><?php echo e($therapist->specialization ?? 'General Therapist'); ?></span>
            </div>

            <?php
            $statusText = $therapist->status == 1 ? 'Active' : 'InActive';
            ?>
            <div class="tac-status-badge <?php echo e(strtolower($statusText)); ?>">
                <?php echo e($statusText); ?>

            </div>
        </div>

        
        <div class="tac-quick-info">
            <span><i class="fas fa-rupee-sign"></i> <?php echo e($therapist->currency ?? 'INR'); ?> <?php echo e(number_format($therapist->fee ?? 0, 2)); ?></span>
            <span><i class="fas fa-clock"></i> <?php echo e($therapist->session_duration ?? '50'); ?> min</span>
            <span><i class="fas fa-language"></i> <?php echo e($therapist->language ?? 'English'); ?></span>
        </div>

        
        <div class="tac-slots-section">
            <div class="tac-slots-header">
                <h4><i class="fas fa-calendar-week"></i> Weekly Schedule</h4>
                <span class="slot-count"><?php echo e($therapist->availabilities->count()); ?> slots</span>
            </div>
            
            <div class="tac-slots-list">
                <?php $__empty_2 = true; $__currentLoopData = $therapist->availabilities->sortBy(function($slot) {
                    $days = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
                    return $days[$slot->day_name] ?? 8;
                }); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                <div class="tac-slot-item <?php echo e($slot->is_available ? 'slot-available' : 'slot-unavailable'); ?>">
                    <div class="slot-day-icon">
                        <span class="day-initial"><?php echo e(substr($slot->day_name, 0, 1)); ?></span>
                    </div>
                    <div class="slot-details">
                        <span class="slot-day-name"><?php echo e($slot->day_name); ?></span>
                        <span class="slot-time">
                            <i class="fas fa-clock"></i> <?php echo e($slot->start_time); ?> - <?php echo e($slot->end_time); ?>

                        </span>
                    </div>
                    <div class="slot-status-toggle <?php echo e($slot->is_available ? 'active' : 'inactive'); ?>">
                        <span class="status-dot"></span>
                        <span class="status-text"><?php echo e($slot->is_available ? 'Open' : 'Closed'); ?></span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                <div class="tac-empty-slots">
                    <i class="fas fa-calendar-times"></i>
                    <p>No availability set</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="tac-footer">
            <a href="<?php echo e(route('admin.therapists.detail', $therapist->user_id)); ?>" class="tac-btn view">
                <i class="fas fa-eye"></i> View Profile
            </a>
            <a href="mailto:<?php echo e($therapist->email); ?>" class="tac-btn contact">
                <i class="fas fa-envelope"></i> Contact
            </a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="no-therapists-found">
        <div class="empty-illustration">
            <i class="fas fa-user-slash"></i>
        </div>
        <h3>No Therapists Found</h3>
        <p>
            <?php if(request()->hasAny(['search', 'day', 'status'])): ?>
                No therapists match your filter criteria. <a href="<?php echo e(route('admin.therapist.availability')); ?>" style="color: #3b82f6;">Clear filters</a>
            <?php else: ?>
                There are no therapists with availability schedules at the moment.
            <?php endif; ?>
        </p>
    </div>
    <?php endif; ?>
</div>


<?php if($therapists->hasPages()): ?>
<div class="pagination-custom">
    <?php echo e($therapists->appends(request()->query())->links()); ?>

</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
/* ===== HEADER SECTION ===== */
.availability-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    border-radius: 20px;
    padding: 32px 40px;
    margin-bottom: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(15, 23, 42, 0.3);
}
.availability-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%);
    border-radius: 50%;
}
.header-content {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    z-index: 1;
}
/* .header-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 24px;
    box-shadow: 0 4px 15px rgba(16,185,129,0.4);
} */
.header-text h1 {
    color: #fff;
    font-size: 26px;
    font-weight: 800;
    margin: 0 0 4px 0;
}
.header-text p {
    color: #94a3b8;
    font-size: 14px;
    margin: 0;
}
.header-stats {
    display: flex;
    gap: 12px;
    position: relative;
    z-index: 1;
}
.stat-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    background: rgba(255,255,255,0.08);
    border-radius: 30px;
    color: #cbd5e1;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid rgba(255,255,255,0.1);
}
.stat-pill.green {
    background: rgba(16,185,129,0.15);
    color: #34d399;
    border-color: rgba(16,185,129,0.3);
}
.stat-pill i {
    font-size: 14px;
}

/* ===== FILTERS BAR ===== */
.filters-bar {
    display: flex;
    gap: 16px;
    margin-bottom: 28px;
    padding: 20px 24px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.04);
    flex-wrap: wrap;
    align-items: center;
}
.filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 200px;
}
.filter-group label {
    color: #64748b;
    font-size: 14px;
}
.filter-input {
    flex: 1;
    padding: 10px 14px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    color: #334155;
    background: #f8fafc;
    transition: all 0.2s;
    outline: none;
}
.filter-input:focus {
    border-color: #3b82f6;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.filter-submit {
    padding: 10px 20px;
    background: #3b82f6;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 6px;
}
.filter-submit:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59,130,246,0.3);
}
.filter-reset {
    padding: 10px 20px;
    background: #f1f5f9;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}
.filter-reset:hover {
    background: #e2e8f0;
    color: #475569;
}

/* ===== THERAPIST CARDS GRID ===== */
.therapists-availability-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 24px;
    margin-bottom: 28px;
}

/* ===== THERAPIST AVAILABILITY CARD ===== */
.therapist-availability-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}
.therapist-availability-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.1);
}

/* Card Header */
.tac-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
}
.tac-avatar {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    font-weight: 700;
    flex-shrink: 0;
    overflow: hidden;
}
.tac-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.tac-info {
    flex: 1;
    min-width: 0;
}
.tac-info h3 {
    margin: 0 0 4px 0;
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.tac-specialization {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
}

/* Status Badge */
.tac-status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.tac-status-badge.active {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    border: none;
    box-shadow: 0 2px 8px rgba(34, 197, 94, 0.25);
}
.tac-status-badge.inactive {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fca5a5;
}

/* Quick Info */
.tac-quick-info {
    display: flex;
    gap: 16px;
    padding: 14px 24px;
    border-bottom: 1px solid #f1f5f9;
    flex-wrap: wrap;
}
.tac-quick-info span {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}
.tac-quick-info i {
    color: #3b82f6;
    font-size: 11px;
}

/* Slots Section */
.tac-slots-section {
    padding: 20px 24px;
    flex: 1;
}
.tac-slots-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.tac-slots-header h4 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.tac-slots-header h4 i {
    color: #3b82f6;
}
.slot-count {
    font-size: 12px;
    color: #94a3b8;
    font-weight: 600;
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 20px;
}

/* Slots List */
.tac-slots-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-height: 280px;
    overflow-y: auto;
    padding-right: 4px;
}
.tac-slots-list::-webkit-scrollbar {
    width: 4px;
}
.tac-slots-list::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}
.tac-slots-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

.tac-slot-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}
.tac-slot-item:hover {
    background: #f1f5f9;
    border-left-color: #3b82f6;
    transform: translateX(2px);
}
.slot-day-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
}
.slot-details {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.slot-day-name {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
}
.slot-time {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
}
.slot-time i {
    font-size: 10px;
    color: #94a3b8;
}
.slot-status-toggle {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}
.slot-status-toggle.active {
    background: #dcfce7;
    color: #166534;
}
.slot-status-toggle.inactive {
    background: #fee2e2;
    color: #991b1b;
}
.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

/* Slot highlight for filtered status */
.tac-slot-item.slot-available {
    border-left: 3px solid #22c55e;
}
.tac-slot-item.slot-unavailable {
    border-left: 3px solid #ef4444;
    opacity: 0.7;
}

/* Empty Slots */
.tac-empty-slots {
    text-align: center;
    padding: 32px;
    color: #94a3b8;
}
.tac-empty-slots i {
    font-size: 36px;
    margin-bottom: 8px;
    display: block;
    opacity: 0.5;
}
.tac-empty-slots p {
    margin: 0;
    font-size: 13px;
}

/* Card Footer */
.tac-footer {
    display: flex;
    gap: 10px;
    padding: 16px 24px;
    border-top: 1px solid #f1f5f9;
    background: #fafafa;
}
.tac-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}
.tac-btn.view {
    background: #eff6ff;
    color: #3b82f6;
}
.tac-btn.view:hover {
    background: #dbeafe;
}
.tac-btn.contact {
    background: #f0fdf4;
    color: #10b981;
}
.tac-btn.contact:hover {
    background: #dcfce7;
}

/* ===== NO THERAPISTS FOUND ===== */
.no-therapists-found {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.empty-illustration {
    width: 80px;
    height: 80px;
    background: #f1f5f9;
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: #94a3b8;
    font-size: 32px;
}
.no-therapists-found h3 {
    color: #334155;
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 8px 0;
}
.no-therapists-found p {
    color: #94a3b8;
    font-size: 14px;
    margin: 0;
}

/* ===== PAGINATION ===== */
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.02), 0 4px 8px rgba(0,0,0,0.01) !important;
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

.pagination-custom a.relative.inline-flex:hover {
    background: #ffffff !important;
    color: #0f172a !important;
    border-color: #5eead4 !important;
    transform: translateY(-4px);
    box-shadow: 0 0 0 1px rgba(20, 184, 166, 0.15), 0 8px 20px -4px rgba(20, 184, 166, 0.15), 0 16px 40px -8px rgba(20, 184, 166, 0.08) !important;
    z-index: 10 !important;
}

.pagination-custom a.relative.inline-flex:hover svg {
    color: #0d9488;
}

.pagination-custom [aria-current="page"] .relative.inline-flex,
.pagination-custom span[aria-current="page"] .relative.inline-flex,
.pagination-custom .cursor-default[aria-current="page"] {
    background: linear-gradient(135deg, #0d9488 0%, #06b6d4 50%, #3b82f6 100%) !important;
    color: #ffffff !important;
    border-color: transparent !important;
    font-weight: 700 !important;
    box-shadow: 0 0 0 1px rgba(6, 182, 212, 0.3), 0 4px 20px rgba(6, 182, 212, 0.3), 0 8px 40px rgba(6, 182, 212, 0.2), 0 0 60px rgba(6, 182, 212, 0.1) !important;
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

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .availability-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    .header-content {
        flex-direction: column;
    }
    .filters-bar {
        flex-direction: column;
    }
    .filter-group {
        width: 100%;
    }
    .therapists-availability-grid {
        grid-template-columns: 1fr;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Auto-submit on Enter key for search
document.getElementById('searchTherapist').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('filterForm').submit();
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/therapists/availability.blade.php ENDPATH**/ ?>