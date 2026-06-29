<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> | WellMindly</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #334155;
        }

        /* Sidebar */
        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }
        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }
        .sidebar-brand i {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        .admin-role {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-menu {
            padding: 8px 12px;
            list-style: none;
        }
        .nav-item { margin-bottom: 4px; }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
        }
        .nav-link i {
            width: 24px;
            text-align: center;
            font-size: 16px;
        }

        .nav-section {
            padding: 5px 20px 5px;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }
        .admin-info { flex: 1; }
        .admin-name { font-size: 13px; font-weight: 600; color: #fff; }
        .admin-email { font-size: 11px; color: #94a3b8; }

        /* Main Content */
        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Top Header */
        .admin-header {
            background: #fff;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: #475569;
            cursor: pointer;
        }
        .header-title {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 7px;

    font-size: 1.8rem;
    font-weight: 800;
    letter-spacing: -0.5px;

    color: #ffffff;

    /* Bluish Aqua Gradient */
    background: linear-gradient(135deg, #2563eb, #06b6d4, #22d3ee);
    background-size: 300% 300%;
    animation: aquaFlow 7s ease infinite;

    box-shadow: 0 12px 30px rgba(37, 99, 235, 0.25);
    position: relative;
    overflow: hidden;
}
.header-title::before {
    content: "";
    position: absolute;
    top: -60%;
    left: -70%;
    width: 60%;
    height: 220%;
    background: rgba(255, 255, 255, 0.18);
    transform: rotate(25deg);
    animation: shine 3.5s infinite;
}
@keyframes aquaFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes shine {
    0% { left: -70%; }
    100% { left: 130%; }
}
        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .header-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .header-icon:hover {
            background: #e2e8f0;
            color: #3b82f6;
        }
        .badge {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 18px;
            height: 18px;
            background: #ef4444;
            color: #fff;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Content Area */
        .admin-content {
            padding: 28px;
        }

     /* Toast Notifications */
.alert-container {
    position: fixed;
    top: 90px;
    right: 28px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
    pointer-events: none;
}
.alert-container .alert {
    pointer-events: auto;
}

.alert {
    padding: 14px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    min-width: 300px;
    max-width: 400px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-left: 4px solid;
    animation: slideInRight 0.4s ease-out forwards;
    margin-bottom: 0;
}

/* Success - Green */
.alert-success {
    background: #60896e;
    color: #ffffff;
    border: 1px solid #5b8569;
    border-left-color: #22c55e;
}

/* Error - Red */
.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
    border-left-color: #ef4444;
}

/* Animations */
@keyframes slideInRight {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes slideOutRight {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(120%); opacity: 0; }
}
.alert.hide {
    animation: slideOutRight 0.4s ease-in forwards;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .alert-container {
        right: 16px;
        left: 16px;
        align-items: stretch;
    }
    .alert {
        max-width: 100%;
        min-width: auto;
    }
}

        /* ================= REUSABLE COMPONENTS ================= */
        
        /* Content Card */
        .content-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
            overflow: hidden;
        }

        /* Card Header */
        .card-header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .card-header-flex h2, .card-header-flex h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        .card-header-flex h2 i, .card-header-flex h3 i {
            color: #3b82f6;
            font-size: 18px;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            background: #f8fafc;
            padding: 4px;
            border-radius: 10px;
        }
        .filter-tab {
            padding: 7px 16px;
            border-radius: 8px;
            background: transparent;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }
        .filter-tab:hover {
            background: #e2e8f0;
            color: #475569;
        }
        .filter-tab.active {
            background: #0f172a;
            color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
        }

        /* Table Controls Bar */
        .table-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 24px;
            background: #fafafa;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .controls-left, .controls-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .entries-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .entries-select {
            padding: 7px 28px 7px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 10px center;
            color: #475569;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
        }
        .entries-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.08);
        }
        .entries-label {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }

        /* Search Box */
        .search-box {
            position: relative;
        }
        .search-box input {
            padding: 8px 14px 8px 36px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #0f172a;
            font-size: 13px;
            width: 240px;
            outline: none;
            transition: all 0.2s;
        }
        .search-box input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.08);
        }
        .search-box input::placeholder {
            color: #94a3b8;
        }
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        /* Export Buttons */
        .export-buttons {
            display: flex;
            gap: 6px;
        }
        .btn-export {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-export:hover {
            background: #f1f5f9;
            color: #3b82f6;
            border-color: #3b82f6;
            transform: translateY(-1px);
        }

        /* Admin Table */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .admin-table thead th {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 14px 20px;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .admin-table tbody td {
            padding: 14px 20px;
            font-size: 14px;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .admin-table tbody tr {
            transition: all 0.15s;
        }
        .admin-table tbody tr:hover {
            background: #f8fafc;
            box-shadow: inset 3px 0 0 #3b82f6;
        }
        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }
        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-pending::before { background: #f59e0b; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-confirmed::before { background: #3b82f6; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-paid::before { background: #10b981; }
        .status-scheduled { background: #e0e7ff; color: #3730a3; }
        .status-scheduled::before { background: #6366f1; }
        .status-completed { background: #f3e8ff; color: #6b21a8; }
        .status-completed::before { background: #a855f7; }
        .status-rejected, .status-cancelled { background: #fee2e2; color: #991b1b; }
        .status-rejected::before, .status-cancelled::before { background: #ef4444; }

        /* User / Avatar Cells */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        }
        .user-avatar.green {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        .user-avatar.orange {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .user-avatar.red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .user-meta {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .user-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
        }
        .user-email, .user-phone, .user-role {
            font-size: 12px;
            color: #94a3b8;
        }

        /* ID Badge */
        .id-badge {
            font-family: 'SF Mono', Monaco, monospace;
            font-weight: 700;
            color: #3b82f6;
            background: #eff6ff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 13px;
            display: inline-block;
            border: 1px solid #dbeafe;
        }

        /* Info Tag */
        .info-tag {
            font-size: 12px;
            color: #64748b;
            background: #f8fafc;
            padding: 5px 12px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            border: 1px solid #f1f5f9;
        }

        /* Datetime Cell */
        .datetime-cell {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .datetime-cell .date {
            font-weight: 700;
            color: #0f172a;
            font-size: 13px;
        }
        .datetime-cell .time {
            font-size: 12px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Amount */
        .amount-text {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
            font-family: 'SF Mono', Monaco, monospace;
        }

        /* Action Buttons */
        .actions-group {
            display: flex;
            gap: 6px;
        }
        .btn-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-icon:hover {
            background: #3b82f6;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59,130,246,0.25);
        }
        .btn-icon.success:hover { background: #10b981; box-shadow: 0 4px 12px rgba(16,185,129,0.25); }
        .btn-icon.danger:hover { background: #ef4444; box-shadow: 0 4px 12px rgba(239,68,68,0.25); }
        .btn-icon.warning:hover { background: #f59e0b; box-shadow: 0 4px 12px rgba(245,158,11,0.25); }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state .empty-icon {
            font-size: 52px;
            margin-bottom: 16px;
            opacity: 0.6;
        }
        .empty-state h4 {
            color: #334155;
            margin-bottom: 8px;
            font-size: 16px;
            font-weight: 700;
        }
        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
        }

        /* Pagination */
        .pagination-custom {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: flex-end;
        }
        .pagination-custom nav {
            display: flex;
        }
        .pagination-custom .page-item {
            list-style: none;
        }
        .pagination-custom .page-link {
            padding: 8px 14px;
            border: 1px solid #e2e8f0;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            background: #fff;
        }
        .pagination-custom .page-item:first-child .page-link {
            border-radius: 8px 0 0 8px;
        }
        .pagination-custom .page-item:last-child .page-link {
            border-radius: 0 8px 8px 0;
        }
        .pagination-custom .page-item.active .page-link {
            background: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
        }
        .pagination-custom .page-link:hover {
            background: #f1f5f9;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .menu-toggle { display: block; }
            .table-controls {
                flex-direction: column;
                align-items: stretch;
            }
            .controls-left, .controls-right {
                width: 100%;
                justify-content: space-between;
            }
            .search-box input {
                width: 100%;
            }
        }
        @media (max-width: 768px) {
            .admin-content { padding: 16px; }
            .card-header-flex {
                flex-direction: column;
                align-items: flex-start;
            }
            .admin-table thead th,
            .admin-table tbody td {
                padding: 12px 16px;
                font-size: 13px;
            }
            .user-avatar {
                width: 32px;
                height: 32px;
                font-size: 12px;
            }
            .status-badge {
                padding: 4px 10px;
                font-size: 11px;
            }
            .filter-tabs {
                width: 100%;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding: 4px;
            }
            .filter-tab {
                white-space: nowrap;
            }
        }

        /* Scrollbar */
        .admin-sidebar::-webkit-scrollbar { width: 5px; }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

    
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="fas fa-shield-alt"></i>
                <span>WellMindly</span>
            </div>
            <div class="admin-role">Super Admin</div>
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <div class="nav-section">Management</div>

            <li class="nav-item">
                <a href="<?php echo e(route('admin.users')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.therapists')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.therapists*') ? 'active' : ''); ?>">
                    <i class="fas fa-user-md"></i>
                    <span>Counsellors</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.bookings')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.bookings*') ? 'active' : ''); ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>Bookings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.payments')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.payments*') ? 'active' : ''); ?>">
                    <i class="fas fa-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>

             <li class="nav-item">
                <a href="<?php echo e(route('admin.coupons')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.coupons*') ? 'active' : ''); ?>">
                    <i class="fas fa-gift"></i>
                    <span>Coupons</span>
                </a>
            </li>

            <div class="nav-section">Support</div>

            <li class="nav-item">
                <a href="<?php echo e(route('admin.contacts')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.contacts*') ? 'active' : ''); ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Contact Queries</span>
                </a>
            </li>

<li class="nav-item">
    <a class="nav-link <?php echo e(request()->routeIs('admin.reviews*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.reviews')); ?>">
        <i class="fas fa-star-half-alt"></i> All Reviews
    </a>
</li>
            
            <li class="nav-item">
                <a href="<?php echo e(route('settings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('settings.index*') ? 'active' : ''); ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>

            <div class="nav-section">Withdrawals</div>

              <li class="nav-item">
                <a href="<?php echo e(route('admin.withdrawals')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.withdrawals*') ? 'active' : ''); ?>">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Withdrawal Requests</span>
                </a>
            </li>

             <li class="nav-item">
                <a href="<?php echo e(route('admin.therapist.transactions')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.therapist.transactions*') ? 'active' : ''); ?>">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Counsellor Transactions</span>
                </a>
            </li>


        </ul>

        <div class="sidebar-footer">
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

                </div>
                <div class="admin-info">
                    <div class="admin-name"><?php echo e(Auth::user()->name ?? 'Admin'); ?></div>
                    <div class="admin-email"><?php echo e(Auth::user()->email ?? ''); ?></div>
                </div>
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:16px;">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    
    <div class="admin-main">
        <header class="admin-header">
            <div class="header-left">
                <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="header-title"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
            </div>
            <div class="header-right">
                <div class="header-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </div>
                <div class="header-icon">
                    <i class="fas fa-cog"></i>
                </div>
            </div>
        </header>

       <main class="admin-content">
    <div class="alert-container">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
    </div>

    <?php echo $__env->yieldContent('content'); ?>
</main>
    </div>

    <script>
    // Auto-dismiss alerts after 3 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.classList.add('hide');
                setTimeout(function() {
                    alert.remove();
                }, 400); // animation complete hone ke baad remove
            }, 3000); // 3 second baad gayab
        });
    });

    // Existing sidebar code (keep as is)
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.querySelector('.menu-toggle');
        if (window.innerWidth <= 1024 && !sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
</script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/template/layout.blade.php ENDPATH**/ ?>