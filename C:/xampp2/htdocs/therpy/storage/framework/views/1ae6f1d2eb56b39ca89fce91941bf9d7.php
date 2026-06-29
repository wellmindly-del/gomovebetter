<?php $__env->startSection('title', 'Customers'); ?>
<?php $__env->startSection('page_title', 'Customer Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-users"></i> All Customers</h3>
        <div class="header-actions">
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
            
            <div class="search-box" style="position: relative;">
                <i class="fas fa-search"></i>
                <input type="text" 
                       id="ajaxSearchInput" 
                       placeholder="Search by name, email, phone, city, status, bookings..." 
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
            <table class="admin-table" id="usersTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Bookings</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th style="width: 80px;">Action</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <span class="row-num">
                                <?php echo e(($users->currentPage() - 1) * $users->perPage() + $loop->iteration); ?>

                            </span>
                        </td>
                        <td>
                            <div class="user-cell-large">
                                <div class="user-avatar-md">
                                    <?php if($user->detail && $user->detail->profile_photo): ?>
                                        <img src="<?php echo e(asset('public/'.$user->detail->profile_photo)); ?>" alt="">
                                    <?php else: ?>
                                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="user-name"><?php echo e($user->name); ?></div>
                                    <div class="user-email"><?php echo e($user->email); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="contact-info">
                                <span><i class="fas fa-phone"></i> <?php echo e($user->phone ?? 'N/A'); ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="location-info">
                                <span><i class="fas fa-map-marker-alt"></i> <?php echo e($user->detail->city ?? 'N/A'); ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="count-badge"><?php echo e($user->therapyBookings->count()); ?></span>
                        </td>
                        <td>
                            <span class="date-text"><?php echo e($user->created_at->format('d M Y')); ?></span>
                        </td>

                        <td>
                            <form action="<?php echo e(route('admin.users.status', $user->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>

                                <select name="is_active"
                                        class="status-select <?php echo e($user->is_active ? 'active' : 'inactive'); ?>"
                                        onchange="this.form.submit()">
                                    <option value="1" <?php echo e($user->is_active ? 'selected' : ''); ?>>
                                        Active
                                    </option>
                                    <option value="0" <?php echo e(!$user->is_active ? 'selected' : ''); ?>>
                                        Inactive
                                    </option>
                                </select>
                            </form>
                        </td>

                        <td>
                            <a href="<?php echo e(route('admin.users.detail', $user->id)); ?>" class="btn-icon" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="empty-state">
                            <div class="empty-icon">👥</div>
                            <h4>No customers found</h4>
                            <p>No registered customers yet.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($users->hasPages()): ?>
        <div class="pagination-custom" id="paginationContainer">
            <?php echo e($users->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .header-actions { display: flex; gap: 12px; }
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
        width: 320px;
        outline: none;
        transition: all 0.2s;
    }
    .search-box input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
    }

    .row-num {
        font-family: monospace;
        font-weight: 700;
        color: #94a3b8;
        font-size: 13px;
    }

    .user-cell-large {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .user-avatar-md {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        overflow: hidden;
    }
    .user-avatar-md img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .user-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 14px;
    }
    .user-email {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 2px;
    }

    .contact-info, .location-info {
        font-size: 13px;
        color: #64748b;
    }
    .contact-info i, .location-info i {
        color: #3b82f6;
        margin-right: 6px;
        font-size: 12px;
    }

    .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        background: #eff6ff;
        color: #3b82f6;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .date-text {
        font-size: 13px;
        color: #64748b;
    }

    .status-pill {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-pill.active {
        background: #dcfce7;
        color: #166534;
    }
    .status-pill.inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-icon:hover {
        background: #3b82f6;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-icon {
        font-size: 48px;
        margin-bottom: 16px;
    }
    .empty-state h4 {
        color: #334155;
        margin-bottom: 8px;
    }
    .empty-state p {
        color: #94a3b8;
        font-size: 14px;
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

    /* AJAX Loading Overlay */
    .table-loading {
        opacity: 0.6;
        pointer-events: none;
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
(function() {
    let searchTimeout;
    const searchInput = document.getElementById('ajaxSearchInput');
    const spinner = document.getElementById('searchSpinner');
    const tableContainer = document.getElementById('tableContainer');
    const currentEntries = <?php echo e(request('entries', 10)); ?>;

    // Debounced AJAX search
    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();

        clearTimeout(searchTimeout);

        if (query.length === 0) {
            // If empty, reload page without search param
            window.location.href = '<?php echo e(route('admin.users')); ?>?entries=' + currentEntries;
            return;
        }

        searchTimeout = setTimeout(() => {
            performSearch(query);
        }, 400); // 400ms debounce
    });

    // Also handle Enter key for immediate search
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            clearTimeout(searchTimeout);
            performSearch(e.target.value.trim());
        }
    });

    function performSearch(query) {
        spinner.style.display = 'block';
        tableContainer.classList.add('table-loading');

        const url = '<?php echo e(route('admin.users')); ?>?search=' + encodeURIComponent(query) + '&entries=' + currentEntries;

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
        .then(response => response.text())
        .then(html => {
            // Parse the returned HTML and extract just the table container
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newTableContainer = doc.getElementById('tableContainer');

            if (newTableContainer) {
                tableContainer.innerHTML = newTableContainer.innerHTML;

                // Update URL without reload (optional - for browser history)
                window.history.pushState({}, '', url);
            }
        })
        .catch(error => {
            console.error('Search error:', error);
        })
        .finally(() => {
            spinner.style.display = 'none';
            tableContainer.classList.remove('table-loading');
        });
    }

    // Handle pagination clicks via AJAX
    document.addEventListener('click', function(e) {
        const paginationLink = e.target.closest('.pagination-custom a');
        if (paginationLink) {
            e.preventDefault();

            spinner.style.display = 'block';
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
                spinner.style.display = 'none';
                tableContainer.classList.remove('table-loading');
            });
        }
    });
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/users/index.blade.php ENDPATH**/ ?>