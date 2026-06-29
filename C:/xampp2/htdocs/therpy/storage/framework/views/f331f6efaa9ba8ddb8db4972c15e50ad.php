<?php $__env->startSection('title', 'Edit Blog'); ?>
<?php $__env->startSection('page_title', 'Edit Blog'); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #08142F;
    --primary-light: #0D1E45;
    --primary-dark: #050E22;
    --accent: #8FA8D8;
    --accent-light: #B8C7E6;
    --surface: #FFFFFF;
    --bg: #F8FAFC;
    --text-primary: #1E293B;
    --text-secondary: #64748B;
    --text-muted: #94A3B8;
    --border: #E2E8F0;
    --radius: 16px;
    --radius-sm: 12px;
    --radius-xs: 10px;
    --shadow-sm: 0 1px 3px rgba(0,0,0,0.04);
    --shadow: 0 4px 12px rgba(0,0,0,0.06);
    --shadow-lg: 0 12px 28px rgba(0,0,0,0.08);
}

.edit-header {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
    border-radius: var(--radius);
    padding: 28px 36px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
}

.edit-header::before {
    content: '';
    position: absolute;
    top: -60%;
    right: -5%;
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
    border-radius: 50%;
}

.edit-header h2 {
    color: #fff;
    font-weight: 700;
    font-size: 26px;
    margin: 0;
    position: relative;
    z-index: 1;
    letter-spacing: -0.3px;
}

.edit-header p {
    color: rgba(255,255,255,0.7);
    margin: 6px 0 0 0;
    font-size: 14px;
    position: relative;
    z-index: 1;
}

.btn-back {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    padding: 10px 18px;
    border-radius: var(--radius-xs);
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-back:hover {
    background: rgba(255,255,255,0.25);
    color: #fff;
    transform: translateX(-3px);
}

.blog-info-bar {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: var(--radius-sm);
    padding: 16px 24px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 24px;
    flex-wrap: wrap;
    border: 1px solid var(--border);
}

.info-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--text-secondary);
    font-weight: 500;
}

.info-item i {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: var(--surface);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: var(--primary);
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}

.info-item .value {
    color: var(--text-primary);
    font-weight: 700;
}

.content-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    transition: box-shadow 0.3s ease;
}

.content-card:hover { box-shadow: var(--shadow); }

