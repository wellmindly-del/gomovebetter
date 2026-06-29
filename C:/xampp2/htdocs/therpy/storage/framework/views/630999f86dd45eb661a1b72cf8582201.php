
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <title><?php echo $__env->yieldContent('title', 'Aasra Circle'); ?> — Support for the journey behind the diagnosis</title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Aasra Circle connects you with trusted emotional support professionals who help you through the emotional side of a health journey.'); ?>">
    <meta name="keywords" content="<?php echo $__env->yieldContent('meta_keywords', 'health support, emotional wellbeing, caregiver support, chronic illness, cancer support, mental health'); ?>">

    
    <meta property="og:title" content="<?php echo $__env->yieldContent('og_title', 'Aasra Circle — Support for the journey behind the diagnosis'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('og_description', 'Trusted emotional support professionals for patients, caregivers, and families.'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('images/og-default.jpg')); ?>">

    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('twitter_title', 'Aasra Circle'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('twitter_description', 'Non-medical emotional support that works alongside healthcare.'); ?>">


      <!-- Dynamic Favicon -->
    <?php
        $favicon = get_setting('site_favicon');
    ?>
    
    <?php if($favicon): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('public/assets/img/' . $favicon)); ?>">
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('assets/img/' . $favicon)); ?>">
    <?php else: ?>
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <?php endif; ?>


    
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('favicon.svg')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="<?php echo e(asset('public/assets/css/asra.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('public/assets/css/users/theme-components.css')); ?>">
    <script src="<?php echo e(asset('public/admin/custom/tables.js')); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    
    <?php echo $__env->yieldContent('styles'); ?>

    <style>
        /* ── Toast Styles ── */
        #toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999999;
            display: flex;
            flex-direction: column;
            gap: 12px; 
        }

        .btn-pink {
    background-color: #db2b5f;
    color: #ffffff;
}


        .toast {
            min-width: 320px;
            max-width: 450px;
            padding: 16px 20px;
            border-radius: 12px;
            color: #fff;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
            animation: slideIn .3s ease;
            position: relative;
            overflow: hidden;
        }
        .toast-success { background: linear-gradient(135deg,#10b981,#059669); }
        .toast-error { background: linear-gradient(135deg,#ef4444,#dc2626); }
        .toast-warning { background: linear-gradient(135deg,#f59e0b,#d97706); }
        .toast-icon { font-size: 20px; line-height: 1; }
        .toast-message { flex: 1; font-size: 14px; line-height: 1.5; }
        .toast-close { cursor: pointer; font-size: 18px; opacity: .8; }
        .toast-close:hover { opacity: 1; }
        .toast.hide { animation: slideOut .3s ease forwards; }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            to { transform: translateX(100%); opacity: 0; }
        }

        /* ── Auth Nav Styles ── */
        .nav-cta { position: relative; }
        .user-menu { position: relative; }
        .user-menu-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #f0f7f0;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            color: #333;
            transition: background 0.2s;
        }

        .user-avatar-img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-avatar-img {
    object-fit: cover;
}
        .user-menu-btn:hover { background: #e0efe0; }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #2e7d32;
            color: #fff;
            display: flex;
            align-items: center; 
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        } 
        .user-dropdown {
            display: none;
            position: absolute;
            top: 110%;
            right: 0;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            min-width: 200px;
            z-index: 999;
            overflow: hidden;
            border: 1px solid #eee;
        }
        .user-dropdown.show { display: block; }
        .user-dropdown a,
        .user-dropdown button {
            display: block;
            width: 100%;
            padding: 12px 16px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
            border-bottom: 1px solid #f5f5f5;
            transition: background 0.2s;
            font-family: inherit;
        }
        .user-dropdown a:last-child,
        .user-dropdown button:last-child { border-bottom: none; }
        .user-dropdown a:hover,
        .user-dropdown button:hover { background: #f8faf8; }
        .user-dropdown .logout-btn { color: #dc2626; }
        .user-dropdown .logout-btn:hover { background: #fef2f2; }
        .user-dropdown .user-info {
            padding: 14px 16px;
            border-bottom: 1px solid #f5f5f5;
            background: #f8faf8;
        }
        .user-dropdown .user-info strong {
            display: block;
            font-size: 14px;
            color: #1a1a1a;
        }
        .user-dropdown .user-info span {
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="app">

    
    <nav class="nav">
        <div class="nav-in">

            
            <div class="logo">
                <?php $logo = get_setting('site_logo'); ?>
<?php if($logo && file_exists(public_path('assets/img/'.$logo))): ?>
  <a href="<?php echo e(route('home')); ?>">  <img src="<?php echo e(asset('public/assets/img/'.$logo)); ?>" alt="Logo" height="40" style="object-fit: contain;"> </a>
<?php else: ?>
  <a href="<?php echo e(route('home')); ?>">  <span style="font-weight: 700; font-size: 20px;"><?php echo e(get_setting('site_title', 'Your Brand')); ?></span></a>
<?php endif; ?>
              <a href="<?php echo e(route('home')); ?>">     <span><?php echo e(get_setting('site_title', 'Aasra aa Circle')); ?></span> </a>
</div>

         <!-- <a onclick="go('healthcare')">For Healthcare</a>
                <a onclick="go('caregivers')">For Caregivers</a>
                <a onclick="go('about')">About</a>
                <a onclick="go('resources')">Resources</a> -->

            
            <div class="nav-links">
                <a href="<?php echo e(route('therapists.all')); ?>">Find Support</a>
                <a href="<?php echo e(route('healthcare')); ?>">For Healthcare</a>
                <a href="<?php echo e(route('caregiver')); ?>">For Caregivers</a> 
                <a href="<?php echo e(route('about')); ?>">About</a>
                <a href="<?php echo e(route('resource')); ?>">Resources</a>
                <a href="<?php echo e(route('contact')); ?>">Contact</a>
            </div> 

            
            <div class="nav-cta">

                            <?php if(auth()->guard()->guest()): ?>
    <a class="btn btn-pink btn-sm" href="<?php echo e(route('counsellor.login')); ?>">For Professionals</a>
<?php endif; ?>

<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->role === 'therapist'): ?>
        <a class="btn btn-pink btn-sm" href="<?php echo e(route('counsellor.login')); ?>">For Professionals</a>
    <?php endif; ?>
<?php endif; ?>


                <?php if(auth()->guard()->guest()): ?>
                    <a class="btn btn-soft btn-sm" href="<?php echo e(route('login')); ?>">Sign In</a>
                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('register')); ?>">Get Started</a>
                <?php endif; ?>

                <?php if(auth()->guard()->check()): ?>
                    <div class="user-menu">
                       <button class="user-menu-btn" onclick="toggleUserMenu()">
    
    <?php if(Auth::user()->detail && Auth::user()->detail->profile_photo): ?>
        <img
            src="<?php echo e(asset('public/' . Auth::user()->detail->profile_photo)); ?>"
            alt="<?php echo e(Auth::user()->name); ?>"
            class="user-avatar-img"
        >
    <?php else: ?>
        <span class="user-avatar">
            <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

        </span>
    <?php endif; ?>

    <span><?php echo e(explode(' ', Auth::user()->name)[0]); ?></span>
    <span style="font-size:10px; margin-left:4px;">▼</span>

</button>
                        <div class="user-dropdown" id="userDropdown"> 
                            <div class="user-info">
                                <strong><?php echo e(Auth::user()->name); ?></strong>
                                <span><?php echo e(Auth::user()->email); ?></span>
                            </div>
                          

                            <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>

    <a href="<?php echo e(route('admin.dashboard')); ?>">Admin Dashboard</a>

<?php elseif(Auth::check() && Auth::user()->role == 'therapist'): ?>

    <a href="<?php echo e(route('counsellor.dashboard')); ?>">My Dashboard</a>
    <a href="<?php echo e(route('counsellor.bookings')); ?>">My Bookings</a>

<?php else: ?>

    <a href="<?php echo e(route('patient')); ?>">My Dashboard</a>
    <a href="<?php echo e(route('my.bookings')); ?>">My Bookings</a>

<?php endif; ?>
                            <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin:0;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="logout-btn">Logout</button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </nav>
    


    
    <?php echo $__env->yieldContent('content'); ?>


    
    <footer>
        <div class="wrap">
            <div class="foot-grid">

                
                <div>
                    <div class="logo" style="color:#fff; margin-bottom:14px">
                        <span class="mark"></span>
                        Aasra Circle
                    </div>
                    <p class="foot-tag">Support for the journey behind the diagnosis.</p>
                    <p style="font-size:13px; color:#8a908a; max-width:300px">
                        Non-medical emotional support that works alongside healthcare.
                        Not a medical, therapy, or crisis service.
                    </p>
                </div>

                
                <div>
                    <h5>Explore</h5>
                    <a href="<?php echo e(route('therapists.all')); ?>">Find Support</a>
                    <a href="<?php echo e(route('caregiver')); ?>">For Caregivers</a>
                    <a href="<?php echo e(route('about')); ?>">About</a>
                    <a href="<?php echo e(route('resource')); ?>">Resources</a>
                </div>

                
                <div>
                    <h5>For Professionals</h5>
                   <a href="<?php echo e(route('counsellor.login')); ?>">Professional Login</a>
                   <a href="<?php echo e(route('counsellor.register')); ?>">Join as Professional</a>
                    <a href="<?php echo e(route('contact')); ?>">Partnership</a>
                  
                </div>

                
                <div>
                    <h5>Support</h5>
                    <a onclick="go('immediate')">Immediate Support</a>
                    <a href="<?php echo e(route('contact')); ?>">Contact</a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('patient')); ?>">My Dashboard</a>
                    <?php endif; ?>
                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('login')); ?>">My Dashboard</a>
                    <?php endif; ?>
                </div>

            </div>

            
            <div class="foot-bottom">
                <span>© <?php echo e(date('Y')); ?> Aasra Circle.</span>
                <span>Privacy · Terms · Accessibility</span>
            </div>
        </div>
    </footer>
    


    
    <nav class="mobnav" id="mobnav">
        <button data-p="home" class="on" onclick="go('home')">
            <span class="mi">🏠</span>Home
        </button>
        <button data-p="find" onclick="go('find')">
            <span class="mi">🔍</span>Find
        </button>
        <button data-p="caregivers" onclick="go('caregivers')">
            <span class="mi">🤲</span>Caregivers
        </button>
        <button data-p="immediate" onclick="go('immediate')">
            <span class="mi">🤍</span>Help
        </button>
    </nav>
    

</div>




<script src="<?php echo e(asset('public/assets/js/asra.js')); ?>"></script>


<?php echo $__env->yieldContent('scripts'); ?>

<div id="toast-container"></div>

<?php if($errors->any()): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {

    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        showToast(<?php echo json_encode($error, 15, 512) ?>, 'error');
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

});
</script>
<?php endif; ?>



<script>
    // Toast Function
    function showToast(message, type = 'success') {
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️'
        };

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
          
            <div class="toast-message">${message}</div>
            <div class="toast-close">&times;</div>
        `;

        document.getElementById('toast-container').appendChild(toast);

        const removeToast = () => {
            toast.classList.add('hide');
            setTimeout(() => toast.remove(), 300);
        };

        toast.querySelector('.toast-close').addEventListener('click', removeToast);
        setTimeout(removeToast, 5000);
    }

    // User Dropdown Toggle
    function toggleUserMenu() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('show');
    }

    // Close dropdown on outside click
    document.addEventListener('click', function(e) {
        const menu = document.querySelector('.user-menu');
        if (menu && !menu.contains(e.target)) {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown) dropdown.classList.remove('show');
        }
    });
</script>


<?php if(session('success')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        showToast(<?php echo json_encode(session('success'), 15, 512) ?>, 'success');
    });
</script>
<?php endif; ?>

<?php if(session('error')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        showToast(<?php echo json_encode(session('error'), 15, 512) ?>, 'error');
    });
</script>
<?php endif; ?>

<?php if(session('warning')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        showToast(<?php echo json_encode(session('warning'), 15, 512) ?>, 'warning');
    });
</script>
<?php endif; ?>

</body>
</html>
<?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/homenew/template/layout.blade.php ENDPATH**/ ?>