@forelse($therapists as $t)
<div class="therapist-card">
    <div class="left-section">
        <div class="t-photo">
            @if($t->profile_photo)
                <img src="{{ asset('public/'.$t->profile_photo) }}" alt="{{ $t->full_name }}">
            @else
                <div class="t-placeholder">{{ strtoupper(substr($t->first_name,0,1)) }}</div>
            @endif
        </div>
        <div class="photo-meta">
            <span>📈 {{ $t->experience ?: '0' }} Years</span>
            <span>💰 {{ $t->fee ? '₹'.$t->fee : 'Free' }}</span>
        </div>
    </div>
    <div class="t-info">
        <h4>{{ $t->full_name }}</h4>
        <p class="t-spec">{{ $t->specialization ?: 'Support Professional' }}</p>

        @php
        $languages = json_decode($t->language, true);
        @endphp

        <div class="t-meta">
            <span>🌐 {{ is_array($languages) ? implode(', ', $languages) : ($t->language ?: 'English') }}</span>
        </div>

        <p class="t-bio">{{ Str::limit($t->bio, 100) }}</p>

        <div class="t-actions">
            <a href="{{ route('therapist.profile', $t->id) }}" class="btn btn-soft btn-sm">View Profile</a>
            <a href="{{ route('booking.create', $t->user_id) }}" class="btn btn-primary btn-sm">Book Session</a>
        </div>
    </div>
</div>
@empty
<div class="no-results">
    <h3>No professionals found</h3>
    <p>Try adjusting your filters or search terms.</p>
    <a href="javascript:void(0)" class="btn btn-ghost" onclick="resetAllFilters()">Clear all filters</a>
</div>
@endforelse

@if($therapists->hasPages())
<div class="ajax-pagination">
    <nav>
        @if($therapists->onFirstPage())
            <span class="disabled">← Previous</span>
        @else
            <a href="{{ $therapists->previousPageUrl() }}" data-page="{{ $therapists->currentPage() - 1 }}">← Previous</a>
        @endif

        @foreach($therapists->getUrlRange(1, $therapists->lastPage()) as $page => $url)
            @if($page == $therapists->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}" data-page="{{ $page }}">{{ $page }}</a>
            @endif
        @endforeach

        @if($therapists->hasMorePages())
            <a href="{{ $therapists->nextPageUrl() }}" data-page="{{ $therapists->currentPage() + 1 }}">Next →</a>
        @else
            <span class="disabled">Next →</span>
        @endif
    </nav>
</div>
@endif