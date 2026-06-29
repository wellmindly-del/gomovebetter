<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <?php
        $favicon = get_setting('site_favicon');
    ?>
    
    <?php if($favicon): ?>
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('public/assets/img/' . $favicon)); ?>">
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('assets/img/' . $favicon)); ?>">
    <?php else: ?>
        <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <?php endif; ?>

    <style>
        :root {
            --primary: #1b729a;
            --primary-dark: #4338ca;
            --primary-light: #818cf8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
            --header-height: 72px;
            --radius: 16px;
            --radius-sm: 12px;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-md: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --shadow-glow: 0 0 20px rgba(79, 70, 229, 0.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ================= SIDEBAR ================= */
        .admin-sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #0f172a;
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.04);
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6, #a855f7);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
            position: relative;
            overflow: hidden;
        }

        .brand-icon::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.2) 100%);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        } 

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .brand-tagline {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 500;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        .nav-menu {
            padding: 16px 14px;
            list-style: none;
            flex: 1;
        }

        .nav-section {
            padding: 16px 20px 8px;
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .nav-item { margin-bottom: 4px; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.25s ease;
            position: relative;
            border: 1px solid transparent;
        }

        .nav-link i {
            width: 22px;
            text-align: center;
            font-size: 17px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #e2e8f0;
            background: rgba(255,255,255,0.04);
            border-color: rgba(255,255,255,0.06);
        }

        .nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(139,92,246,0.1));
            border-color: rgba(99,102,241,0.2);
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.15);
        }

        .nav-link.active i {
            color: #818cf8;
            transform: scale(1.1);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: linear-gradient(180deg, #818cf8, #a855f7);
            border-radius: 0 4px 4px 0;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
            margin-top: auto;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(255,255,255,0.03);
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
        }

        .admin-info { flex: 1; min-width: 0; }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
            color: #f1f5f9;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .admin-email {
            font-size: 11px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .logout-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(239,68,68,0.1);
            color: #ef4444;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .logout-btn:hover {
            background: #ef4444;
            color: #fff;
            transform: rotate(90deg);
        }

        /* ================= MAIN CONTENT ================= */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        /* ================= HEADER ================= */
        .admin-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 0 32px;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #f1f5f9;
            border: none;
            color: #475569;
            cursor: pointer;
            font-size: 18px;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .menu-toggle:hover {
            background: #e2e8f0;
            color: var(--primary);
        }

        .header-title {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #1e293b, #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            cursor: pointer;
            transition: all 0.25s;
            position: relative;
            font-size: 16px;
        }

        .header-icon:hover {
            background: #fff;
            color: var(--primary);
            border-color: #e0e7ff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
            transform: translateY(-2px);
        }

        .badge {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 18px;
            height: 18px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
        }

        .header-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            border: 2px solid #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        /* ================= CONTENT AREA ================= */
        .admin-content {
            padding: 28px 32px;
            flex: 1;
        }

        /* ================= TOAST NOTIFICATIONS ================= */
        .alert-container {
            position: fixed;
            top: 90px;
            right: 28px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: flex-end;
            pointer-events: none;
        }

        .alert-container .alert {
            pointer-events: auto;
        }

        .alert {
            padding: 16px 22px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            min-width: 320px;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border: 1px solid;
            animation: slideInRight 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }

        .alert-success {
            background: #fff;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .alert-success::before { background: linear-gradient(180deg, #10b981, #059669); }
        .alert-success::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            width: 28px;
            height: 28px;
            background: #d1fae5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #059669;
            flex-shrink: 0;
        }

        .alert-error {
            background: #fff;
            color: #991b1b;
            border-color: #fecaca;
        }
        .alert-error::before { background: linear-gradient(180deg, #ef4444, #dc2626); }
        .alert-error::after {
            content: '\f00d';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            width: 28px;
            height: 28px;
            background: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #dc2626;
            flex-shrink: 0;
        }

        @keyframes slideInRight {
            from { transform: translateX(120%) scale(0.9); opacity: 0; }
            to { transform: translateX(0) scale(1); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0) scale(1); opacity: 1; }
            to { transform: translateX(120%) scale(0.9); opacity: 0; }
        }
        .alert.hide {
            animation: slideOutRight 0.4s ease-in forwards;
        }

        /* ================= REUSABLE COMPONENTS ================= */

        /* Content Card */
        .content-card {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm), 0 0 0 1px rgba(226, 232, 240, 0.6);
            border: none;
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .content-card:hover {
            box-shadow: var(--shadow-md), 0 0 0 1px rgba(226, 232, 240, 0.8);
        }

        /* Card Header */
        .card-header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 24px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }

        .card-header-flex h2, .card-header-flex h3 {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .card-header-flex h2 i, .card-header-flex h3 i {
            color: var(--primary);
            font-size: 18px;
            width: 36px;
            height: 36px;
            background: #eef2ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.4);
        }

        .btn-ghost {
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .btn-ghost:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        .btn-soft {
            background: #eef2ff;
            color: #4f46e5;
        }
        .btn-soft:hover {
            background: #e0e7ff;
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 13px;
            border-radius: 10px;
        }

        /* Filter Tabs */
        .filter-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            background: #f8fafc;
            padding: 5px;
            border-radius: 14px;
            border: 1px solid #f1f5f9;
        }

        .filter-tab {
            padding: 8px 18px;
            border-radius: 10px;
            background: transparent;
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.25s;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .filter-tab:hover {
            background: #fff;
            color: #475569;
            border-color: #e2e8f0;
        }

        .filter-tab.active {
            background: #fff;
            color: var(--primary);
            border-color: #c7d2fe;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.08);
        }

        /* Table Controls Bar */
        .table-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 24px;
            background: #fafafa;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }

        .controls-left, .controls-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .entries-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .entries-select {
            padding: 8px 32px 8px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 12px center;
            color: #475569;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
        }

        .entries-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.08);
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
            padding: 10px 16px 10px 40px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            color: #0f172a;
            font-size: 13px;
            width: 260px;
            outline: none;
            transition: all 0.25s;
            font-family: inherit;
        }

        .search-box input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08);
            width: 300px;
        }

        .search-box input::placeholder {
            color: #94a3b8;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            transition: color 0.2s;
        }

        .search-box input:focus + i {
            color: var(--primary);
        }

        /* Export Buttons */
        .export-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-export {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.25s;
        }

        .btn-export:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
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
            background: #f8fafc;
            padding: 16px 24px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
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
            padding: 18px 24px;
            font-size: 14px;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .admin-table tbody tr {
            transition: all 0.2s ease;
        }

        .admin-table tbody tr:hover {
            background: #f8fafc;
            box-shadow: inset 3px 0 0 var(--primary);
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
            border: 1px solid transparent;
        }

        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }


        .status-pending { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        .status-pending::before { background: #f59e0b; }

        .status-confirmed { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
        .status-confirmed::before { background: #3b82f6; }

        .status-paid { background: #d1fae5; color: #065f46; border-color: #6ee7b7; }
        .status-paid::before { background: #10b981; }

        .status-scheduled { background: #e0e7ff; color: #3730a3; border-color: #a5b4fc; }
        .status-scheduled::before { background: #6366f1; }

        .status-completed { background: #f3e8ff; color: #6b21a8; border-color: #d8b4fe; }
        .status-completed::before { background: #a855f7; }

        .status-rejected, .status-cancelled { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .status-rejected::before, .status-cancelled::before { background: #ef4444; }

        /* User / Avatar Cells */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            flex-shrink: 0;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .user-avatar.green {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .user-avatar.orange {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }

        .user-avatar.red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 14px;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            gap: 3px;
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
            color: var(--primary);
            background: #eef2ff;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 13px;
            display: inline-block;
            border: 1px solid #c7d2fe;
            letter-spacing: -0.3px;
        }

        /* Info Tag */
        .info-tag {
            font-size: 12px;
            color: #64748b;
            background: #f8fafc;
            padding: 6px 14px;
            border-radius: 8px;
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
            gap: 4px;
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
            gap: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #f8fafc;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: 1px solid #f1f5f9;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.25s;
        }

        .btn-icon:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
        }

        .btn-icon.success:hover { 
            background: var(--success); 
            border-color: var(--success);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.25); 
        }
        
        .btn-icon.danger:hover { 
            background: var(--danger); 
            border-color: var(--danger);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.25); 
        }
        
        .btn-icon.warning:hover { 
            background: var(--warning); 
            border-color: var(--warning);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.25); 
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state .empty-icon {
            width: 80px;
            height: 80px;
            background: #f1f5f9;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
            color: #94a3b8;
        }

        .empty-state h4 {
            color: #334155;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 700;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
            max-width: 300px;
            margin: 0 auto;
        }

        /* Pagination */
        .pagination-custom {
            padding: 20px 24px;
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
            padding: 10px 16px;
            border: 1px solid #e2e8f0;
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            background: #fff;
        }

        .pagination-custom .page-item:first-child .page-link {
            border-radius: 10px 0 0 10px;
        }

        .pagination-custom .page-item:last-child .page-link {
            border-radius: 0 10px 10px 0;
        }

        .pagination-custom .page-item.active .page-link {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .pagination-custom .page-link:hover {
            background: #f8fafc;
            color: var(--primary);
            border-color: #c7d2fe;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-sm), 0 0 0 1px rgba(226, 232, 240, 0.6);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md), 0 0 0 1px rgba(226, 232, 240, 0.8);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.blue { background: #eef2ff; color: var(--primary); }
        .stat-icon.green { background: #d1fae5; color: var(--success); }
        .stat-icon.orange { background: #fef3c7; color: #d97706; }
        .stat-icon.red { background: #fee2e2; color: var(--danger); }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -1px;
        }

        .stat-change {
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-change.up { color: var(--success); }
        .stat-change.down { color: var(--danger); }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1024px) {
            .admin-sidebar { 
                transform: translateX(-100%); 
                box-shadow: 10px 0 40px rgba(0,0,0,0.2);
            }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .menu-toggle { display: flex; }
            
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
            .search-box input:focus {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            :root {
                --header-height: 64px;
            }
            
            .admin-content { padding: 20px 16px; }
            .admin-header { padding: 0 16px; }
            
            .card-header-flex {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            
            .header-actions {
                width: 100%;
            }
            
            .admin-table thead th,
            .admin-table tbody td {
                padding: 14px 16px;
                font-size: 13px;
            }
            
            .user-avatar {
                width: 36px;
                height: 36px;
                border-radius: 10px;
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
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .alert-container {
                right: 16px;
                left: 16px;
                align-items: stretch;
            }
            
            .alert {
                max-width: 100%;
                min-width: auto;
            }
            
            .header-title {
                font-size: 18px;
            }
        }

        /* Mobile Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(4px);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* Scrollbar */
        .admin-sidebar::-webkit-scrollbar { width: 5px; }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }


/* Mobile */
@media(max-width:768px){

    .admin-header{
        padding:8px 10px;
    }

    .header-title{
        font-size:15px;
    }

    .breadcrumb{
        font-size:10px;
    }

    .header-right{
        gap:8px;
    }

    .header-icon{
        font-size:14px;
    }

    .header-avatar{
        width:28px;
        height:28px;
        font-size:12px;
    }
}

/* Small Mobile */
@media(max-width:480px){

    .breadcrumb{
        display:none;
    }

    .header-title{
        font-size:14px;
    }

    .header-right{
        gap:6px;
    }
}

/* ================= NOTIFICATIONS ================= */
.notification-wrapper {
    position: relative;
}

.notification-bell {
    position: relative;
}

.notification-bell .badge {
    position: absolute;
    top: -2px;
    right: -2px;
    min-width: 18px;
    height: 18px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
    border-radius: 50%;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    padding: 0 5px;
    animation: badgePulse 2s infinite;
}

@keyframes badgePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}

.notification-dropdown {
    position: absolute;
    top: calc(100% + 12px);
    right: -10px;
    width: 380px;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    border: 1px solid #f1f5f9;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px) scale(0.95);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    overflow: hidden;
}

.notification-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

.notification-dropdown::before {
    content: '';
    position: absolute;
    top: -6px;
    right: 24px;
    width: 12px;
    height: 12px;
    background: #fff;
    transform: rotate(45deg);
    border-left: 1px solid #f1f5f9;
    border-top: 1px solid #f1f5f9;
}

.notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    background: linear-gradient(135deg, #f8fafc, #fff);
}

.notification-header h4 {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
}

.notification-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-mark-all {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #64748b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    transition: all 0.2s;
}

.btn-mark-all:hover {
    background: #f1f5f9;
    color: var(--primary);
    border-color: var(--primary-light);
}

.btn-view-all {
    font-size: 12px;
    font-weight: 600;
    color: var(--primary);
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.2s;
}

.btn-view-all:hover {
    background: #eef2ff;
}

.notification-list {
    max-height: 420px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid #f8fafc;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    position: relative;
}

.notification-item:hover {
    background: #f8fafc;
}

.notification-item.unread {
    background: linear-gradient(90deg, #eef2ff 0%, #fff 100%);
    border-left: 3px solid var(--primary);
}

.notification-item.unread::after {
    content: '';
    position: absolute;
    top: 50%;
    right: 16px;
    width: 8px;
    height: 8px;
    background: var(--primary);
    border-radius: 50%;
    transform: translateY(-50%);
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-content h5 {
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 4px;
    line-height: 1.4;
}

.notification-content p {
    font-size: 12px;
    color: #64748b;
    line-height: 1.5;
    margin-bottom: 6px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.notification-time {
    font-size: 11px;
    color: #94a3b8;
    font-weight: 500;
}

.notification-empty {
    text-align: center;
    padding: 40px 20px;
    color: #94a3b8;
}

.notification-empty i {
    font-size: 40px;
    margin-bottom: 12px;
    opacity: 0.5;
}

.notification-loading {
    text-align: center;
    padding: 40px;
    color: #94a3b8;
}

/* Notification Page Styles */
.notifications-page {
    max-width: 900px;
    margin: 0 auto;
}

.notification-filter-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 24px;
}

.notification-filter-tabs .filter-tab {
    display: flex;
    align-items: center;
    gap: 6px;
}

.notification-filter-tabs .filter-tab .count {
    background: #e2e8f0;
    color: #475569;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 700;
}

.notification-filter-tabs .filter-tab.active .count {
    background: rgba(255,255,255,0.2);
    color: #fff;
}

.notification-page-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px 24px;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.2s;
    text-decoration: none;
    color: inherit;
    position: relative;
}

.notification-page-item:hover {
    background: #f8fafc;
}

.notification-page-item.unread {
    background: linear-gradient(90deg, #eef2ff 0%, #fff 50%);
    border-left: 3px solid var(--primary);
}

.notification-page-item .actions {
    display: flex;
    gap: 8px;
    opacity: 0;
    transition: opacity 0.2s;
}

.notification-page-item:hover .actions {
    opacity: 1;
}

@media (max-width: 768px) {
    .notification-dropdown {
        width: calc(100vw - 32px);
        right: -60px;
    }
    
    .notification-dropdown::before {
        right: 70px;
    }
}

/* ================= NAV DROPDOWN (Blog menu) ================= */
       .nav-dropdown-toggle {
            cursor: pointer;
            justify-content: flex-start;
            width: 100%;
        }

        .nav-submenu {
            list-style: none;
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.25s ease;
            padding-left: 14px;
            margin-top: 0;
        }

        .nav-dropdown.open .nav-submenu {
            max-height: 220px;
            opacity: 1;
            margin-top: 6px;
        }

        .nav-sublink {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px 10px 28px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.25s ease;
            position: relative;
            margin-bottom: 2px;
        }

        .nav-sublink::before {
            content: '';
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #475569;
            transition: all 0.25s ease;
        }

        .nav-sublink i {
            width: 16px;
            text-align: center;
            font-size: 13px;
        }

        .nav-sublink:hover {
            color: #e2e8f0;
            background: rgba(255,255,255,0.04);
        }

        .nav-sublink:hover::before {
            background: #818cf8;
        }

        .nav-sublink.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(139,92,246,0.1));
        }

        .nav-sublink.active::before {
            background: #818cf8;
            box-shadow: 0 0 8px rgba(129, 140, 248, 0.6);
        }

        .nav-dropdown-arrow {
            margin-left: auto;
            font-size: 11px !important;
            width: auto !important;
            transition: transform 0.3s ease;
            color: #64748b;
        }

        .nav-dropdown.open .nav-dropdown-arrow {
            transform: rotate(180deg);
            color: #818cf8;
        }
        
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

    
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-brand">
                <div class="brand-icon">
                    <i class="fas fa-shield-heart"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-name">Aasra Circle</span>
                    <span class="brand-tagline">Admin Portal</span>
                </div>
            </a>
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                   <i class="fa-solid fa-gauge-high"></i>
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
                    <i class="fas fa-user-doctor"></i>
                    <span>Support Professionals</span>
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

            <li class="nav-item">
    <!-- <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#blogMenu">
        <i class="fas fa-blog"></i>
        <span>Blogs</span>
        <i class="fas fa-chevron-down ms-auto" style="font-size:10px;"></i>
    </a> -->

            <!-- <li class="nav-item">
                <a href="<?php echo e(route('admin.blogs')); ?>" class="nav-link">
                    <i class="fas fa-list me-2"></i>All Blogs
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a href="<?php echo e(route('admin.blog.create')); ?>" class="nav-link">
                    <i class="fas fa-plus me-2"></i>Add New Blog
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a href="<?php echo e(route('admin.blog.categories')); ?>" class="nav-link">
                    <i class="fas fa-tags me-2"></i>Categories
                </a>
            </li> -->

      <li class="nav-item nav-dropdown <?php echo e(request()->routeIs('admin.blog*') ? 'open' : ''); ?>">
               <a href="javascript:void(0);" class="nav-link nav-dropdown-toggle <?php echo e(request()->routeIs('admin.blog*') ? 'active' : ''); ?>" onclick="toggleBlogMenu(this)">
    <i class="fas fa-newspaper"></i>
    <span>Blog</span>
    <i class="fas fa-chevron-down nav-dropdown-arrow"></i>
</a>
                <ul class="nav-submenu">
                    <li>
                        <a href="<?php echo e(route('admin.blogs')); ?>" class="nav-sublink <?php echo e(request()->routeIs('admin.blogs') ? 'active' : ''); ?>">
                            <i class="fas fa-list"></i>
                            <span>All Blogs</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('admin.blog.create')); ?>" class="nav-sublink <?php echo e(request()->routeIs('admin.blog.create') ? 'active' : ''); ?>">
                            <i class="fas fa-plus"></i>
                            <span>Add New Blog</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('admin.blog.categories')); ?>" class="nav-sublink <?php echo e(request()->routeIs('admin.blog.categories') ? 'active' : ''); ?>">
                            <i class="fas fa-tags"></i>
                            <span>Categories</span>
                        </a>
                    </li>
                </ul>
            </li>
        

            <div class="nav-section">Support</div>

            <li class="nav-item">
                <a href="<?php echo e(route('admin.contacts')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.contacts*') ? 'active' : ''); ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Contact Queries</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.reviews')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.reviews*') ? 'active' : ''); ?>">
                    <i class="fas fa-star-half-stroke"></i>
                    <span>All Reviews</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('settings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('settings.index*') ? 'active' : ''); ?>">
                    <i class="fas fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li class="nav-item">
               

            <li class="nav-item">
                <a href="<?php echo e(route('admin.therapist.availability')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.therapist.availability*') ? 'active' : ''); ?>">
                    <i class="fas fa-gear"></i>
                    <span>Professionals' Availability</span>
                </a>
            </li>

            <div class="nav-section">Finance</div>

            <li class="nav-item">
                <a href="<?php echo e(route('admin.withdrawals')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.withdrawals*') ? 'active' : ''); ?>">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Withdrawal Requests</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.therapist.transactions')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.therapist.transactions*') ? 'active' : ''); ?>">
                    <i class="fas fa-arrow-right-arrow-left"></i>
                    <span>Support Professionals Transactions</span>
                </a>
            </li>
        </ul>
        <?php
            $user = Auth::user();
            $userDetail = \App\Models\UserDetail::where('user_id', $user->id)->first();
        ?>

        <div class="sidebar-footer">
            <div class="admin-profile">
                <div class="admin-avatar"> 

                <?php if($userDetail && $userDetail->profile_photo): ?>
                        <img src="<?php echo e(asset('public/' . $userDetail->profile_photo)); ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 24px;">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

                    <?php endif; ?>


                </div>
                <div class="admin-info">
                    <div class="admin-name"><?php echo e(Auth::user()->name ?? 'Admin'); ?></div>
                    <div class="admin-email"><?php echo e(Auth::user()->email ?? ''); ?></div>
                </div>
                <form action="<?php echo e(route('admin.logout')); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn" title="Logout">
                        <i class="fas fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    
    <div class="admin-main">
        <header class="admin-header">
            <div class="header-left">
                <button class="menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="header-title"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                    <div class="breadcrumb">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" style="text-decoration: none; color:pink;">
                        <span>AasraCircle</span>
</a>
                        <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                        <span style="color: var(--primary);"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></span>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <!-- <div class="header-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </div> -->

                <!-- Header Right -->
<div class="header-right">
    <!-- Notification Bell -->
    <div class="notification-wrapper" id="notificationWrapper">
        <div class="header-icon notification-bell" onclick="toggleNotificationDropdown()">
            <i class="fas fa-bell"></i>
            <span class="badge" id="notificationBadge" style="display: none;">0</span>
        </div>
        
        <!-- Dropdown -->
        <div class="notification-dropdown" id="notificationDropdown">
            <div class="notification-header">
                <h4>Notifications</h4>
                <div class="notification-actions">
                    <button onclick="markAllAsRead()" class="btn-mark-all" title="Mark all as read">
                        <i class="fas fa-check-double"></i>
                    </button>
                    <a href="<?php echo e(route('admin.notifications')); ?>" class="btn-view-all">
                        View All
                    </a>
                </div>
            </div>
            
            <div class="notification-list" id="notificationList">
                <!-- JS se load hoga -->
                <div class="notification-loading">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- <div class="header-icon">
        <i class="fas fa-gear"></i>
    </div>
    <div class="header-avatar">
        <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

    </div> -->
</div>
                <div class="header-icon">
                    <a href="<?php echo e(route('admin.profile')); ?>"><i class="fas fa-gear"></i></a>
                </div>

                <?php
                $user = Auth::user();
                $userDetail = \App\Models\UserDetail::where('user_id', $user->id)->first();
                ?>
                <!-- <div class="header-avatar">
                     <?php if($userDetail && $userDetail->profile_photo): ?>
                        <img src="<?php echo e(asset('public/' . $userDetail->profile_photo)); ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

                    <?php endif; ?>
                  
                </div>  -->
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
        // Auto-dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.classList.add('hide');
                    setTimeout(function() {
                        alert.remove();
                    }, 400);
                }, 3000);
            });
        });

        // Sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('open'); 
            overlay.classList.remove('show');
        }

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.menu-toggle');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth <= 1024 && 
                sidebar.classList.contains('open') &&
                !sidebar.contains(e.target) && 
                !toggle.contains(e.target)) {
                closeSidebar();
            }
        });

        // Handle resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                closeSidebar();
            }
        });
    </script>
    <script>
        // ================= NOTIFICATIONS =================
