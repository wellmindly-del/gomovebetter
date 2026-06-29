<?php $__env->startSection('title', 'Blogs'); ?>
<?php $__env->startSection('page_title', 'Blogs Page'); ?>

<?php $__env->startSection('styles'); ?>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.css" rel="stylesheet">

<style>
    /* ── Stats Pills (top right) ── */
    .summary-pills { display: flex; gap: 10px; flex-wrap: wrap; }
    .summary-pill {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .summary-pill.total   { background: #ede9fe; color: #5b21b6; }
    .summary-pill.live    { background: #dcfce7; color: #166534; }
    .summary-pill.draft   { background: #fef3c7; color: #92400e; }
    .summary-pill.views   { background: #fce7f3; color: #9d174d; }

    /* ── Table Controls ── */
    .table-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .controls-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .controls-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .entries-wrapper { display: flex; align-items: center; gap: 8px; }
    .entries-select {
        padding: 7px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        outline: none;
        cursor: pointer;
    }
    .entries-label { font-size: 13px; color: #64748b; }

    .search-box {
        position: relative;
    }
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
    }
    .search-box input {
        padding: 8px 12px 8px 34px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        outline: none;
        width: 240px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .search-box input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }

    .filter-select {
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        outline: none;
        cursor: pointer;
        min-width: 140px;
    }

    .btn-reset {
        width: 36px;
        height: 36px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-reset:hover {
        border-color: #3b82f6;
        color: #3b82f6;
        background: #eff6ff;
    }

    .btn-new {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-new:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(59,130,246,0.35);
        color: #fff;
    }

    /* ── Blog cell ── */
    .blog-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .blog-thumb {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }
    .blog-thumb-placeholder {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: linear-gradient(135deg, #e0e7ff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6366f1;
        font-size: 18px;
        flex-shrink: 0;
    }
    .blog-title {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .blog-slug {
        font-size: 11px;
        color: #94a3b8;
        font-family: monospace;
        margin-top: 2px;
    }

    /* ── Category badge ── */
    .cat-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .cat-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ── Status badges ── */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-badge.published { background: #dcfce7; color: #166534; }
    .status-badge.draft     { background: #fef3c7; color: #92400e; }
    .status-dot-pulse {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    /* ── Views ── */
    .views-num {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    /* ── Date ── */
    .date-text { font-size: 13px; color: #64748b; }

    /* ── Row Actions ── */
    .actions-cell {
        display: flex;
        align-items: center;
        gap: 4px;
        opacity: 1;
        transition: opacity 0.2s;
    }
    .admin-table tbody tr:hover .actions-cell { opacity: 1; }

    .action-btn {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .action-btn:hover        { border-color: #3b82f6; color: #3b82f6; background: #eff6ff; }
    .action-btn.danger:hover { border-color: #ef4444; color: #ef4444; background: #fef2f2; }

    /* ── Empty State ── */
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon  { font-size: 48px; margin-bottom: 16px; color: #cbd5e1; }
    .empty-state h4 { color: #334155; margin-bottom: 8px; font-size: 16px; }
    .empty-state p  { color: #94a3b8; font-size: 14px; margin-bottom: 20px; }

    /* ── Pagination (same as payments page) ── */
    .pagination-custom {
        margin-top: 32px;
        display: flex;
        justify-content: flex-end;
    }
    .pagination-custom nav { display: flex; align-items: center; }
    .pagination-custom .sm\:hidden { display: none !important; }
    .pagination-custom .hidden.sm\:flex-1 {
        display: flex !important; flex: 1; align-items: center;
        justify-content: space-between; gap: 24px;
    }
    .pagination-custom .text-sm.text-gray-700,
    .pagination-custom .text-sm.dark\:text-gray-400 {
        font-size: 13px; font-weight: 500; color: #94a3b8 !important; margin: 0;
    }
    .pagination-custom .text-sm .font-medium { color: #0f172a; font-weight: 700; }
    .pagination-custom .relative.z-0 {
        display: flex; gap: 10px; box-shadow: none !important;
        border-radius: 0 !important; padding: 6px;
    }
    .pagination-custom .relative.inline-flex {
        display: flex !important; align-items: center; justify-content: center;
        min-width: 46px; height: 46px; padding: 0 16px; font-size: 14px;
        font-weight: 600; color: #475569 !important; background: #ffffff !important;
        border: 1px solid #e2e8f0 !important; border-radius: 14px !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
        transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
        cursor: pointer; text-decoration: none; margin: 0 !important;
        position: relative; overflow: hidden;
    }
    .pagination-custom .-ml-px { margin-left: 0 !important; }
    .pagination-custom .relative.inline-flex svg { width: 18px; height: 18px; color: #64748b; transition: all 0.3s; }
    .pagination-custom a.relative.inline-flex:hover {
        background: #ffffff !important; color: #0f172a !important;
        border-color: #5eead4 !important; transform: translateY(-4px);
        box-shadow: 0 0 0 1px rgba(20,184,166,0.15), 0 8px 20px -4px rgba(20,184,166,0.15) !important;
        z-index: 10 !important;
    }
    .pagination-custom a.relative.inline-flex:hover svg { color: #0d9488; }
    .pagination-custom [aria-current="page"] .relative.inline-flex,
    .pagination-custom span[aria-current="page"] .relative.inline-flex,
    .pagination-custom .cursor-default[aria-current="page"] {
        background: linear-gradient(135deg, #0d9488 0%, #06b6d4 50%, #3b82f6 100%) !important;
        color: #ffffff !important; border-color: transparent !important;
        font-weight: 700 !important;
        box-shadow: 0 0 0 1px rgba(6,182,212,0.3), 0 4px 20px rgba(6,182,212,0.3) !important;
        transform: translateY(-4px) scale(1.05); z-index: 20 !important;
         cursor: not-allowed;
    /* background: #f8fafc !important; */
    color: #fff !important;
    border-color: #e2e8f0 !important;
    transform: none !important;
    box-shadow: none !important;
    }
    .pagination-custom [aria-current="page"] .relative.inline-flex::before,
    .pagination-custom span[aria-current="page"] .relative.inline-flex::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite; pointer-events: none;
    }
    @keyframes shimmer { 0% { left: -100%; } 100% { left: 100%; } }
    .pagination-custom a.relative.inline-flex:active {
        transform: translateY(-1px) scale(0.97); transition-duration: 0.1s;
    }
    .pagination-custom .rounded-l-md,
    .pagination-custom .rounded-r-md { border-radius: 14px !important; }
    .pagination-custom .dark\:bg-gray-800,
    .pagination-custom .dark\:border-gray-600,
    .pagination-custom .dark\:text-gray-300 {
        background: #ffffff !important; border-color: #e2e8f0 !important; color: #475569 !important;
    }

    @media (max-width: 640px) {
        .search-box input { width: 100%; }
        .table-controls { flex-direction: column; align-items: stretch; }
        .pagination-custom { justify-content: center; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">

    
    <div class="card-header-flex">
        <h3><i class="fas fa-blog"></i> All Blogs</h3>
        <div class="header-actions">
            <div class="summary-pills">
                <span class="summary-pill total">
                    <i class="fas fa-layer-group"></i> Total: <?php echo e($stats['total']); ?>

                </span>
                <span class="summary-pill live">
                    <i class="fas fa-circle-check"></i> Published: <?php echo e($stats['published']); ?>

                </span>
                <span class="summary-pill draft">
                    <i class="fas fa-pen-ruler"></i> Draft: <?php echo e($stats['draft']); ?>

                </span>
                <span class="summary-pill views">
                    <i class="fas fa-eye"></i> Views: <?php echo e(number_format($stats['total_views'])); ?>

                </span>
            </div>
        </div>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.blogs')); ?>" id="filterForm">
        <div class="table-controls">
            <div class="controls-left">
                <div class="entries-wrapper">
                    <select name="entries" class="entries-select" onchange="document.getElementById('filterForm').submit()">
                        <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($num); ?>" <?php echo e(request('entries', 10) == $num ? 'selected' : ''); ?>><?php echo e($num); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <span class="entries-label">entries per page</span>
                </div>
                <select name="status" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="all">All Status</option>
                    <option value="published" <?php echo e(request('status') == 'published' ? 'selected' : ''); ?>>Published</option>
                    <option value="draft" <?php echo e(request('status') == 'draft' ? 'selected' : ''); ?>>Draft</option>
                </select>
                <select name="category" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="controls-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Search blogs..." value="<?php echo e(request('search')); ?>"
                        onkeyup="if(event.key==='Enter') document.getElementById('filterForm').submit()">
                </div>
                <a href="<?php echo e(route('admin.blogs')); ?>" class="btn-reset" title="Reset filters">
                    <i class="fas fa-rotate-right"></i>
                </a>
                <a href="<?php echo e(route('admin.blog.create')); ?>" class="btn-new">
                    <i class="fas fa-plus"></i> New Blog
                </a>
            </div>
        </div>
    </form>

    
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>SR NO.</th>
                    <th>Icons</th>
                    <th>Blog</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="cursor:pointer;" onclick="window.location.href='<?php echo e(route('admin.blog.edit', $blog->id)); ?>'">
                    <td><span class="row-num"><?php echo e($blogs->firstItem() + $loop->index); ?></span></td>
                    <td>
                        <div class="blog-cell">
                            <?php if($blog->featured_image_url): ?>
                                <img src="<?php echo e($blog->featured_image_url); ?>" class="blog-thumb" alt=""
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="blog-thumb-placeholder" style="display:none;">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php else: ?>
                                <div class="blog-thumb-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                        </td>
                        <td>
                                <div class="blog-title"><?php echo e($blog->title); ?></div>
                                <div class="blog-slug">/<?php echo e($blog->slug); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="cat-tag">
                            <span class="cat-dot" style="background: <?php echo e($blog->category->color ?? '#3b82f6'); ?>;"></span>
                            <?php echo e($blog->category->name ?? '—'); ?>

                        </span>
                    </td>
                    <td>
                        <span class="status-badge <?php echo e($blog->status == 'published' ? 'published' : 'draft'); ?>">
                            <span class="status-dot-pulse"></span>
                            <?php echo e(ucfirst($blog->status)); ?>

                        </span>
                    </td>
                    <td>
                        <span class="views-num"><?php echo e(number_format($blog->views)); ?></span>
                    </td>
                    <td>
                        <span class="date-text">
                            <i class="far fa-calendar" style="color:#94a3b8; margin-right:5px;"></i>
                            <?php echo e($blog->created_at->format('d M Y')); ?>

                        </span>
                    </td>
                    <td onclick="event.stopPropagation();">
                        <div class="actions-cell">
                            <a href="<?php echo e(route('admin.blog.edit', $blog->id)); ?>" class="action-btn" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="<?php echo e(route('admin.blog.toggle', $blog->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="action-btn"
                                    title="<?php echo e($blog->status == 'published' ? 'Unpublish' : 'Publish'); ?>">
                                    <i class="fas fa-<?php echo e($blog->status == 'published' ? 'eye-slash' : 'eye'); ?>"></i>
                                </button>
                            </form>
                            <form action="<?php echo e(route('admin.blog.delete', $blog->id)); ?>" method="POST" class="d-inline"
                                onsubmit="return confirm('Delete this blog?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="action-btn danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-blog"></i></div>
                            <h4>No blogs found</h4>
                            <p>Create your first blog post to get started.</p>
                            <a href="<?php echo e(route('admin.blog.create')); ?>" class="btn-new">
                                <i class="fas fa-plus"></i> Create Blog
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($blogs->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($blogs->links()); ?>

    </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/blogs/index.blade.php ENDPATH**/ ?>