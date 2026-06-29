<?php $__env->startSection('title', 'Blog Categories'); ?>
<?php $__env->startSection('page_title', 'Categories Page'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* ── CARD HEADER ── */
    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #FAFBFC;
        flex-wrap: wrap;
        gap: 12px;
    }

    .card-header-flex h3 {
        font-weight: 700;
        font-size: 16px;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header-flex h3 i { color: #3b82f6; }

    .total-badge {
        background: #f1f5f9;
        color: #64748b;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
    }

    /* ── ADD BUTTON — original dark navy ── */
    .btn-add {
        background: linear-gradient(135deg, #08142F 0%, #0D1E45 100%);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(8,20,47,0.35);
        color: #fff;
    }

    /* ── TABLE ── */
    .admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .admin-table thead th {
        background: #f8fafc;
        padding: 14px 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .admin-table tbody td {
        padding: 16px 20px;
        font-size: 14px;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
        background: #fff;
    }

    .admin-table tbody tr:hover td { background: #f8fafc; }
    .admin-table tbody tr:last-child td { border-bottom: none; }

    /* ── ROW NUM ── */
    .row-num {
        font-family: monospace;
        font-weight: 700;
        color: #94a3b8;
        font-size: 13px;
    }

    /* ── CAT NAME / SLUG ── */
    .cat-name { font-weight: 700; font-size: 14px; color: #0f172a; }

    .cat-slug {
        font-size: 12px;
        color: #94a3b8;
        font-family: 'Courier New', monospace;
        background: #f8fafc;
        padding: 3px 8px;
        border-radius: 4px;
    }

    /* ── COLOR DOT ── */
    .cat-color-dot {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: inline-block;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        border: 2px solid #fff;
        outline: 1px solid #e2e8f0;
    }

    /* ── COUNT BADGE ── */
    .count-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        background: #eff6ff;
        color: #3b82f6;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    /* ── STATUS PILL ── */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-pill.active   { background: #dcfce7; color: #166534; }
    .status-pill.inactive { background: #fee2e2; color: #991b1b; }

    .status-dot { width: 6px; height: 6px; border-radius: 50%; display: inline-block; }
    .status-pill.active   .status-dot { background: #22c55e; }
    .status-pill.inactive .status-dot { background: #ef4444; }

    /* ── ORDER BADGE ── */
    .order-badge {
        font-weight: 700;
        color: #94a3b8;
        font-size: 13px;
        font-family: monospace;
    }

    /* ── ACTION BUTTONS ── */
    .action-btns { display: flex; gap: 6px; }

    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
    }
    .btn-icon:hover           { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.08); }
    .btn-icon.edit:hover      { background: #08142F; color: #fff; }
    .btn-icon.delete:hover    { background: #E07A5F; color: #fff; }

    /* ── EMPTY STATE ── */
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-icon  { font-size: 48px; margin-bottom: 16px; }
    .empty-state h4 { color: #334155; margin-bottom: 8px; }
    .empty-state p  { color: #94a3b8; font-size: 14px; }

    /* ── PAGINATION (Teal Glow) ── */
    .pagination-custom {
        padding: 20px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
    }

    .pagination-custom nav { display: flex; align-items: center; }
    .pagination-custom .sm\:hidden { display: none !important; }

    .pagination-custom .hidden.sm\:flex-1 {
        display: flex !important;
        flex: 1;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .pagination-custom .text-sm.text-gray-700,
    .pagination-custom .text-sm.dark\:text-gray-400 {
        font-size: 13px; font-weight: 500; color: #94a3b8 !important; margin: 0;
    }
    .pagination-custom .text-sm .font-medium { color: #0f172a; font-weight: 700; }

    .pagination-custom .relative.z-0 {
        display: flex; gap: 10px;
        box-shadow: none !important; border-radius: 0 !important; padding: 6px;
    }

    .pagination-custom .relative.inline-flex {
        display: flex !important;
        align-items: center; justify-content: center;
        min-width: 46px; height: 46px; padding: 0 16px;
        font-size: 14px; font-weight: 600;
        color: #475569 !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
        transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
        cursor: pointer; text-decoration: none;
        margin: 0 !important; position: relative; overflow: hidden;
    }

    .pagination-custom .-ml-px { margin-left: 0 !important; }
    .pagination-custom .relative.inline-flex svg { width: 18px; height: 18px; color: #64748b; transition: all 0.3s; }

    .pagination-custom a.relative.inline-flex:hover {
        background: #ffffff !important; color: #0f172a !important;
        border-color: #5eead4 !important; transform: translateY(-4px);
        box-shadow: 0 0 0 1px rgba(20,184,166,0.15), 0 8px 20px -4px rgba(20,184,166,0.15), 0 16px 40px -8px rgba(20,184,166,0.08) !important;
        z-index: 10 !important;
    }
    .pagination-custom a.relative.inline-flex:hover svg { color: #0d9488; }

    .pagination-custom [aria-current="page"] .relative.inline-flex,
    .pagination-custom span[aria-current="page"] .relative.inline-flex,
    .pagination-custom .cursor-default[aria-current="page"] {
        background: linear-gradient(135deg, #0d9488 0%, #06b6d4 50%, #3b82f6 100%) !important;
        color: #ffffff !important; border-color: transparent !important; font-weight: 700 !important;
        box-shadow: 0 0 0 1px rgba(6,182,212,0.3), 0 4px 20px rgba(6,182,212,0.3), 0 8px 40px rgba(6,182,212,0.2) !important;
        transform: translateY(-4px) scale(1.05); z-index: 20 !important;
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
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite; pointer-events: none;
    }

    @keyframes shimmer { 0% { left: -100%; } 100% { left: 100%; } }

    .pagination-custom .relative.z-0 > span:first-child .relative.inline-flex,
    .pagination-custom .relative.z-0 > a:first-child   .relative.inline-flex,
    .pagination-custom .relative.z-0 > span:last-child  .relative.inline-flex,
    .pagination-custom .relative.z-0 > a:last-child     .relative.inline-flex {
        padding: 0 22px; font-weight: 700; background: #f8fafc !important;
    }

    .pagination-custom a.relative.inline-flex:active { transform: translateY(-1px) scale(0.97); transition-duration: 0.1s; }
    .pagination-custom .rounded-l-md, .pagination-custom .rounded-r-md { border-radius: 14px !important; }
    .pagination-custom .focus\:ring, .pagination-custom .focus\:outline-none { outline: none !important; box-shadow: none !important; }

    /* ── MODAL SYSTEM ── */
    .v-modal-backdrop {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.55); z-index: 9999;
        align-items: center; justify-content: center;
        backdrop-filter: blur(2px);
    }
    .v-modal-backdrop.open { display: flex; }

    .v-modal-box {
        background: #fff; border-radius: 16px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        width: 100%; max-width: 480px; margin: 16px;
        animation: modalIn 0.25s ease;
    }

    @keyframes modalIn {
        from { opacity: 0; transform: translateY(-16px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0)     scale(1);    }
    }

    .v-modal-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 20px 24px; border-bottom: 1px solid #e2e8f0;
        background: #FAFBFC; border-radius: 16px 16px 0 0;
    }
    .v-modal-header h5 { font-weight: 700; font-size: 16px; color: #0f172a; margin: 0; }

    .v-modal-close {
        background: none; border: none; font-size: 22px;
        color: #94a3b8; cursor: pointer; line-height: 1;
        padding: 0 4px; transition: color 0.2s;
    }
    .v-modal-close:hover { color: #0f172a; }

    .v-modal-body   { padding: 24px; }
    .v-modal-footer {
        display: flex; justify-content: flex-end; gap: 10px;
        padding: 16px 24px; border-top: 1px solid #e2e8f0;
    }

    /* ── FORM FIELDS ── */
    .field-group { margin-bottom: 20px; }

    .field-label {
        display: block; font-size: 12px; font-weight: 600;
        color: #0f172a; margin-bottom: 8px;
        text-transform: uppercase; letter-spacing: 0.6px;
    }
    .field-label .required { color: #E07A5F; margin-left: 2px; }

    .premium-input {
        border: 1.5px solid #e2e8f0; border-radius: 10px;
        padding: 11px 14px; font-size: 14px; color: #0f172a;
        background: #f8fafc; transition: all 0.25s ease;
        width: 100%; font-family: inherit; outline: none;
    }
    .premium-input:focus {
        border-color: #0D1E45; background: #fff;
        box-shadow: 0 0 0 4px rgba(8,20,47,0.08);
    }

    .color-picker-wrap { display: flex; align-items: center; gap: 12px; }
    .color-picker-wrap input[type="color"] {
        width: 50px; height: 42px;
        border: 1.5px solid #e2e8f0; border-radius: 10px;
        padding: 2px; cursor: pointer; background: #fff;
    }
    .color-preview {
        flex: 1; padding: 10px 14px; border-radius: 10px;
        font-size: 13px; font-weight: 600; color: #fff;
        text-align: center; transition: background 0.3s ease;
    }

    /* ── TOGGLE ── */
    .toggle-wrap { display: flex; align-items: center; gap: 10px; margin-top: 4px; }
    .toggle-wrap input[type="checkbox"] {
        width: 44px; height: 24px; border-radius: 12px;
        appearance: none; -webkit-appearance: none;
        background: #e2e8f0; cursor: pointer;
        position: relative; transition: background 0.3s ease; flex-shrink: 0;
    }
    .toggle-wrap input[type="checkbox"]::after {
        content: ''; position: absolute;
        width: 18px; height: 18px; background: #fff;
        border-radius: 50%; top: 3px; left: 3px;
        transition: left 0.3s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    }
    .toggle-wrap input[type="checkbox"]:checked { background: #08142F; }
    .toggle-wrap input[type="checkbox"]:checked::after { left: 23px; }
    .toggle-wrap label { font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; }

    /* ── MODAL BUTTONS — original dark navy ── */
    .btn-modal-save {
        background: linear-gradient(135deg, #08142F 0%, #0D1E45 100%);
        color: #fff; border: none;
        padding: 10px 24px; border-radius: 10px;
        font-weight: 600; font-size: 14px; cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-modal-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(8,20,47,0.3);
    }

    .btn-modal-cancel {
        background: transparent; color: #64748b;
        border: 1.5px solid #e2e8f0;
        padding: 10px 24px; border-radius: 10px;
        font-weight: 600; font-size: 14px; cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-modal-cancel:hover {
        border-color: #64748b; color: #0f172a; background: #f8fafc;
    }

    @media (max-width: 640px) {
        .pagination-custom { justify-content: center; }
        .pagination-custom .hidden.sm\:flex-1 { flex-direction: column; gap: 12px; }
        .pagination-custom .relative.inline-flex {
            min-width: 40px; height: 40px; padding: 0 12px;
            font-size: 12px; border-radius: 12px !important;
        }
        .v-modal-box { margin: 10px; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">

    
    <div class="card-header-flex">
        <div style="display:flex; align-items:center; gap:12px;">
            <h3><i class="fas fa-tags"></i> All Categories</h3>
            <span class="total-badge"><?php echo e($categories->total()); ?> Total</span>
        </div>
        <button type="button" class="btn-add" onclick="openModal('addCategoryModal')">
            <i class="fas fa-plus-circle"></i> Add Category
        </button>
    </div>

    
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th style="width:80px;">Color</th>
                    <th style="width:80px;">Blogs</th>
                    <th style="width:110px;">Status</th>
                    <th style="width:80px;">Order</th>
                    <th style="width:100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span class="row-num">
                            <?php echo e(($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration); ?>

                        </span>
                    </td>
                    <td><div class="cat-name"><?php echo e($cat->name); ?></div></td>
                    <td><span class="cat-slug"><?php echo e($cat->slug); ?></span></td>
                    <td>
                        <span class="cat-color-dot" style="background:<?php echo e($cat->color); ?>;"></span>
                    </td>
                    <td>
                        <span class="count-badge"><?php echo e($cat->blogs_count); ?></span>
                    </td>
                    <td>
                        <?php if($cat->is_active): ?>
                            <span class="status-pill active">
                                <span class="status-dot"></span> Active
                            </span>
                        <?php else: ?>
                            <span class="status-pill inactive">
                                <span class="status-dot"></span> Inactive
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="order-badge"><?php echo e($cat->sort_order); ?></span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button type="button" class="btn-icon edit"
                                onclick="openModal('editModal<?php echo e($cat->id); ?>')"
                                title="Edit">
                                <i class="fas fa-pen"></i>
                            </button>
                            <form action="<?php echo e(route('admin.blog.category.delete', $cat->id)); ?>" method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Are you sure? This will delete the category permanently.');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-icon delete" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">🏷️</div>
                            <h4>No categories found</h4>
                            <p>Create your first category to organize your blogs.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($categories->hasPages()): ?>
    <div class="pagination-custom">
        <?php echo e($categories->links()); ?>

    </div>
    <?php endif; ?>
</div>



<div class="v-modal-backdrop" id="addCategoryModal" onclick="backdropClose(event,'addCategoryModal')">
    <div class="v-modal-box" onclick="event.stopPropagation()">
        <form action="<?php echo e(route('admin.blog.category.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="v-modal-header">
                <h5><i class="fas fa-plus-circle" style="color:#08142F; margin-right:8px;"></i>Add New Category</h5>
                <button type="button" class="v-modal-close" onclick="closeModal('addCategoryModal')">&times;</button>
            </div>
            <div class="v-modal-body">
                <div class="field-group">
                    <label class="field-label">Category Name <span class="required">*</span></label>
                    <input type="text" name="name" class="premium-input" placeholder="e.g. Mental Health" required>
                </div>
                <div class="field-group">
                    <label class="field-label">Color</label>
                    <div class="color-picker-wrap">
                        <input type="color" name="color" value="#4A7C59" id="colorPicker">
                        <div class="color-preview" id="colorPreview" style="background:#4A7C59;">Preview</div>
                    </div>
                </div>
                <div class="field-group" style="margin-bottom:0;">
                    <label class="field-label">Sort Order</label>
                    <input type="number" name="sort_order" class="premium-input" value="0" min="0">
                </div>
            </div>
            <div class="v-modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('addCategoryModal')">Cancel</button>
                <button type="submit" class="btn-modal-save">
                    <i class="fas fa-plus"></i> Add Category
                </button>
            </div>
        </form>
    </div>
</div>


<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="v-modal-backdrop" id="editModal<?php echo e($cat->id); ?>" onclick="backdropClose(event,'editModal<?php echo e($cat->id); ?>')">
    <div class="v-modal-box" onclick="event.stopPropagation()">
        <form action="<?php echo e(route('admin.blog.category.update', $cat->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="v-modal-header">
                <h5><i class="fas fa-edit" style="color:#08142F; margin-right:8px;"></i>Edit: <?php echo e($cat->name); ?></h5>
                <button type="button" class="v-modal-close" onclick="closeModal('editModal<?php echo e($cat->id); ?>')">&times;</button>
            </div>
            <div class="v-modal-body">
                <div class="field-group">
                    <label class="field-label">Category Name</label>
                    <input type="text" name="name" class="premium-input" value="<?php echo e($cat->name); ?>" required>
                </div>
                <div class="field-group">
                    <label class="field-label">Color</label>
                    <div class="color-picker-wrap">
                        <input type="color" name="color" value="<?php echo e($cat->color); ?>"
                            class="edit-color-picker" data-preview="preview<?php echo e($cat->id); ?>">
                        <div class="color-preview" id="preview<?php echo e($cat->id); ?>" style="background:<?php echo e($cat->color); ?>;">Preview</div>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Sort Order</label>
                    <input type="number" name="sort_order" class="premium-input" value="<?php echo e($cat->sort_order); ?>" min="0">
                </div>
                <div class="field-group" style="margin-bottom:0;">
                    <label class="field-label">Status</label>
                    <div class="toggle-wrap">
                        <input type="checkbox" name="is_active" value="1"
                            id="active<?php echo e($cat->id); ?>" <?php echo e($cat->is_active ? 'checked' : ''); ?>>
                        <label for="active<?php echo e($cat->id); ?>">Active</label>
                    </div>
                </div>
            </div>
            <div class="v-modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('editModal<?php echo e($cat->id); ?>')">Cancel</button>
                <button type="submit" class="btn-modal-save">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) { modal.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) { modal.classList.remove('open'); document.body.style.overflow = ''; }
}
function backdropClose(event, id) {
    if (event.target === event.currentTarget) closeModal(id);
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.v-modal-backdrop.open').forEach(function(m) {
            m.classList.remove('open');
        });
        document.body.style.overflow = '';
    }
});

const colorPicker  = document.getElementById('colorPicker');
const colorPreview = document.getElementById('colorPreview');
if (colorPicker && colorPreview) {
    colorPicker.addEventListener('input', function() {
        colorPreview.style.background = this.value;
    });
}

document.querySelectorAll('.edit-color-picker').forEach(function(picker) {
    picker.addEventListener('input', function() {
        const preview = document.getElementById(this.dataset.preview);
        if (preview) preview.style.background = this.value;
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/blogs/categories.blade.php ENDPATH**/ ?>