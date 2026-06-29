<?php $__env->startSection('title', 'Bookings'); ?>
<?php $__env->startSection('page_title', 'Booking Management'); ?>

<?php $__env->startSection('content'); ?> 

<div class="content-card">
    
    <div class="card-header-flex">
        <h3><i class="fas fa-calendar-check"></i> All Bookings</h3>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.bookings')); ?>" class="filter-form" id="filterForm">
        <div class="filter-row">
            
            <div class="filter-group" style="position:relative;">
                <label>Customer</label>
                <input
                    type="text"
                    id="customer-search-input"
                    autocomplete="off"
                    placeholder="Type 3+ chars to search..."
                    value="<?php echo e(request('customer_name')); ?>"
                >
                <input type="hidden" name="customer_id" id="customer-hidden-id" value="<?php echo e(request('customer_id')); ?>">
                <input type="hidden" name="customer_name" id="customer-hidden-name" value="<?php echo e(request('customer_name')); ?>">
                <div id="customer-dropdown" style="
                    display:none; position:absolute; top:100%; left:0; right:0; z-index:999;
                    background:#fff; border:1px solid #e2e8f0; border-radius:10px;
                    box-shadow:0 8px 24px rgba(0,0,0,0.10); margin-top:4px;
                    max-height:240px; overflow-y:auto;"></div>
            </div>

            
            <div class="filter-group" style="position:relative;">
                <label>Professional</label>
                <input
                    type="text"
                    id="therapist-search-input"
                    autocomplete="off"
                    placeholder="Type 3+ chars to search..."
                    value="<?php echo e(request('therapist_name')); ?>"
                >
                <input type="hidden" name="therapist_id" id="therapist-hidden-id" value="<?php echo e(request('therapist_id')); ?>">
                <input type="hidden" name="therapist_name" id="therapist-hidden-name" value="<?php echo e(request('therapist_name')); ?>">
                <div id="therapist-dropdown" style="
                    display:none; position:absolute; top:100%; left:0; right:0; z-index:999;
                    background:#fff; border:1px solid #e2e8f0; border-radius:10px;
                    box-shadow:0 8px 24px rgba(0,0,0,0.10); margin-top:4px;
                    max-height:240px; overflow-y:auto;"></div>
            </div>

            <div class="filter-group">
                <label>From Date</label>
                <input type="date" name="from_date" value="<?php echo e(request('from_date')); ?>">
            </div>

            <div class="filter-group">
                <label>To Date</label>
                <input type="date" name="to_date" value="<?php echo e(request('to_date')); ?>">
            </div>

            <div class="filter-group">
                <label>Status</label>
                <select name="status">
                    <option value="all" <?php echo e(request('status', 'all') == 'all' ? 'selected' : ''); ?>>All</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="confirmed" <?php echo e(request('status') == 'confirmed' ? 'selected' : ''); ?>>Confirmed</option>
                    <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>Paid</option>
                    <option value="scheduled" <?php echo e(request('status') == 'scheduled' ? 'selected' : ''); ?>>Scheduled</option>
                    <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                </select>
            </div>

            <div class="filter-group filter-actions">
                <button type="submit" class="btn-filter"><i class="fas fa-filter"></i> Filter</button>
                <a href="<?php echo e(route('admin.bookings')); ?>" class="btn-reset"><i class="fas fa-redo"></i> Reset</a>
            </div>
        </div>
    </form>

    
    <div class="table-controls">
        <div class="controls-left">
            <div class="entries-wrapper">
                <select class="entries-select" onchange="window.location.href='?entries='+this.value">
                    <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($num); ?>" <?php echo e(request('entries', 10) == $num ? 'selected' : ''); ?>><?php echo e($num); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <span class="entries-label">entries per page</span>
            </div>
        </div>
        <div class="controls-right">
            
            <div class="search-box" style="position: relative;">
                <i class="fas fa-search"></i>
                <input type="text" 
                       id="globalSearchInput" 
                       placeholder="Search by name, email, service, status, amount, date..." 
                       value="<?php echo e(request('search')); ?>"
                       autocomplete="off">
                
                <div id="searchSpinner" style="display: none; position: absolute; right: 12px; top: 50%; transform: translateY(-50%);">
                    <i class="fas fa-spinner fa-spin" style="color: #3b82f6;"></i>
                </div>
            </div>
        </div>
    </div>

    
    <div id="tableContainer">
        
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>SR No.</th>
                        <th>Customer</th>
                        <th>Professional</th>
                        <th>Service</th>
                        <th>Appointment</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bookingsTableBody">
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <span class="id-badge"><?php echo e($index + 1 + (($bookings->currentPage() - 1) * $bookings->perPage())); ?></span>
                        </td>
                        <td> 
                            <div class="user-cell">
                                <div class="user-avatar">
                                    <?php if($booking->customerDetails && $booking->customerDetails->profile_photo): ?>
                                        <img src="<?php echo e(asset('public/'.$booking->customerDetails->profile_photo)); ?>" alt="">
                                    <?php else: ?>
                                        <?php echo e(strtoupper(substr($booking->customer->name ?? 'C', 0, 1))); ?>

                                    <?php endif; ?>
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
                                    <?php if($booking->therapistDetails && $booking->therapistDetails->profile_photo): ?>
                                        <img src="<?php echo e(asset('public/'.$booking->therapistDetails->profile_photo)); ?>" alt="">
                                    <?php else: ?>
                                        <?php echo e(strtoupper(substr($booking->therapist->name ?? 'T', 0, 1))); ?>

                                    <?php endif; ?>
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
        <div class="pagination-custom" id="paginationContainer">
            <?php echo e($bookings->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* Filter Form */
    .filter-form {  padding: 18px 20px;  }
    .filter-row { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
    .filter-group { display: flex; flex-direction: column; gap: 6px; min-width: 160px; }
    .filter-group label { font-size: 12px; font-weight: 600; color: #64748b; }
    .filter-group input,
    .filter-group select { padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #334155; background: #fff; outline: none; }
    .filter-group input:focus,
    .filter-group select:focus { border-color: #3b82f6; }
    .filter-actions { flex-direction: row; gap: 10px; }
    .btn-filter,
    .btn-reset { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; }
    .btn-filter { background: #0f172a; color: #fff; }
    .btn-filter:hover { background: #1e293b; }
    .btn-reset { background: #f1f5f9; color: #475569; }
    .btn-reset:hover { background: #e2e8f0; }

    @media (max-width: 768px) {
        .filter-group { min-width: 100%; }
    }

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

    /* Search box styles */
    .search-box {
        position: relative;
    }
    .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }
    .search-box input {
        padding: 10px 40px 10px 40px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        width: 340px;
        outline: none;
        transition: all 0.2s;
    }
    .search-box input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
    }

    /* AJAX Loading Overlay */
    .table-loading {
        opacity: 0.6;
        pointer-events: none;
    }

    /* Dropdown styles for customer/therapist search */
    .dropdown-item {
        padding: 10px 14px;
        cursor: pointer;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s;
    }
    .dropdown-item:hover {
        background: #eff6ff;
    }
    .dropdown-item .name {
        font-weight: 600;
        display: block;
    }
    .dropdown-item .sub {
        color: #94a3b8;
        font-size: 12px;
        display: block;
    }
    .dropdown-empty {
        padding: 14px;
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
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

<?php $__env->startSection('scripts'); ?>
<script>
(function () {

    // ---- SHARED HELPERS ----
    const ddStyle = {
        item:  'padding:10px 14px;cursor:pointer;font-size:13px;color:#334155;border-bottom:1px solid #f1f5f9;transition:background 0.15s;',
        name:  'font-weight:600;display:block;',
        sub:   'color:#94a3b8;font-size:12px;display:block;',
        empty: 'padding:14px;text-align:center;color:#94a3b8;font-size:13px;'
    };

    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function updateTable(params) {
        fetch('<?php echo e(route("admin.bookings")); ?>?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(html => {
            const parser   = new DOMParser();
            const doc      = parser.parseFromString(html, 'text/html');
            const newTableContainer = doc.getElementById('tableContainer');
            const oldTableContainer = document.getElementById('tableContainer');
            if (newTableContainer && oldTableContainer) {
                oldTableContainer.innerHTML = newTableContainer.innerHTML;
            }
            window.history.pushState({}, '', '<?php echo e(route("admin.bookings")); ?>?' + params.toString());
        })
        .catch(() => {});
    }

    // =============================================
    // ---- GLOBAL SEARCH (NEW) ----
    // =============================================
    let searchTimeout;
    const globalSearchInput = document.getElementById('globalSearchInput');
    const searchSpinner = document.getElementById('searchSpinner');
    const tableContainer = document.getElementById('tableContainer');

    globalSearchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        clearTimeout(searchTimeout);

        if (query.length === 0) {
            // Reload without search param, keeping other filters
            const form = document.getElementById('filterForm');
            const params = new URLSearchParams(new FormData(form));
            params.delete('search');
            updateTable(params);
            return;
        }

        searchTimeout = setTimeout(() => {
            performGlobalSearch(query);
        }, 400);
    });

    globalSearchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            clearTimeout(searchTimeout);
            performGlobalSearch(e.target.value.trim());
        }
    });

    function performGlobalSearch(query) {
        searchSpinner.style.display = 'block';
        tableContainer.classList.add('table-loading');

        const form = document.getElementById('filterForm');
        const params = new URLSearchParams(new FormData(form));
        params.set('search', query);
        params.set('entries', <?php echo e(request('entries', 10)); ?>);

        fetch('<?php echo e(route("admin.bookings")); ?>?' + params.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newTableContainer = doc.getElementById('tableContainer');

            if (newTableContainer) {
                tableContainer.innerHTML = newTableContainer.innerHTML;
                window.history.pushState({}, '', '<?php echo e(route("admin.bookings")); ?>?' + params.toString());
            }
        })
        .catch(error => {
            console.error('Global search error:', error);
        })
        .finally(() => {
            searchSpinner.style.display = 'none';
            tableContainer.classList.remove('table-loading');
        });
    }

    // =============================================
    // ---- CUSTOMER SEARCH ----
    // =============================================
    const cInput    = document.getElementById('customer-search-input');
    const cDropdown = document.getElementById('customer-dropdown');
    let   cDebounce;

    function showCustomerDropdown(items) {
        cDropdown.innerHTML = '';
        if (!items.length) {
            cDropdown.innerHTML = `<div style="${ddStyle.empty}">No customers found</div>`;
            cDropdown.style.display = 'block';
            return;
        }
        items.forEach(function (c) {
            const div = document.createElement('div');
            div.style.cssText = ddStyle.item;
            div.innerHTML = `
                <span style="${ddStyle.name}">${escHtml(c.name)}</span>
                <span style="${ddStyle.sub}">${escHtml(c.email)}</span>
            `;
            div.addEventListener('mouseenter', function () { this.style.background = '#eff6ff'; });
            div.addEventListener('mouseleave', function () { this.style.background = ''; });
            div.addEventListener('mousedown', function (e) {
                e.preventDefault();
                cInput.value = c.name;
                document.getElementById('customer-hidden-id').value   = c.id;
                document.getElementById('customer-hidden-name').value = c.name;
                cDropdown.style.display = 'none';

                const form   = cInput.closest('form');
                const params = new URLSearchParams(new FormData(form));
                params.set('customer_id',   c.id);
                params.set('customer_name', c.name);
                updateTable(params);
            });
            cDropdown.appendChild(div);
        });
        cDropdown.style.display = 'block';
    }

    cInput.addEventListener('input', function () {
        const val = this.value.trim();
        document.getElementById('customer-hidden-id').value   = '';
        document.getElementById('customer-hidden-name').value = '';
        clearTimeout(cDebounce);
        if (val.length < 3) { cDropdown.style.display = 'none'; return; }
        cDebounce = setTimeout(function () {
            fetch('<?php echo e(route("admin.customers.search")); ?>?q=' + encodeURIComponent(val), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => showCustomerDropdown(data))
            .catch(() => { cDropdown.style.display = 'none'; });
        }, 300);
    });

    cInput.addEventListener('focus', function () {
        if (this.value.trim().length >= 3) this.dispatchEvent(new Event('input'));
    });
    cInput.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') cDropdown.style.display = 'none';
    });

    // =============================================
    // ---- THERAPIST SEARCH ----
    // =============================================
    const tInput    = document.getElementById('therapist-search-input');
    const tDropdown = document.getElementById('therapist-dropdown');
    let   tDebounce;

    function showTherapistDropdown(items) {
        tDropdown.innerHTML = '';
        if (!items.length) {
            tDropdown.innerHTML = `<div style="${ddStyle.empty}">No therapists found</div>`;
            tDropdown.style.display = 'block';
            return;
        }
        items.forEach(function (t) {
            const div = document.createElement('div');
            div.style.cssText = ddStyle.item;
            div.innerHTML = `
                <span style="${ddStyle.name}">${escHtml(t.full_name)}</span>
                <span style="${ddStyle.sub}">${escHtml(t.specialization ?? 'General')}</span>
            `;
            div.addEventListener('mouseenter', function () { this.style.background = '#eff6ff'; });
            div.addEventListener('mouseleave', function () { this.style.background = ''; });
            div.addEventListener('mousedown', function (e) {
                e.preventDefault();
                tInput.value = t.full_name;
                document.getElementById('therapist-hidden-id').value   = t.user_id;
                document.getElementById('therapist-hidden-name').value = t.full_name;
                tDropdown.style.display = 'none';

                const form   = tInput.closest('form');
                const params = new URLSearchParams(new FormData(form));
                params.set('therapist_id',   t.user_id);
                params.set('therapist_name', t.full_name);
                updateTable(params);
            });
            tDropdown.appendChild(div);
        });
        tDropdown.style.display = 'block';
    }

    tInput.addEventListener('input', function () {
        const val = this.value.trim();
        document.getElementById('therapist-hidden-id').value   = '';
        document.getElementById('therapist-hidden-name').value = '';
        clearTimeout(tDebounce);
        if (val.length < 3) { tDropdown.style.display = 'none'; return; }
        tDebounce = setTimeout(function () {
            fetch('<?php echo e(route("admin.therapists.search")); ?>?q=' + encodeURIComponent(val), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => showTherapistDropdown(data))
            .catch(() => { tDropdown.style.display = 'none'; });
        }, 300);
    });

    tInput.addEventListener('focus', function () {
        if (this.value.trim().length >= 3) this.dispatchEvent(new Event('input'));
    });
    tInput.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tDropdown.style.display = 'none';
    });

    // =============================================
    // ---- DROPDOWN CLOSE ON OUTSIDE CLICK ----
    // =============================================
    document.addEventListener('click', function (e) {
        if (!cInput.contains(e.target) && !cDropdown.contains(e.target)) {
            cDropdown.style.display = 'none';
        }
        if (!tInput.contains(e.target) && !tDropdown.contains(e.target)) {
            tDropdown.style.display = 'none';
        }
    });

    // =============================================
    // ---- FILTER FORM AJAX SUBMIT ----
    // =============================================
    const filterForm = document.getElementById('filterForm');
    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const params = new URLSearchParams(new FormData(filterForm));
        // Add global search if present
        const globalSearch = globalSearchInput.value.trim();
        if (globalSearch) params.set('search', globalSearch);
        updateTable(params);
    });

    // =============================================
    // ---- PAGINATION AJAX ----
    // =============================================
    document.addEventListener('click', function(e) {
        const paginationLink = e.target.closest('.pagination-custom a');
        if (paginationLink) {
            e.preventDefault();

            searchSpinner.style.display = 'block';
            tableContainer.classList.add('table-loading');

            fetch(paginationLink.href, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTableContainer = doc.getElementById('tableContainer');

                if (newTableContainer) {
                    tableContainer.innerHTML = newTableContainer.innerHTML;
                    window.history.pushState({}, '', paginationLink.href);
                }
            })
            .catch(error => {
                console.error('Pagination error:', error);
            })
            .finally(() => {
                searchSpinner.style.display = 'none';
                tableContainer.classList.remove('table-loading');
            });
        }
    });

})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/bookings/index.blade.php ENDPATH**/ ?>