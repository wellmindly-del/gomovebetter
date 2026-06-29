<?php $__env->startSection('title', 'Payments'); ?>
<?php $__env->startSection('page_title', 'Payment & Transactions'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-credit-card"></i> All Transactions</h3>
        <div class="header-actions">
            <div class="summary-pills">
                <span class="summary-pill success">
                    <i class="fas fa-check-circle"></i> Success: <?php echo e($payments->where('status', 'success')->count()); ?>

                </span>
                <span class="summary-pill pending">
                    <i class="fas fa-clock"></i> Pending: <?php echo e($payments->where('status', 'pending')->count()); ?>

                </span>
                <span class="summary-pill failed">
                    <i class="fas fa-times-circle"></i> Failed: <?php echo e($payments->where('status', 'failed')->count()); ?>

                </span>
            </div>
        </div>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.payments')); ?>" class="filter-form" id="payment-filter-form">
        <div class="filter-row">

            
            <div class="filter-group" style="position:relative;">
                <label>Customer</label>
                <input
                    type="text"
                    id="pay-customer-input"
                    autocomplete="off"
                    placeholder="Type 3+ chars to search..."
                    value="<?php echo e(request('customer_name')); ?>"
                >
                <input type="hidden" name="customer_id"   id="pay-customer-id"   value="<?php echo e(request('customer_id')); ?>">
                <input type="hidden" name="customer_name" id="pay-customer-name" value="<?php echo e(request('customer_name')); ?>">
                <div id="pay-customer-dropdown" class="ajax-dropdown"></div>
            </div>

                               
            <div class="filter-group" style="position:relative;">
                <label>Booking ID</label>
                <input
                    type="text"
                    id="pay-booking-input"
                    autocomplete="off"
                    placeholder="Type booking ID..."
                    value="<?php echo e(request('booking_id')); ?>"
                >
                <input type="hidden" name="booking_id" id="pay-booking-id" value="<?php echo e(request('booking_id')); ?>">
                <div id="pay-booking-dropdown" class="ajax-dropdown"></div>
            </div>

            
            <div class="filter-group" style="position:relative;">
                <label>Amount Range</label>
                <input
                    type="text"
                    id="pay-amount-input"
                    autocomplete="off"
                    placeholder="Type amount or range..."
                    value="<?php echo e(request('amount') ? '₹'.request('amount') : ''); ?>"
                >
                <input type="hidden" name="amount" id="pay-amount-hidden" value="<?php echo e(request('amount')); ?>">
                <div id="pay-amount-dropdown" class="ajax-dropdown"></div>
            </div>

            <!-- 
            <div class="filter-group">
                <label>From Date</label>
                <input type="date" name="from_date" id="pay-from-date" value="<?php echo e(request('from_date')); ?>">
            </div>

            
            <div class="filter-group">
                <label>To Date</label>
                <input type="date" name="to_date" id="pay-to-date" value="<?php echo e(request('to_date')); ?>">
            </div> -->

            
            <div class="filter-group filter-actions">
                <button type="submit" class="btn-filter"><i class="fas fa-filter"></i> Filter</button>
                <a href="<?php echo e(route('admin.payments')); ?>" class="btn-reset" id="pay-reset-btn">
                    <i class="fas fa-redo"></i> Reset
                </a>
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
    </div>

    
    <div id="pay-table-wrapper">

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>SR NO.</th>
                        <th>Payment ID</th>
                        <th>Booking</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <!-- <th>Method</th> -->
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="row-num"><?php echo e($payments->firstItem() + $loop->index); ?></span></td>
                        <td>
                            <span class="payment-id"><?php echo e($payment->payment_id ?? 'N/A'); ?></span>
                        </td>
                        <td>
                            <span class="booking-ref">#<?php echo e($payment->booking_id); ?></span>
                        </td>
                        <td>
                            <div class="user-cell-large">
                                <div class="user-avatar-md" style="background: linear-gradient(135deg, #f59e0b, #d97706); width: 36px; height: 36px; font-size: 14px;">
                                    <?php echo e(strtoupper(substr($payment->name ?? 'U', 0, 1))); ?>

                                </div>
                                <div>
                                    <div class="user-name" style="font-size: 13px;"><?php echo e($payment->name ?? 'N/A'); ?></div>
                                    <div class="user-email" style="font-size: 11px;"><?php echo e($payment->email ?? ''); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="amount-large"><?php echo e($payment->currency ?? 'INR'); ?> <?php echo e(number_format($payment->amount, 2)); ?></span>
                        </td>
                        <!-- <td>
                            <span class="method-badge">
                                <i class="fas fa-<?php echo e($payment->method == 'card' ? 'credit-card' : ($payment->method == 'upi' ? 'mobile-alt' : 'wallet')); ?>"></i>
                                <?php echo e(ucfirst($payment->method ?? 'Online')); ?>

                            </span>
                        </td> -->
                        <td>
                            <span class="tx-status-badge <?php echo e($payment->status); ?>">
                                <i class="fas fa-<?php echo e($payment->status == 'success' ? 'check' : ($payment->status == 'pending' ? 'clock' : 'times')); ?>"></i>
                                <?php echo e(ucfirst($payment->status)); ?>

                            </span>
                        </td>
                        <td>
                            <span class="date-text"><?php echo e($payment->created_at ? $payment->created_at->format('d M Y, h:i A') : 'N/A'); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="empty-state">
                            <div class="empty-icon">💳</div>
                            <h4>No transactions found</h4>
                            <p>No payments match your filters.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($payments->hasPages()): ?>
        <div class="pagination-custom">
            <?php echo e($payments->links()); ?>

        </div>
        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ===== FILTER FORM ===== */
    .filter-form { padding: 18px 20px; }
    .filter-row { display: flex; align-items: flex-end; gap: 16px; flex-wrap: wrap; }
    .filter-group { display: flex; flex-direction: column; gap: 6px; min-width: 160px; }
    .filter-group label { font-size: 12px; font-weight: 600; color: #64748b; }
    .filter-group input,
    .filter-group select {
        padding: 9px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        outline: none;
    }
    .filter-group input:focus,
    .filter-group select:focus { border-color: #3b82f6; }
    .filter-actions { flex-direction: row; gap: 10px; }
    .btn-filter,
    .btn-reset {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-filter { background: #0f172a; color: #fff; }
    .btn-filter:hover { background: #1e293b; }
    .btn-reset { background: #f1f5f9; color: #475569; }
    .btn-reset:hover { background: #e2e8f0; }

    /* ===== AJAX DROPDOWN ===== */
    .ajax-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 999;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.10);
        margin-top: 4px;
        max-height: 240px;
        overflow-y: auto;
    }

    /* ===== SUMMARY PILLS ===== */
    .summary-pills { display: flex; gap: 10px; }
    .summary-pill {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .summary-pill.success { background: #dcfce7; color: #166534; }
    .summary-pill.pending { background: #fef3c7; color: #92400e; }
    .summary-pill.failed  { background: #fee2e2; color: #991b1b; }

    /* ===== TABLE CELLS ===== */
    .payment-id {
        font-family: monospace;
        font-weight: 700;
        color: #0f172a;
        font-size: 13px;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .booking-ref { font-family: monospace; font-weight: 700; color: #3b82f6; font-size: 13px; }
    .amount-large { font-weight: 800; color: #0f172a; font-size: 15px; }
    .method-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #eff6ff;
        color: #3b82f6;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .tx-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }
    .tx-status-badge.success { background: #dcfce7; color: #166534; }
    .tx-status-badge.pending { background: #fef3c7; color: #92400e; }
    .tx-status-badge.failed  { background: #fee2e2; color: #991b1b; }

    .user-cell-large { display: flex; align-items: center; gap: 10px; }
    .user-avatar-md  { border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; }
    .user-name  { font-weight: 700; color: #0f172a; }
    .user-email { color: #94a3b8; }
    .date-text  { font-size: 13px; color: #64748b; }

    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon  { font-size: 48px; margin-bottom: 16px; }
    .empty-state h4 { color: #334155; margin-bottom: 8px; }
    .empty-state p  { color: #94a3b8; font-size: 14px; }

    /* Loading state */
    #pay-table-wrapper {
        transition: opacity 0.2s ease;
    }
    #pay-table-wrapper.loading {
        opacity: 0.4;
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .filter-group { min-width: 100%; }
        .summary-pills { flex-wrap: wrap; }
    }

    /* ===== OCEAN TEAL GLOW PAGINATION ===== */
    .pagination-custom { margin-top: 32px; display: flex; justify-content: flex-end;  }
    .pagination-custom nav { display: flex; align-items: center; }
    .pagination-custom .sm\:hidden { display: none !important; }
    .pagination-custom .hidden.sm\:flex-1 { display: flex !important; flex: 1; align-items: center; justify-content: space-between; gap: 24px; }
    .pagination-custom .text-sm.text-gray-700,
    .pagination-custom .text-sm.dark\:text-gray-400 { font-size: 13px; font-weight: 500; color: #94a3b8 !important; margin: 0; }
    .pagination-custom .text-sm .font-medium { color: #0f172a; font-weight: 700; }
    .pagination-custom .relative.z-0 { display: flex; gap: 10px; box-shadow: none !important; border-radius: 0 !important; padding: 6px; }
    .pagination-custom .relative.inline-flex {
        display: flex !important; align-items: center; justify-content: center;
        min-width: 46px; height: 46px; padding: 0 16px; font-size: 14px; font-weight: 600;
        color: #475569 !important; background: #ffffff !important; border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important; box-shadow: 0 2px 4px rgba(0,0,0,0.02), 0 4px 8px rgba(0,0,0,0.01) !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; text-decoration: none;
        margin: 0 !important; position: relative; overflow: hidden;
    }
    .pagination-custom .-ml-px { margin-left: 0 !important; }
    .pagination-custom .relative.inline-flex svg { width: 18px; height: 18px; color: #64748b; transition: all 0.3s; }
    .pagination-custom a.relative.inline-flex:hover {
        background: #ffffff !important; color: #0f172a !important; border-color: #5eead4 !important;
        transform: translateY(-4px);
        box-shadow: 0 0 0 1px rgba(20,184,166,0.15), 0 8px 20px -4px rgba(20,184,166,0.15), 0 16px 40px -8px rgba(20,184,166,0.08) !important;
        z-index: 10 !important;
    }
    .pagination-custom a.relative.inline-flex:hover svg { color: #0d9488; }
    .pagination-custom [aria-current="page"] .relative.inline-flex,
    .pagination-custom span[aria-current="page"] .relative.inline-flex,
    .pagination-custom .cursor-default[aria-current="page"] {
        background: linear-gradient(135deg, #0d9488 0%, #06b6d4 50%, #3b82f6 100%) !important;
        color: #ffffff !important; border-color: transparent !important; font-weight: 700 !important;
        box-shadow: 0 0 0 1px rgba(6,182,212,0.3), 0 4px 20px rgba(6,182,212,0.3), 0 8px 40px rgba(6,182,212,0.2), 0 0 60px rgba(6,182,212,0.1) !important;
        transform: translateY(-4px) scale(1.05); z-index: 20 !important; text-shadow: 0 1px 2px rgba(0,0,0,0.1);
            opacity: 1;
    cursor: not-allowed;
    /* background: #f8fafc !important; */
    color: #fff !important;
    border-color: #e2e8f0 !important;
    transform: none !important;
    box-shadow: none !important;
    }
    .pagination-custom [aria-current="page"] .relative.inline-flex::before,
    .pagination-custom span[aria-current="page"] .relative.inline-flex::before {
        content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite; pointer-events: none;
    }
    @keyframes shimmer { 0% { left: -100%; } 100% { left: 100%; } }
    .pagination-custom .relative.z-0 > span:first-child .relative.inline-flex,
    .pagination-custom .relative.z-0 > a:first-child .relative.inline-flex,
    .pagination-custom .relative.z-0 > span:last-child .relative.inline-flex,
    .pagination-custom .relative.z-0 > a:last-child .relative.inline-flex { padding: 0 22px; font-weight: 700; background: #f8fafc !important; }
    .pagination-custom .relative.z-0 > a:first-child .relative.inline-flex:hover,
    .pagination-custom .relative.z-0 > a:last-child .relative.inline-flex:hover { background: #ffffff !important; }
    .pagination-custom a.relative.inline-flex:active { transform: translateY(-1px) scale(0.97); transition-duration: 0.1s; }
    .pagination-custom .rounded-l-md, .pagination-custom .rounded-r-md { border-radius: 14px !important; }
    .pagination-custom .focus\:ring, .pagination-custom .focus\:outline-none { outline: none !important; box-shadow: none !important; }
    .pagination-custom .dark\:bg-gray-800, .pagination-custom .dark\:border-gray-600,
    .pagination-custom .dark\:text-gray-300, .pagination-custom .dark\:text-gray-400,
    .pagination-custom .dark\:text-gray-600 { background: #ffffff !important; border-color: #e2e8f0 !important; color: #475569 !important; }
    @media (max-width: 640px) {
        .pagination-custom { justify-content: center; }
        .pagination-custom .hidden.sm\:flex-1 { flex-direction: column; gap: 12px; }
        .pagination-custom .relative.inline-flex { min-width: 40px; height: 40px; padding: 0 12px; font-size: 12px; border-radius: 12px !important; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
(function () {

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

    // =============================================
    // ---- AJAX TABLE UPDATE ----
    // =============================================
    const wrapper = document.getElementById('pay-table-wrapper');

    function buildParams() {
        const p = new URLSearchParams();
        const custId     = document.getElementById('pay-customer-id').value;
        const custName   = document.getElementById('pay-customer-name').value;
        const bookingId  = document.getElementById('pay-booking-id').value;
        const amount     = document.getElementById('pay-amount-hidden').value;
        
        const entriesSelect = document.querySelector('.entries-select');
        if (entriesSelect) p.set('entries', entriesSelect.value);
        
        if (custId)     p.set('customer_id',   custId);
        if (custName)   p.set('customer_name', custName);
        if (bookingId)  p.set('booking_id',    bookingId);
        if (amount)     p.set('amount',        amount);

        console.log('BuildParams:', {custId, bookingId, amount, query: p.toString()});
        return p;
    }

    function updateTable(params) {
        wrapper.classList.add('loading');

        const url = '<?php echo e(route("admin.payments")); ?>?' + params.toString();
        console.log('Fetching URL:', url);

        fetch('<?php echo e(route("admin.payments")); ?>?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.text())
        .then(html => {
             console.log('Response received, length:', html.length);
            const doc     = new DOMParser().parseFromString(html, 'text/html');
            const newWrap = doc.getElementById('pay-table-wrapper');
             if (newWrap) {
                wrapper.innerHTML = newWrap.innerHTML;
                console.log('Table updated'); // Debug
            } else {
                console.error('pay-table-wrapper not found in response');
            }
            // if (newWrap) wrapper.innerHTML = newWrap.innerHTML;
            bindPaginationLinks();
            window.history.pushState({}, '', '<?php echo e(route("admin.payments")); ?>?' + params.toString());
        })
        .catch(err => console.error('AJAX Error:', err))
        .finally(() => wrapper.classList.remove('loading'));
    }

    function bindPaginationLinks() {
        wrapper.querySelectorAll('.pagination-custom a').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url    = new URL(this.href);
                const params = url.searchParams;
                const custId    = document.getElementById('pay-customer-id').value;
                const custName  = document.getElementById('pay-customer-name').value;
                const bookingId = document.getElementById('pay-booking-id').value;
                const amount    = document.getElementById('pay-amount-hidden').value;
                
                if (custId)    params.set('customer_id',   custId);
                if (custName)  params.set('customer_name', custName);
                if (bookingId) params.set('booking_id',    bookingId);
                if (amount)    params.set('amount',        amount);
                updateTable(params);
            });
        });
    }

    bindPaginationLinks();

    // =============================================
    // ---- GENERIC AJAX DROPDOWN SETUP ----
    // =============================================
    function setupAjaxDropdown(inputId, hiddenId, dropdownId, routeUrl, minChars, onSelect) {
        const input    = document.getElementById(inputId);
        const hidden   = document.getElementById(hiddenId);
        const dropdown = document.getElementById(dropdownId);
        let debounce;

        function showDropdown(items) {
            dropdown.innerHTML = '';
            if (!items.length) {
                dropdown.innerHTML = `<div style="${ddStyle.empty}">No results found</div>`;
                dropdown.style.display = 'block';
                return;
            }
            items.forEach(function (item) {
                const div = document.createElement('div');
                div.style.cssText = ddStyle.item;
                div.innerHTML = `
                    <span style="${ddStyle.name}">${escHtml(item.label)}</span>
                    <span style="${ddStyle.sub}">${escHtml(item.sub)}</span>
                `;
                div.addEventListener('mouseenter', function () { this.style.background = '#eff6ff'; });
                div.addEventListener('mouseleave', function () { this.style.background = ''; });
                div.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    onSelect(item, input, hidden);
                    dropdown.style.display = 'none';
                    updateTable(buildParams());
                });
                dropdown.appendChild(div);
            });
            dropdown.style.display = 'block';
        }

        input.addEventListener('input', function () {
            const val = this.value.trim();
            hidden.value = '';
            clearTimeout(debounce);
            if (val.length < minChars) { dropdown.style.display = 'none'; return; }
            
            debounce = setTimeout(function () {
                fetch(routeUrl + '?q=' + encodeURIComponent(val), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => showDropdown(data))
                .catch(() => { dropdown.style.display = 'none'; });
            }, 300);
        });

        input.addEventListener('focus', function () {
            if (this.value.trim().length >= minChars) this.dispatchEvent(new Event('input'));
        });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') dropdown.style.display = 'none';
        });
    }

    // // ---- CUSTOMER SEARCH ----
    // setupAjaxDropdown( 
    //     'pay-customer-input',
    //     'pay-customer-id',
    //     'pay-customer-dropdown',
    //     '<?php echo e(route("admin.payments.customers.search")); ?>',
    //     3,
    //     function(item, input, hidden) {
    //         input.value = item.label;
    //         hidden.value = item.id;
    //         document.getElementById('pay-customer-name').value = item.name || item.label;
    //     }
    // );

    // CUSTOMER SEARCH - direct custom implementation
(function() {
    const input    = document.getElementById('pay-customer-input');
    const hiddenId = document.getElementById('pay-customer-id');
    const hiddenName = document.getElementById('pay-customer-name');
    const dropdown = document.getElementById('pay-customer-dropdown');
    let debounce;

    input.addEventListener('input', function () {
        const val = this.value.trim();
        hiddenId.value = '';
        hiddenName.value = '';
        clearTimeout(debounce);

        if (val.length < 3) { dropdown.style.display = 'none'; return; }

        debounce = setTimeout(function () {
            fetch('<?php echo e(route("admin.payments.customers.search")); ?>?q=' + encodeURIComponent(val), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(function(data) {
                dropdown.innerHTML = '';

                if (!data.length) {
                    dropdown.innerHTML = '<div style="padding:14px;text-align:center;color:#94a3b8;font-size:13px;">No customers found</div>';
                    dropdown.style.display = 'block';
                    return;
                }

                data.forEach(function(customer) {
                    const div = document.createElement('div');
                    div.style.cssText = 'padding:10px 14px;cursor:pointer;font-size:13px;color:#334155;border-bottom:1px solid #f1f5f9;';
                    div.innerHTML = `
                        <span style="font-weight:600;display:block;">${customer.name}</span>
                        <span style="color:#94a3b8;font-size:12px;">${customer.email}</span>
                    `;
                    div.addEventListener('mouseenter', function() { this.style.background = '#eff6ff'; });
                    div.addEventListener('mouseleave', function() { this.style.background = ''; });
                    div.addEventListener('mousedown', function(e) {
                        e.preventDefault();
                        input.value      = customer.name;
                        hiddenId.value   = customer.id;
                        hiddenName.value = customer.name;
                        dropdown.style.display = 'none';
                        updateTable(buildParams());
                    });
                    dropdown.appendChild(div);
                });

                dropdown.style.display = 'block';
            })
            .catch(function() { dropdown.style.display = 'none'; });
        }, 300);
    });

    // Close on outside click
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
})();


 

    // ---- BOOKING ID SEARCH ----
    setupAjaxDropdown(
        'pay-booking-input',
        'pay-booking-id',
        'pay-booking-dropdown',
        '<?php echo e(route("admin.payments.bookings.search")); ?>',
        1,
        function(item, input, hidden) {
            input.value = item.label;
            hidden.value = item.id;
        }
    );

    // ---- AMOUNT SEARCH ----
    setupAjaxDropdown(
        'pay-amount-input',
        'pay-amount-hidden',
        'pay-amount-dropdown',
        '<?php echo e(route("admin.payments.amounts.search")); ?>',
        1,
        function(item, input, hidden) {
            input.value = item.label;
            if (item.is_range) {
                // Range ke liye special format
                hidden.value = item.id; // "min-max" format
            } else {
                hidden.value = item.id;
            }
        }
    );

    // =============================================
    // ---- RESET BUTTON ----
    // =============================================
    document.getElementById('pay-reset-btn').addEventListener('click', function (e) {
        e.preventDefault();
        
        // Customer reset
        document.getElementById('pay-customer-input').value = '';
        document.getElementById('pay-customer-id').value = '';
        document.getElementById('pay-customer-name').value = '';
        
        // Booking ID reset
        document.getElementById('pay-booking-input').value = '';
        document.getElementById('pay-booking-id').value = '';
        
        // Amount reset
        document.getElementById('pay-amount-input').value = '';
        document.getElementById('pay-amount-hidden').value = '';
        
        updateTable(new URLSearchParams());
    });

    // =============================================
    // ---- FILTER FORM SUBMIT — AJAX ----
    // =============================================
    document.getElementById('payment-filter-form').addEventListener('submit', function (e) {
        e.preventDefault();
        updateTable(buildParams());
    });

    // ---- DROPDOWN CLOSE ON OUTSIDE CLICK ----
    document.addEventListener('click', function (e) {
        ['pay-customer', 'pay-booking', 'pay-amount'].forEach(function(prefix) {
            const input = document.getElementById(prefix + '-input');
            const dropdown = document.getElementById(prefix + '-dropdown');
            if (input && dropdown && !input.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    });

})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/payments/index.blade.php ENDPATH**/ ?>