let notificationDropdownOpen = false;
let notificationRefreshInterval;

// Load notifications on page load
document.addEventListener('DOMContentLoaded', function() {
    loadUnreadCount();
    loadRecentNotifications();
    
    // Auto refresh every 30 seconds
    notificationRefreshInterval = setInterval(() => {
        loadUnreadCount();
        if (notificationDropdownOpen) {
            loadRecentNotifications();
        }
    }, 30000);
});

function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notificationDropdown');
    notificationDropdownOpen = !notificationDropdownOpen;
    dropdown.classList.toggle('show');
    
    if (notificationDropdownOpen) {
        loadRecentNotifications();
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notificationWrapper');
    if (!wrapper.contains(e.target)) {
        document.getElementById('notificationDropdown').classList.remove('show');
        notificationDropdownOpen = false;
    }
});

function loadUnreadCount() {
    fetch('<?php echo e(route("admin.notifications.count")); ?>')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('notificationBadge');
            if (data.count > 0) {
                badge.textContent = data.count > 99 ? '99+' : data.count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(err => console.error('Notification count error:', err));
}

function loadRecentNotifications() {
    const list = document.getElementById('notificationList');
    list.innerHTML = '<div class="notification-loading"><i class="fas fa-spinner fa-spin"></i></div>';
    
    fetch('<?php echo e(route("admin.notifications.recent")); ?>')
        .then(res => res.json())
        .then(data => {
            if (data.notifications.length === 0) {
                list.innerHTML = `
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notifications yet</p>
                    </div>
                `;
                return;
            }
            
            list.innerHTML = data.notifications.map(n => `
                <a href="${n.link || '#'}" 
                   class="notification-item ${n.is_read ? '' : 'unread'}" 
                   onclick="handleNotificationClick(event, ${n.id}, '${n.link || ''}')">
                    <div class="notification-icon" style="background: ${n.icon_color}15; color: ${n.icon_color};">
                        <i class="${n.icon}"></i>
                    </div>
                    <div class="notification-content">
                        <h5>${n.title}</h5>
                        <p>${n.message}</p>
                        <span class="notification-time">${formatTimeAgo(n.created_at)}</span>
                    </div>
                </a>
            `).join('');
        })
        .catch(err => {
            console.error('Load notifications error:', err);
            list.innerHTML = '<div class="notification-empty"><p>Failed to load</p></div>';
        });
}

function handleNotificationClick(e, id, link) {
    e.preventDefault();
    
    // Mark as read
    fetch(`<?php echo e(url('admin/notifications')); ?>/${id}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
        }
    })
    .then(() => {
        loadUnreadCount();
        if (link) {
            window.location.href = link;
        }
    });
}

function markAllAsRead() {
    fetch('<?php echo e(route("admin.notifications.markAllRead")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
        }
    })
    .then(() => {
        loadUnreadCount();
        loadRecentNotifications();
    });
}

function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    
    if (diff < 60) return 'Just now';
    if (diff < 3600) return `${Math.floor(diff / 60)}m ago`;
    if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
    if (diff < 604800) return `${Math.floor(diff / 86400)}d ago`;
    return date.toLocaleDateString();
}
function toggleBlogMenu(el) {
    const parentItem = el.closest('.nav-dropdown');
    parentItem.classList.toggle('open');
}
</script>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/template/layout.blade.php ENDPATH**/ ?>