.card-header-premium {
    padding: 20px 28px;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(180deg, #FAFBFC 0%, #FFFFFF 100%);
}

.card-header-premium h5 {
    font-weight: 700;
    font-size: 15px;
    color: var(--text-primary);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header-premium h5 i {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

.card-body-premium { padding: 28px; }

.field-group { margin-bottom: 24px; }

.field-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.field-label .required { color: #E07A5F; margin-left: 2px; }

.field-hint { font-size: 12px; color: var(--text-muted); margin-top: 4px; }

.premium-input {
    border: 1.5px solid var(--border);
    border-radius: var(--radius-xs);
    padding: 12px 16px;
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg);
    transition: all 0.25s ease;
    width: 100%;
}

.premium-input:focus {
    border-color: var(--primary-light);
    box-shadow: 0 0 0 4px rgba(13, 30, 69, 0.08);
    background: var(--surface);
    outline: none;
}

.premium-input::placeholder { color: var(--text-muted); }
.premium-input.is-invalid { border-color: #E07A5F; background: #FFF5F2; }

.premium-select {
    border: 1.5px solid var(--border);
    border-radius: var(--radius-xs);
    padding: 12px 16px;
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg);
    transition: all 0.25s ease;
    width: 100%;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748B' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    padding-right: 40px;
}

.premium-select:focus {
    border-color: var(--primary-light);
    box-shadow: 0 0 0 4px rgba(13, 30, 69, 0.08);
    background-color: var(--surface);
    outline: none;
}

.note-editor { border: 1.5px solid var(--border) !important; border-radius: var(--radius-xs) !important; overflow: hidden; }
.note-editor.note-frame { border: 1.5px solid var(--border) !important; }
.note-editor.note-frame .note-editing-area { background: var(--bg); }
.note-editor.note-frame .note-editable {
    background: var(--surface) !important;
    color: var(--text-primary);
    font-size: 15px;
    line-height: 1.8;
    padding: 24px !important;
    min-height: 400px;
}
.note-editor.note-frame .note-toolbar {
    background: linear-gradient(180deg, #FAFBFC 0%, #F1F5F9 100%);
    border-bottom: 1px solid var(--border);
    padding: 10px 14px;
}
.note-editor.note-frame .note-btn {
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-secondary);
    border-radius: 6px;
    padding: 6px 10px;
    font-size: 13px;
    transition: all 0.2s ease;
}
.note-editor.note-frame .note-btn:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
.note-editor.note-frame .note-btn-group { margin-right: 6px; }

.image-upload-zone {
    border: 2px dashed var(--border);
    border-radius: var(--radius-sm);
    padding: 40px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: var(--bg);
    position: relative;
    overflow: hidden;
}

.image-upload-zone:hover {
    border-color: var(--primary-light);
    background: rgba(13, 30, 69, 0.02);
}

.image-upload-zone.has-image {
    padding: 0 !important;
    border-style: solid;
    border-color: var(--primary-light);
}

.upload-icon {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 16px;
    box-shadow: 0 6px 20px rgba(8, 20, 47, 0.2);
}

.upload-text { font-size: 15px; font-weight: 600; color: var(--text-primary); margin-bottom: 6px; }
.upload-hint { font-size: 12px; color: var(--text-muted); }

.image-preview-container {
    position: relative;
    width: 100%;
    height: 220px;
    border-radius: var(--radius-sm);
    overflow: hidden;
}

.image-preview-container img { width: 100%; height: 100%; object-fit: cover; }

.image-preview-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-upload-zone.has-image:hover .image-preview-overlay { opacity: 1; }

.btn-change-image {
    background: #fff;
    color: var(--text-primary);
    border: none;
    padding: 10px 20px;
    border-radius: var(--radius-xs);
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-change-image:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }

.btn-remove-image {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(224, 122, 95, 0.9);
    color: #fff;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s ease;
    z-index: 2;
}

.btn-remove-image:hover { background: #D9534F; transform: scale(1.1); }

.sidebar-card {
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    margin-bottom: 20px;
}


.sidebar-header h6 {
    font-weight: 700;
    font-size: 14px;
    color: var(--text-primary);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-header h6 i {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}

.sidebar-body { padding: 24px; }

.status-toggle-group {
    display: flex;
    gap: 8px;
    background: var(--bg);
    padding: 4px;
    border-radius: var(--radius-xs);
}

.status-option {
    flex: 1;
    padding: 10px 12px;
    border-radius: 8px;
    border: 2px solid transparent;
    background: transparent;
    cursor: pointer;
    text-align: center;
    transition: all 0.25s ease;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
}

.status-option:hover { background: rgba(255,255,255,0.5); }

.status-option.active {
    background: var(--surface);
    border-color: var(--primary);
    color: var(--primary);
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.status-option.draft-option.active { border-color: #d97706; color: #92400e; }

.btn-update {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: #fff;
    border: none;
    padding: 14px 28px;
    border-radius: var(--radius-xs);
    font-weight: 700;
    font-size: 15px;
    width: 100%;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(8, 20, 47, 0.3);
}

.btn-update::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-update:hover::before { left: 100%; }
.btn-update:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(8, 20, 47, 0.4); color: #fff; }

.btn-cancel {
    background: transparent;
    color: var(--text-secondary);
    border: 1.5px solid var(--border);
    padding: 14px 28px;
    border-radius: var(--radius-xs);
    font-weight: 600;
    font-size: 15px;
    width: 100%;
    transition: all 0.2s ease;
    margin-top: 10px;
    display: block;
    text-align: center;
    text-decoration: none;
}

.btn-cancel:hover { border-color: var(--text-secondary); color: var(--text-primary); background: var(--bg); }

.image-saved-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
    padding: 8px 12px;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 8px;
    font-size: 12px;
    color: #166534;
}

@media (max-width: 991px) {
    .edit-header { padding: 22px 24px; }
    .edit-header h2 { font-size: 22px; }
    .card-body-premium { padding: 20px; }
    .blog-info-bar { padding: 12px 16px; gap: 12px; }
}

.note-editable,
.note-editable *,
.note-editable div,
.note-editable p {
    text-align: left !important;
    direction: ltr !important;
}
/* #parent{
    position:relative;
}
#child {
    position: absolute;
    top: -74px;
    right: -7px;
} */
.edit-header {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
    border-radius: var(--radius);
    padding: 28px 36px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid" style="font-family: 'Inter', sans-serif; max-width: 1400px;">

    <!-- <div class="edit-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-edit me-2"></i>Edit Blog</h2>
                <p>Update and refine your existing content</p>
            </div>
            
             <div id="parent">
            <a href="<?php echo e(route('admin.blogs')); ?>" class="btn btn-back" id="child">
                <i class="fas fa-arrow-left me-2"></i> Back to Blogs
            </a>
            </div>
        </div>
    </div> -->

<div class="edit-header">
    <div style="position:relative; z-index:1;">
        <h2><i class="fas fa-edit"></i> Edit Blog</h2>
        <p>Update and refine your existing content</p>
    </div>
    <a href="<?php echo e(route('admin.blogs')); ?>" class="btn btn-back">
        <i class="fas fa-arrow-left"></i> Back to Blogs
    </a>
</div>


    <div class="blog-info-bar">
        <div class="info-item">
            <i class="fas fa-hashtag"></i>
            <span>ID: <span class="value">#<?php echo e($blog->id); ?></span></span>
        </div>
        <div class="info-item">
            <i class="fas fa-user"></i>
            <span>Author: <span class="value"><?php echo e($blog->author->name ?? 'Admin'); ?></span></span>
        </div>
        <div class="info-item">
            <i class="fas fa-calendar"></i>
            <span>Created: <span class="value"><?php echo e($blog->created_at->format('M d, Y')); ?></span></span>
        </div>
        <div class="info-item">
            <i class="fas fa-sync"></i>
            <span>Updated: <span class="value"><?php echo e($blog->updated_at->format('M d, Y')); ?></span></span>
        </div>
        <div class="info-item">
            <i class="fas fa-eye"></i>
            <span>Views: <span class="value"><?php echo e(number_format($blog->views)); ?></span></span>
        </div>
    </div>

    <form action="<?php echo e(route('admin.blog.update', $blog->id)); ?>" method="POST" enctype="multipart/form-data" id="blogForm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-4">

            <div class="col-xl-8 col-lg-7">

                <div class="content-card mb-4">
                    <div class="card-header-premium">
                        <h5><i class="fas fa-heading"></i> Blog Title</h5>
                    </div>
                    <div class="card-body-premium">
                        <div class="field-group mb-0">
                            <label class="field-label">Title <span class="required">*</span></label>
                            <input type="text" name="title"
                                class="premium-input <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Enter an engaging blog title..."
                                value="<?php echo e(old('title', $blog->title)); ?>" required>
                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p class="field-hint">Keep it under 60 characters for optimal SEO</p>
                        </div>
                    </div>
                </div>

                <div class="content-card mb-4">
                    <div class="card-header-premium">
                        <h5><i class="fas fa-quote-left"></i> Headline / Subtitle</h5>
                    </div>
                    <div class="card-body-premium">
                        <div class="field-group mb-0">
                            <label class="field-label">Headline</label>
                            <input type="text" name="headline"
                                class="premium-input <?php $__errorArgs = ['headline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="A short, catchy subtitle that hooks readers..."
                                value="<?php echo e(old('headline', $blog->headline)); ?>">
                            <?php $__errorArgs = ['headline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <p class="field-hint">This appears below the title on the blog card</p>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header-premium">
                        <h5><i class="fas fa-align-left"></i> Blog Content</h5>
                    </div>
                    <div class="card-body-premium">
                        <div class="field-group mb-0">
                            <label class="field-label">Content <span class="required">*</span></label>
                            <textarea name="content" id="summernote"
                                class="form-control <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('content', $blog->content)); ?></textarea>
                            <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-xl-4 col-lg-5">

                <div class="sidebar-card">
                    <div class="sidebar-header">
                        <h6><i class="fas fa-cog"></i> Publish Settings</h6>
                    </div>
                    <div class="sidebar-body">
                        <div class="field-group">
                            <label class="field-label">Category <span class="required">*</span></label>
                            <select name="category_id"
                                class="premium-select <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Select a category</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->id); ?>"
                                        <?php echo e(old('category_id', $blog->category_id) == $cat->id ? 'selected' : ''); ?>>
                                        <?php echo e($cat->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block mt-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="field-group mb-0">
                            <label class="field-label">Status</label>
                            <div class="status-toggle-group">
                                <div class="status-option draft-option <?php echo e(old('status', $blog->status) == 'draft' ? 'active' : ''); ?>"
                                    onclick="setStatus('draft', this)">
                                    <i class="fas fa-pen me-1"></i> Draft
                                </div>
                                <div class="status-option <?php echo e(old('status', $blog->status) == 'published' ? 'active' : ''); ?>"
                                    onclick="setStatus('published', this)">
                                    <i class="fas fa-globe me-1"></i> Publish
                                </div>
                            </div>
                            <input type="hidden" name="status" id="statusInput"
                                value="<?php echo e(old('status', $blog->status)); ?>">
                        </div>
                    </div>
                </div>

                <div class="sidebar-card">
                    <div class="sidebar-header">
                        <h6><i class="fas fa-image"></i> Featured Image</h6>
                    </div>
                    <div class="sidebar-body">

                        
                        <div class="image-upload-zone <?php echo e($blog->featured_image ? 'has-image' : ''); ?>"
                            id="imageUploadZone"
                            onclick="document.getElementById('featuredImage').click()">

                            <div class="upload-placeholder" id="uploadPlaceholder"
                                style="<?php echo e($blog->featured_image ? 'display:none' : ''); ?>">
                                <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <div class="upload-text">Click to upload image</div>
                                <div class="upload-hint">JPEG, PNG, WebP (max 2MB)</div>
                            </div>

                            <div class="image-preview-container" id="imagePreviewContainer"
                                style="<?php echo e($blog->featured_image ? 'display:block' : 'display:none'); ?>">
                                
                                <img id="previewImg"
                                    src="<?php echo e($blog->featured_image_url ?? ''); ?>"
                                    alt="Featured Image">
                                <div class="image-preview-overlay">
                                    <button type="button" class="btn-change-image"
                                        onclick="event.stopPropagation(); document.getElementById('featuredImage').click()">
                                        <i class="fas fa-sync-alt me-1"></i> Change Image
                                    </button>
                                </div>
                                <button type="button" class="btn-remove-image"
                                    onclick="event.stopPropagation(); removeImage()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <?php if($blog->featured_image): ?>
                        <div class="image-saved-bar" id="currentImageInfo">
                            <i class="fas fa-check-circle"></i>
                            <span>Image saved — upload new to replace</span>
                        </div>
                        <?php endif; ?>

                        <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                        <input type="file" name="featured_image" id="featuredImage"
                            class="d-none" accept="image/*" onchange="previewImage(this)">

                        <?php $__errorArgs = ['featured_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-2"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-update">
                    <i class="fas fa-save me-2"></i> Update Blog
                </button>
                <a href="<?php echo e(route('admin.blogs')); ?>" class="btn-cancel">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>

            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 450,
        placeholder: 'Start writing your amazing blog content here...',
        tabsize: 2,
        fontNames: ['Inter', 'Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Helvetica', 'Impact', 'Tahoma', 'Times New Roman', 'Verdana'],
        fontNamesIgnoreCheck: ['Inter'],
        toolbar: [
            ['style',    ['style', 'clear']],
            ['font',     ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color',    ['color']],
            ['para',     ['ul', 'ol', 'paragraph', 'height']],
            ['table',    ['table']],
            ['insert',   ['link', 'picture', 'video', 'hr']],
            ['view',     ['fullscreen', 'codeview', 'help']]
        ],
        styleTags: ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre'],
        callbacks: {
            onImageUpload: function(files) {
                for (let i = 0; i < files.length; i++) {
                    uploadImage(files[i]);
                }
            },
            onInit: function() {
                $('.note-editable').css('font-family', 'Inter, sans-serif');
            }
        }
    });

    function uploadImage(file) {
        let formData = new FormData();
        formData.append('image', file);
        formData.append('_token', '<?php echo e(csrf_token()); ?>');
        $.ajax({
            url: '<?php echo e(route("admin.blog.upload-image")); ?>',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#summernote').summernote('insertImage', response.url);
            },
            error: function() {
                alert('Image upload failed. Please try again.');
            }
        });
    }

    $('#blogForm').on('submit', function(e) {
        var content = $('#summernote').summernote('code');
        if (!content || content === '<p><br></p>' || content.trim() === '') {
            e.preventDefault();
            alert('Please add some blog content.');
            return false;
        }
    });
});

function setStatus(status, element) {
    document.querySelectorAll('.status-option').forEach(el => el.classList.remove('active'));
    element.classList.add('active');
    document.getElementById('statusInput').value = status;
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('uploadPlaceholder').style.display = 'none';
            document.getElementById('imagePreviewContainer').style.display = 'block';
            document.getElementById('imageUploadZone').classList.add('has-image');
            document.getElementById('removeImageFlag').value = '0';
            var info = document.getElementById('currentImageInfo');
            if (info) info.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('featuredImage').value = '';
    document.getElementById('previewImg').src = '';
    document.getElementById('uploadPlaceholder').style.display = 'block';
    document.getElementById('imagePreviewContainer').style.display = 'none';
    document.getElementById('imageUploadZone').classList.remove('has-image');
    document.getElementById('removeImageFlag').value = '1';
    var info = document.getElementById('currentImageInfo');
    if (info) info.style.display = 'none';
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/blogs/edit.blade.php ENDPATH**/ ?>