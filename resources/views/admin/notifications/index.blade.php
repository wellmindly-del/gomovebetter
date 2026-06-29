@extends('admin.template.layout')

@section('title', 'Notifications')
@section('page_title', 'Notifications')
@section('styles')
<style>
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

/* HOVER */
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

/* ACTIVE PAGE */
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

/* DISABLED (first/last page) */
.pagination-custom [aria-disabled="true"] .relative.inline-flex,
.pagination-custom span.relative.inline-flex.cursor-default {
    opacity: 1;
    cursor: not-allowed;
    /* background: #f8fafc !important; */
    color: #fff !important;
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
@endsection

@section('content')
<div class="notifications-page">
    
    <!-- Stats Cards -->
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Total</span>
                <div class="stat-icon blue"><i class="fas fa-bell"></i></div>
            </div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Unread</span>
                <div class="stat-icon orange"><i class="fas fa-envelope"></i></div>
            </div>
            <div class="stat-value">{{ $stats['unread'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Read</span>
                <div class="stat-icon green"><i class="fas fa-check-double"></i></div>
            </div>
            <div class="stat-value">{{ $stats['read'] }}</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="notification-filter-tabs">
        <a href="{{ route('admin.notifications', ['filter' => 'all']) }}" 
           class="filter-tab {{ $filter === 'all' ? 'active' : '' }}">
            All <span class="count">{{ $stats['total'] }}</span>
        </a>
        <a href="{{ route('admin.notifications', ['filter' => 'unread']) }}" 
           class="filter-tab {{ $filter === 'unread' ? 'active' : '' }}">
            Unread <span class="count">{{ $stats['unread'] }}</span>
        </a>
        <a href="{{ route('admin.notifications', ['filter' => 'read']) }}" 
           class="filter-tab {{ $filter === 'read' ? 'active' : '' }}">
            Read <span class="count">{{ $stats['read'] }}</span>
        </a>
        
        @if($stats['unread'] > 0)
            <form action="{{ route('admin.notifications.markAllRead') }}" method="POST" style="margin-left: auto;">
                @csrf
                <button type="submit" class="btn btn-soft btn-sm">
                    <i class="fas fa-check-double"></i> Mark All Read
                </button>
            </form>
        @endif
        
        <form action="{{ route('admin.notifications.clearAll') }}" method="POST" 
              onsubmit="return confirm('Clear all notifications?');" style="margin-left: 8px;">
            @csrf
            <button type="submit" class="btn btn-ghost btn-sm" style="color: #ef4444;">
                <i class="fas fa-trash"></i> Clear All
            </button>
        </form>
    </div>

    <!-- Notifications List -->
    <div class="content-card">
        @forelse($notifications as $notification)
            <a href="{{ $notification->link ?? '#' }}" 
               class="notification-page-item {{ $notification->is_read ? '' : 'unread' }}"
               onclick="event.preventDefault(); markReadAndGo({{ $notification->id }}, '{{ $notification->link ?? route('admin.notifications') }}')">
                
                <div class="notification-icon" 
                     style="background: {{ $notification->icon_color }}15; color: {{ $notification->icon_color }}; width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                    <i class="{{ $notification->icon }}"></i>
                </div>
                
                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
                        <div>
                            <h5 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                                {{ $notification->title }}
                                @if(!$notification->is_read)
                                    <span style="display: inline-block; width: 8px; height: 8px; background: var(--primary); border-radius: 50%; margin-left: 8px;"></span>
                                @endif
                            </h5>
                            <p style="font-size: 13px; color: #64748b; line-height: 1.6; margin-bottom: 6px;">
                                {{ $notification->message }}
                            </p>
                            <span style="font-size: 12px; color: #94a3b8; font-weight: 500;">
                                <i class="far fa-clock" style="margin-right: 4px;"></i>
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        <div class="actions">
                            @if(!$notification->is_read)
                                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-icon" title="Mark as read" style="width: 32px; height: 32px;">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.notifications.delete', $notification->id) }}" method="POST" 
                                  onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon danger" title="Delete" style="width: 32px; height: 32px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
                <h4>No notifications</h4>
                <p>You're all caught up!</p>
            </div>
        @endforelse
        
        <!-- @if($notifications->hasPages())
            <div class="pagination-custom">
                {{ $notifications->links() }}
            </div>
        @endif -->
     @if($notifications->hasPages())
    <div class="pagination-custom">
        {{ $notifications->links() }}
    </div>
@endif
    </div>
</div>
@endsection

@section('scripts')
<script>
function markReadAndGo(id, url) {
    fetch(`{{ url('admin/notifications') }}/${id}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    }).then(() => {
        window.location.href = url;
    });
}
</script>
@endsection