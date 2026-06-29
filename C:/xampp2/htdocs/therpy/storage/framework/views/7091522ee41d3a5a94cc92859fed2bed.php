<?php $__env->startSection('title', 'Contact Queries'); ?>
<?php $__env->startSection('page_title', 'Contact & Support Queries'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-envelope"></i> Contact Queries</h3>
        <div class="header-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search queries..." id="searchInput">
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
                    <th style="width: 50px;">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="row-num"><?php echo e($loop->iteration); ?></span></td>
                    <td>
                        <div class="user-cell-large">
                            <div class="user-avatar-md" style="background: linear-gradient(135deg, #ec4899, #db2777); width: 36px; height: 36px; font-size: 14px;">
                                <?php echo e(strtoupper(substr($contact->name ?? 'U', 0, 1))); ?>

                            </div>
                            <span class="user-name" style="font-size: 13px;"><?php echo e($contact->name); ?></span>
                        </div>
                    </td>
                    <td>
                        <a href="mailto:<?php echo e($contact->email); ?>" class="email-link">
                            <i class="fas fa-envelope"></i> <?php echo e($contact->email); ?>

                        </a>
                    </td>
                    <td>
                        <span class="subject-text"><?php echo e($contact->subject ?? 'General Query'); ?></span>
                    </td>
                    <td>
                        <span class="message-preview"><?php echo e(\Illuminate\Support\Str::limit($contact->message, 60)); ?></span>
                    </td>
                    <td>
                        <span class="date-text"><?php echo e($contact->created_at->format('d M Y')); ?></span>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.contacts.show', $contact->id)); ?>" class="btn-icon" title="View Full Message">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="empty-state">
                        <div class="empty-icon">📧</div>
                        <h4>No queries found</h4>
                        <p>No contact submissions yet.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($contacts->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($contacts->links()); ?>

    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .search-box { position: relative; }
    .search-box i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }
    .search-box input { padding: 10px 14px 10px 40px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 14px; width: 280px; outline: none; transition: all 0.2s; }
    .search-box input:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59,130,246,0.1); }

    .row-num { font-family: monospace; font-weight: 700; color: #94a3b8; font-size: 13px; }

    .user-cell-large { display: flex; align-items: center; gap: 10px; }
    .user-avatar-md { border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; }
    .user-name { font-weight: 700; color: #0f172a; }

    .email-link {
        color: #3b82f6;
        text-decoration: none;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .email-link:hover { color: #1d4ed8; text-decoration: underline; }
    .email-link i { font-size: 12px; }

    .subject-text {
        font-weight: 600;
        color: #334155;
        font-size: 13px;
        background: #f8fafc;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .message-preview {
        font-size: 13px;
        color: #64748b;
        max-width: 200px;
        display: inline-block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .date-text { font-size: 13px; color: #64748b; }

    .btn-icon { width: 36px; height: 36px; border-radius: 10px; background: #f1f5f9; color: #64748b; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s; }
    .btn-icon:hover { background: #3b82f6; color: #fff; }

    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon { font-size: 48px; margin-bottom: 16px; }
    .empty-state h4 { color: #334155; margin-bottom: 8px; }
    .empty-state p { color: #94a3b8; font-size: 14px; }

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
.pagination-custom [aria-disabled="true"] .relative.inline-flex,
.pagination-custom span.relative.inline-flex.cursor-default {
    opacity: 0.25;
    cursor: not-allowed;
    background: #f8fafc !important;
    color: #cbd5e1 !important;
    border-color: #e2e8f0 !important;
    transform: none !important;
    box-shadow: none !important;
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
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/contacts/index.blade.php ENDPATH**/ ?>