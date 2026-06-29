<nav class="navbar">
    <button class="mobile-menu-btn" id="toggleSidebar" aria-label="Toggle menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="15" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>

   <!-- <a href="<?php echo e(url('/')); ?>" class="navbar-brand">
        <img src="<?php echo e(asset('public/assets/img/new_logo.png')); ?>" alt="Mindly Logo">
    </a> -->
	
	<a href="<?php echo e(route('wellmindly')); ?>">
		<img src="<?php echo e(asset('public/assets/img/wellmindly.png')); ?>"  alt="wellmindly" style="height:60px; width:140px; padding: 7px;">
            </a> 

    <div class="navbar-content">
        <div class="search-box hidden">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
            <input type="text" placeholder="Search anything...">
        </div>

        <div class="navbar-actions">
            <!-- Notification Dropdown -->
            <?php echo $__env->make('template.admin.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- User Menu -->
            <div class="user-menu">
                <form method="post" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
/* Header Styles Already in Main Layout */
.logout-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border: none;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    font-size: 13px;
    font-weight: 500;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
}

.logout-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.logout-btn svg {
    width: 18px;
    height: 18px;
}

@media (max-width: 640px) {
    .logout-btn span {
        display: none;
    }
    .logout-btn {
        padding: 10px;
    }
}
</style><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/template/admin/header.blade.php ENDPATH**/ ?>