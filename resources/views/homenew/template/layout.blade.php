
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ── SEO Meta Tags ── --}}
    <title>@yield('title', 'Aasra Circle') — Support for the journey behind the diagnosis</title>
    <meta name="description" content="@yield('meta_description', 'Aasra Circle connects you with trusted emotional support professionals who help you through the emotional side of a health journey.')">
    <meta name="keywords" content="@yield('meta_keywords', 'health support, emotional wellbeing, caregiver support, chronic illness, cancer support, mental health')">

    {{-- ── Open Graph ── --}}
    <meta property="og:title" content="@yield('og_title', 'Aasra Circle — Support for the journey behind the diagnosis')">
    <meta property="og:description" content="@yield('og_description', 'Trusted emotional support professionals for patients, caregivers, and families.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    {{-- ── Twitter Card ── --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Aasra Circle')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Non-medical emotional support that works alongside healthcare.')">


      <!-- Dynamic Favicon -->
    @php
        $favicon = get_setting('site_favicon');
    @endphp
    
    @if($favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset('public/assets/img/' . $favicon) }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/' . $favicon) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif


    {{-- ── Favicon ── --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    {{-- ── Fonts ── --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- ── Main CSS ── --}}
    <link rel="stylesheet" href="{{ asset('public/assets/css/asra.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/users/theme-components.css') }}">
    <script src="{{ asset('public/admin/custom/tables.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    {{-- ── Page-specific head content ── --}}
    @yield('styles')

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

    {{-- ══════════════════════════════════════
         TOP NAVIGATION
    ══════════════════════════════════════ --}}
    <nav class="nav">
        <div class="nav-in">

            {{-- Logo --}}
            <div class="logo">
                @php $logo = get_setting('site_logo'); @endphp
@if($logo && file_exists(public_path('assets/img/'.$logo)))
  <a href="{{ route('home') }}">  <img src="{{ asset('public/assets/img/'.$logo) }}" alt="Logo" height="40" style="object-fit: contain;"> </a>
@else
  <a href="{{ route('home') }}">  <span style="font-weight: 700; font-size: 20px;">{{ get_setting('site_title', 'Your Brand') }}</span></a>
@endif
              <a href="{{ route('home') }}">     <span>{{ get_setting('site_title', 'Aasra aa Circle') }}</span> </a>
</div>

         <!-- <a onclick="go('healthcare')">For Healthcare</a>
                <a onclick="go('caregivers')">For Caregivers</a>
                <a onclick="go('about')">About</a>
                <a onclick="go('resources')">Resources</a> -->

            {{-- Desktop Nav Links --}}
            <div class="nav-links">
                <a href="{{ route('therapists.all') }}">Find Support</a>
                <a href="{{ route('healthcare') }}">For Healthcare</a>
                <a href="{{ route('caregiver') }}">For Caregivers</a> 
                <a href="{{  route('about')  }}">About</a>
                <a href="{{  route('resource') }}">Resources</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div> 

            {{-- CTA Buttons / Auth Menu --}}
            <div class="nav-cta">

                            @guest
    <a class="btn btn-pink btn-sm" href="{{ route('counsellor.login') }}">For Professionals</a>
@endguest

@auth
    @if(auth()->user()->role === 'therapist')
        <a class="btn btn-pink btn-sm" href="{{ route('counsellor.login') }}">For Professionals</a>
    @endif
@endauth


                @guest
                    <a class="btn btn-soft btn-sm" href="{{ route('login') }}">Sign In</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Get Started</a>
                @endguest

                @auth
                    <div class="user-menu">
                       <button class="user-menu-btn" onclick="toggleUserMenu()">
    
    @if(Auth::user()->detail && Auth::user()->detail->profile_photo)
        <img
            src="{{ asset('public/' . Auth::user()->detail->profile_photo) }}"
            alt="{{ Auth::user()->name }}"
            class="user-avatar-img"
        >
    @else
        <span class="user-avatar">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </span>
    @endif

    <span>{{ explode(' ', Auth::user()->name)[0] }}</span>
    <span style="font-size:10px; margin-left:4px;">▼</span>

</button>
                        <div class="user-dropdown" id="userDropdown"> 
                            <div class="user-info">
                                <strong>{{ Auth::user()->name }}</strong>
                                <span>{{ Auth::user()->email }}</span>
                            </div>
                          {{--  @if(Auth::check() && Auth::user()->role == 'therapist')
                                <a href="{{ route('counsellor.dashboard') }}">My Dashboard</a>
                                <a href="{{ route('counsellor.bookings') }}">My Bookings</a>
                            @else
                                <a href="{{ route('patient') }}">My Dashboard</a>
                                <a href="{{ route('my.bookings') }}">My Bookings</a>
                            @endif --}}

                            @if(Auth::check() && Auth::user()->role == 'admin')

    <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>

@elseif(Auth::check() && Auth::user()->role == 'therapist')

    <a href="{{ route('counsellor.dashboard') }}">My Dashboard</a>
    <a href="{{ route('counsellor.bookings') }}">My Bookings</a>

@else

    <a href="{{ route('patient') }}">My Dashboard</a>
    <a href="{{ route('my.bookings') }}">My Bookings</a>

@endif
                            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="logout-btn">Logout</button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>

        </div>
    </nav>
    {{-- END NAV --}}


    {{-- ══════════════════════════════════════
         MAIN PAGE CONTENT
    ══════════════════════════════════════ --}}
    @yield('content')


    {{-- ══════════════════════════════════════
         FOOTER
    ══════════════════════════════════════ --}}
    <footer>
        <div class="wrap">
            <div class="foot-grid">

                {{-- Brand column --}}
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

                {{-- Explore --}}
                <div>
                    <h5>Explore</h5>
                    <a href="{{ route('therapists.all') }}">Find Support</a>
                    <a href="{{ route('caregiver') }}">For Caregivers</a>
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('resource') }}">Resources</a>
                </div>

                {{-- For Professionals --}}
                <div>
                    <h5>For Professionals</h5>
                   <a href="{{ route('counsellor.login') }}">Professional Login</a>
                   <a href="{{ route('counsellor.register') }}">Join as Professional</a>
                    <a href="{{ route('contact') }}">Partnership</a>
                  
                </div>

                {{-- Support --}}
                <div>
                    <h5>Support</h5>
                    <a onclick="go('immediate')">Immediate Support</a>
                    <a href="{{ route('contact') }}">Contact</a>
                    @auth
                        <a href="{{ route('patient') }}">My Dashboard</a>
                    @endauth
                    @guest
                        <a href="{{ route('login') }}">My Dashboard</a>
                    @endguest
                </div>

            </div>

            {{-- Footer Bottom Bar --}}
            <div class="foot-bottom">
                <span>© {{ date('Y') }} Aasra Circle.</span>
                <span>Privacy · Terms · Accessibility</span>
            </div>
        </div>
    </footer>
    {{-- END FOOTER --}}


    {{-- ══════════════════════════════════════
         MOBILE BOTTOM NAVIGATION
    ══════════════════════════════════════ --}}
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
    {{-- END MOBILE NAV --}}

</div>
{{-- END .app --}}


{{-- ── Main JS ── --}}
<script src="{{ asset('public/assets/js/asra.js') }}"></script>

{{-- ── Page-specific scripts ── --}}
@yield('scripts')

<div id="toast-container"></div>

@if ($errors->any())
<script>
document.addEventListener("DOMContentLoaded", function () {

    @foreach ($errors->all() as $error)
        showToast(@json($error), 'error');
    @endforeach

});
</script>
@endif


{{-- ── Toast + Auth Scripts ── --}}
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
          {{--  <div class="toast-icon">${icons[type]}</div> --}}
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

{{-- Session Flash Messages --}}
@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        showToast(@json(session('success')), 'success');
    });
</script>
@endif

@if(session('error'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        showToast(@json(session('error')), 'error');
    });
</script>
@endif

@if(session('warning'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        showToast(@json(session('warning')), 'warning');
    });
</script>
@endif

</body>
</html>
