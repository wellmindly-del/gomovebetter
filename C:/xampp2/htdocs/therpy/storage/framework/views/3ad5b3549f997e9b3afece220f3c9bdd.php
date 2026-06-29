<?php $__env->startSection('title', 'Site Settings'); ?>
<?php $__env->startSection('page_title', 'Site Settings'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-card">
    <div class="card-header-flex">
        <h3><i class="fas fa-cogs"></i> Site Settings</h3>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success" style="margin: 20px 24px 0 24px; padding: 14px 18px; border-radius: 12px; background: #dcfce7; border: 1px solid #86efac; color: #166534; font-weight: 600;">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?php echo e(session('success')); ?>

            <button onclick="this.parentElement.remove()" style="float: right; background: none; border: none; color: #166534; cursor: pointer; font-size: 18px;">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger" style="margin: 20px 24px 0 24px; padding: 14px 18px; border-radius: 12px; background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; font-weight: 600;">
            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo e(session('error')); ?>

            <button onclick="this.parentElement.remove()" style="float: right; background: none; border: none; color: #991b1b; cursor: pointer; font-size: 18px;">&times;</button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-warning" style="margin: 20px 24px 0 24px; padding: 14px 18px; border-radius: 12px; background: #fef3c7; border: 1px solid #fcd34d; color: #92400e; font-weight: 600;">
            <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i> Please fix the following errors:
            <ul style="margin: 8px 0 0 20px; padding: 0;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button onclick="this.parentElement.remove()" style="float: right; background: none; border: none; color: #92400e; cursor: pointer; font-size: 18px;">&times;</button>
        </div>
    <?php endif; ?>

    
    <div style="padding: 24px;">
        
        
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px;">
                    <i class="fas fa-image"></i>
                </div>
                <div>
                    <h4 style="margin: 0; font-size: 18px; color: #0f172a; font-weight: 700;">Site Favicon</h4>
                    <p style="margin: 4px 0 0 0; font-size: 13px; color: #94a3b8;">This icon appears in browser tabs and bookmarks</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 200px 1fr; gap: 32px; align-items: start;">
                
                
                <div style="text-align: center;">
                    <div style="font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Current Favicon</div>
                    
                    <div style="width: 120px; height: 120px; border: 2px dashed #cbd5e1; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; background: #f8fafc; overflow: hidden; position: relative;">
                        <?php if($favicon && $favicon->option_value && file_exists(public_path('assets/img/'.$favicon->option_value))): ?>
                            <img src="<?php echo e(asset('public/assets/img/'.$favicon->option_value)); ?>?v=<?php echo e(time()); ?>" 
                                 id="faviconPreview" 
                                 style="max-width: 80%; max-height: 80%; object-fit: contain;" 
                                 alt="Favicon">
                        <?php else: ?>
                            <i class="fas fa-image" id="faviconPreviewIcon" style="font-size: 36px; color: #cbd5e1;"></i>
                            <img src="" id="faviconPreview" style="max-width: 80%; max-height: 80%; object-fit: contain; display: none;" alt="Favicon">
                        <?php endif; ?>
                    </div>
                    
                    <div style="font-size: 12px; color: #94a3b8; word-break: break-all;">
                        <?php if($favicon && $favicon->option_value): ?>
                            <?php echo e($favicon->option_value); ?>

                        <?php else: ?>
                            No favicon uploaded
                        <?php endif; ?>
                    </div>
                </div>

                
                <div>
                    <form action="<?php echo e(route('settings.favicon.update')); ?>" method="POST" enctype="multipart/form-data" id="faviconForm">
                        <?php echo csrf_field(); ?>
                        
                        
                        <div id="uploadArea" onclick="document.getElementById('faviconInput').click()" 
                             style="border: 2px dashed #3b82f6; border-radius: 14px; padding: 40px 20px; text-align: center; cursor: pointer; transition: all 0.3s; background: #f0f7ff; position: relative;">
                            
                            <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: #3b82f6; margin-bottom: 12px;"></i>
                            <div style="font-size: 16px; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Click or Drag & Drop to Upload</div>
                            <div style="font-size: 13px; color: #64748b;">Supported: .ico, .png, .jpg, .jpeg, .svg (Max 2MB)</div>
                            
                            <input type="file" name="favicon" id="faviconInput" style="display: none;" 
                                   accept=".ico,.png,.jpg,.jpeg,.svg" 
                                   onchange="handleFileSelect(this)">
                            
                            
                            <div id="selectedFile" style="margin-top: 12px; font-size: 13px; font-weight: 600; color: #059669; display: none;">
                                <i class="fas fa-check-circle"></i> <span id="fileNameText"></span>
                            </div>
                        </div>

                        
                        <?php if($errors->has('favicon')): ?>
                            <div style="margin-top: 8px; color: #dc2626; font-size: 13px; font-weight: 500;">
                                <i class="fas fa-times-circle"></i> <?php echo e($errors->first('favicon')); ?>

                            </div>
                        <?php endif; ?>

                        
                        <div style="display: flex; gap: 12px; margin-top: 20px;">
                            <button type="submit" id="uploadBtn" style="padding: 10px 24px; border: none; border-radius: 10px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: #fff; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-save"></i> Update Favicon
                            </button>
                            
                            <?php if($favicon && $favicon->option_value): ?>
                                <button type="button" onclick="deleteFavicon()" style="padding: 10px 24px; border: 1px solid #fee2e2; border-radius: 10px; background: #fee2e2; color: #991b1b; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-trash-alt"></i> Remove
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>

                    
                    <form action="<?php echo e(route('settings.favicon.delete')); ?>" method="POST" id="deleteForm" style="display: none;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                    </form>
                </div>
            </div>

            
            <!-- <div style="margin-top: 28px; padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                <div style="font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="fas fa-eye"></i> Browser Tab Preview
                </div>
                <div style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; background: #fff; border-radius: 8px; border: 1px solid #e2e8f0; max-width: 400px;">
                    <?php if($favicon && $favicon->option_value && file_exists(public_path('public/assets/img/'.$favicon->option_value))): ?>
                        <img src="<?php echo e(asset('public/assets/img/'.$favicon->option_value)); ?>" style="width: 16px; height: 16px;" alt="">
                    <?php else: ?>
                        <i class="fas fa-globe" style="color: #94a3b8; font-size: 14px;"></i>
                    <?php endif; ?>
                    <span style="font-size: 13px; color: #475569; font-weight: 500;">Your Website Title</span>
                    <span style="margin-left: auto; font-size: 12px; color: #cbd5e1;">&times;</span>
                </div>
            </div> -->
        </div>

                
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px;">
                    <i class="fas fa-heading"></i>
                </div>
                <div>
                    <h4 style="margin: 0; font-size: 18px; color: #0f172a; font-weight: 700;">Site Title</h4>
                    <p style="margin: 4px 0 0 0; font-size: 13px; color: #94a3b8;">Browser tab, SEO, and email title</p>
                </div>
            </div>

            <form action="<?php echo e(route('settings.title.update')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div style="display: flex; gap: 12px; align-items: flex-start; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 250px;">
                        <input type="text" name="site_title" id="siteTitle" 
                               value="<?php echo e(old('site_title', $siteTitle->option_value ?? '')); ?>"
                               placeholder="e.g. Asra Circle - Mental Wellness" 
                               style="width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 15px; outline: none; transition: all 0.2s; font-family: inherit; color: #0f172a;"
                               onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 4px rgba(16,185,129,0.1)'"
                               onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        <?php if($errors->has('site_title')): ?>
                            <div style="margin-top: 6px; color: #dc2626; font-size: 13px; font-weight: 500;">
                                <i class="fas fa-times-circle"></i> <?php echo e($errors->first('site_title')); ?>

                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" style="padding: 12px 24px; border: none; border-radius: 10px; background: linear-gradient(135deg, #10b981, #059669); color: #fff; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; white-space: nowrap;">
                        <i class="fas fa-save"></i> Save Title
                    </button>
                </div>
            </form>
        </div>

        
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px;">
                    <i class="fas fa-palette"></i>
                </div>
                <div>
                    <h4 style="margin: 0; font-size: 18px; color: #0f172a; font-weight: 700;">Site Logo</h4>
                    <p style="margin: 4px 0 0 0; font-size: 13px; color: #94a3b8;">Header, navbar, and emails</p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 200px 1fr; gap: 32px; align-items: start;">
                
                
                <div style="text-align: center;">
                    <div style="font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Current Logo</div>
                    
                    <div style="width: 100%; height: 120px; border: 2px dashed #cbd5e1; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; background: #f8fafc; overflow: hidden; position: relative; padding: 10px;">
                        <?php if($siteLogo && $siteLogo->option_value && file_exists(public_path('assets/img/'.$siteLogo->option_value))): ?>
                            <img src="<?php echo e(asset('public/assets/img/'.$siteLogo->option_value)); ?>?v=<?php echo e(time()); ?>" 
                                 id="logoPreview" 
                                 style="max-width: 100%; max-height: 100%; object-fit: contain;" 
                                 alt="Site Logo">
                        <?php else: ?>
                            <i class="fas fa-palette" id="logoPreviewIcon" style="font-size: 36px; color: #cbd5e1;"></i>
                            <img src="" id="logoPreview" style="max-width: 100%; max-height: 100%; object-fit: contain; display: none;" alt="Site Logo">
                        <?php endif; ?>
                    </div>
                    
                    <div style="font-size: 12px; color: #94a3b8; word-break: break-all;">
                        <?php if($siteLogo && $siteLogo->option_value): ?>
                            <?php echo e($siteLogo->option_value); ?>

                        <?php else: ?>
                            No logo uploaded
                        <?php endif; ?>
                    </div>
                </div>

                
                <div>
                    <form action="<?php echo e(route('settings.logo.update')); ?>" method="POST" enctype="multipart/form-data" id="logoForm">
                        <?php echo csrf_field(); ?>
                        
                        <div id="logoUploadArea" onclick="document.getElementById('logoInput').click()" 
                             style="border: 2px dashed #f59e0b; border-radius: 14px; padding: 40px 20px; text-align: center; cursor: pointer; transition: all 0.3s; background: #fffbeb; position: relative;">
                            
                            <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: #f59e0b; margin-bottom: 12px;"></i>
                            <div style="font-size: 16px; font-weight: 600; color: #0f172a; margin-bottom: 6px;">Click or Drag & Drop to Upload Logo</div>
                            <div style="font-size: 13px; color: #64748b;">Supported: .png, .jpg, .jpeg, .svg, .webp (Max 2MB)</div>
                            
                            <input type="file" name="site_logo" id="logoInput" style="display: none;" 
                                   accept=".png,.jpg,.jpeg,.svg,.webp" 
                                   onchange="handleLogoSelect(this)">
                            
                            <div id="selectedLogoFile" style="margin-top: 12px; font-size: 13px; font-weight: 600; color: #059669; display: none;">
                                <i class="fas fa-check-circle"></i> <span id="logoFileNameText"></span>
                            </div>
                        </div>

                        <?php if($errors->has('site_logo')): ?>
                            <div style="margin-top: 8px; color: #dc2626; font-size: 13px; font-weight: 500;">
                                <i class="fas fa-times-circle"></i> <?php echo e($errors->first('site_logo')); ?>

                            </div>
                        <?php endif; ?>

                        <div style="display: flex; gap: 12px; margin-top: 20px;">
                            <button type="submit" style="padding: 10px 24px; border: none; border-radius: 10px; background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-save"></i> Update Logo
                            </button>
                            
                            <?php if($siteLogo && $siteLogo->option_value): ?>
                                <button type="button" onclick="deleteLogo()" style="padding: 10px 24px; border: 1px solid #fee2e2; border-radius: 10px; background: #fee2e2; color: #991b1b; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-trash-alt"></i> Remove
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>

                    <form action="<?php echo e(route('settings.logo.delete')); ?>" method="POST" id="logoDeleteForm" style="display: none;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                    </form>
                </div>
            </div>
        </div>

        
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px; padding: 20px 24px;">
            <div style="display: flex; align-items: start; gap: 12px;">
                <i class="fas fa-info-circle" style="color: #3b82f6; font-size: 20px; margin-top: 2px;"></i>
                <div>
                    <div style="font-weight: 700; color: #1e40af; font-size: 14px; margin-bottom: 4px;">Important Notes</div>
                    <ul style="margin: 0; padding-left: 16px; color: #1e40af; font-size: 13px; line-height: 1.8;">
                        <li>Recommended size: <strong>32x32px</strong> or <strong>64x64px</strong></li>
                        <li>Best format: <strong>.ico</strong> or <strong>.png</strong> with transparent background</li>
                        <li>Image is saved to: <code style="background: #dbeafe; padding: 2px 6px; border-radius: 4px; font-family: monospace;">public/assets/img/</code></li>
                        <li>Changes apply automatically to all pages using the master layout</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* Upload area hover effect */
    #uploadArea:hover {
        background: #dbeafe !important;
        border-color: #2563eb !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.15);
    }
    
    #uploadArea.dragover {
        background: #dbeafe !important;
        border-color: #2563eb !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* Button hover effects */
    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -4px rgba(59, 130, 246, 0.3);
    }

    button[type="button"]:hover {
        background: #fecaca !important;
    }

    /* Smooth transitions */
    #faviconPreview, #faviconPreviewIcon {
        transition: all 0.3s ease;
    }

    /* Alert animations */
    .alert {
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

        #logoUploadArea:hover {
        background: #fef3c7 !important;
        border-color: #d97706 !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(245, 158, 11, 0.15);
    }
    
    #logoUploadArea.dragover {
        background: #fef3c7 !important;
        border-color: #d97706 !important;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Handle file selection
    function handleFileSelect(input) {
        if (input.files && input.files[0]) {
            var file = input.files[0];
            
            // Show selected file name
            document.getElementById('fileNameText').textContent = file.name;
            document.getElementById('selectedFile').style.display = 'block';
            
            // Preview image
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('faviconPreview');
                var icon = document.getElementById('faviconPreviewIcon');
                
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (icon) {
                    icon.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
            
            // Change upload area style
            document.getElementById('uploadArea').style.borderColor = '#059669';
            document.getElementById('uploadArea').style.background = '#f0fdf4';
        }
    }

    // Drag and drop support
    var uploadArea = document.getElementById('uploadArea');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        uploadArea.classList.add('dragover');
    }

    function unhighlight(e) {
        uploadArea.classList.remove('dragover');
    }

    uploadArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        var dt = e.dataTransfer;
        var files = dt.files;
        
        document.getElementById('faviconInput').files = files;
        handleFileSelect(document.getElementById('faviconInput'));
    }

    // Delete confirmation
    function deleteFavicon() {
        if (confirm('Are you sure you want to remove the favicon? This will affect all pages.')) {
            document.getElementById('deleteForm').submit();
        }
    }

    // Auto-hide alerts after 8 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s, transform 0.5s';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                alert.remove();
            }, 500);
        });
    }, 8000);

        // Handle logo file selection
    function handleLogoSelect(input) {
        if (input.files && input.files[0]) {
            var file = input.files[0];
            
            document.getElementById('logoFileNameText').textContent = file.name;
            document.getElementById('selectedLogoFile').style.display = 'block';
            
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('logoPreview');
                var icon = document.getElementById('logoPreviewIcon');
                
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (icon) {
                    icon.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
            
            document.getElementById('logoUploadArea').style.borderColor = '#059669';
            document.getElementById('logoUploadArea').style.background = '#f0fdf4';
        }
    }

    // Delete logo confirmation
    function deleteLogo() {
        if (confirm('Are you sure you want to remove the site logo?')) {
            document.getElementById('logoDeleteForm').submit();
        }
    }

    // Drag & drop for logo
    var logoUploadArea = document.getElementById('logoUploadArea');
    if (logoUploadArea) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            logoUploadArea.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            logoUploadArea.addEventListener(eventName, function() {
                this.classList.add('dragover');
            }, false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            logoUploadArea.addEventListener(eventName, function() {
                this.classList.remove('dragover');
            }, false);
        });
        logoUploadArea.addEventListener('drop', function(e) {
            var dt = e.dataTransfer;
            var files = dt.files;
            document.getElementById('logoInput').files = files;
            handleLogoSelect(document.getElementById('logoInput'));
        }, false);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/settings/index.blade.php ENDPATH**/ ?>