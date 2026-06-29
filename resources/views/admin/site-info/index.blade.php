@extends('admin.template.layout')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@section('content')
<div class="site-info-page">
    
    <!-- Stats -->
    <div class="stats-grid" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Total Settings</span>
                <div class="stat-icon blue"><i class="fas fa-cog"></i></div>
            </div>
            <div class="stat-value">{{ $settings->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-label">Last Updated</span>
                <div class="stat-icon green"><i class="fas fa-clock"></i></div>
            </div>
            <div class="stat-value" style="font-size: 18px;">{{ $lastUpdated?->diffForHumans() ?? 'Never' }}</div>
        </div>
    </div>

    <!-- Settings Form -->
    <div class="content-card">
        <div class="card-header-flex">
            <h3><i class="fas fa-globe"></i> Website Information</h3>
            <button type="button" class="btn btn-primary btn-sm" onclick="toggleEditAll()">
                <i class="fas fa-pen"></i> <span id="editBtnText">Edit All</span>
            </button>
        </div>

        <form action="{{ route('admin.site-info.update') }}" method="POST" id="siteInfoForm">
            @csrf
            @method('PUT')

            <div class="settings-grid">
                <!-- Company Info -->
                <div class="settings-section">
                    <h4><i class="fas fa-building"></i> Company Details</h4>
                    
                    @php
                        $companyFields = ['company_name', 'legal_name', 'full_name', 'industry', 'tagline', 'description'];
                    @endphp
                    
                    @foreach($companyFields as $field)
                        @php $setting = $settings->firstWhere('data_key', $field); @endphp
                        <div class="setting-item">
                            <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                            <div class="setting-view" data-field="{{ $field }}">
                                <span>{{ $setting?->data_value ?? 'Not set' }}</span>
                            </div>
                            <div class="setting-edit" style="display: none;">
                                <input type="text" name="settings[{{ $field }}]" value="{{ $setting?->data_value ?? '' }}" placeholder="Enter {{ str_replace('_', ' ', $field) }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Contact Info -->
                <div class="settings-section">
                    <h4><i class="fas fa-address-book"></i> Contact Information</h4>
                    
                    @php
                        $contactFields = ['contact_email', 'phone', 'support_contact', 'website', 'billing_email', 'billing_phone'];
                    @endphp
                    
                    @foreach($contactFields as $field)
                        @php $setting = $settings->firstWhere('data_key', $field); @endphp
                        <div class="setting-item">
                            <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                            <div class="setting-view" data-field="{{ $field }}">
                                <span>{{ $setting?->data_value ?? 'Not set' }}</span>
                            </div>
                            <div class="setting-edit" style="display: none;">
                                <input type="text" name="settings[{{ $field }}]" value="{{ $setting?->data_value ?? '' }}" placeholder="Enter {{ str_replace('_', ' ', $field) }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Address -->
                <div class="settings-section">
                    <h4><i class="fas fa-map-marker-alt"></i> Address</h4>
                    
                    @php
                        $addressFields = ['address_line1', 'address_line2', 'city', 'state', 'country', 'postal_code'];
                    @endphp
                    
                    @foreach($addressFields as $field)
                        @php $setting = $settings->firstWhere('data_key', $field); @endphp
                        <div class="setting-item">
                            <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                            <div class="setting-view" data-field="{{ $field }}">
                                <span>{{ $setting?->data_value ?? 'Not set' }}</span>
                            </div>
                            <div class="setting-edit" style="display: none;">
                                <input type="text" name="settings[{{ $field }}]" value="{{ $setting?->data_value ?? '' }}" placeholder="Enter {{ str_replace('_', ' ', $field) }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Billing Address -->
                <div class="settings-section">
                    <h4><i class="fas fa-file-invoice"></i> Billing Address</h4>
                    
                    @php
                        $billingFields = ['billing_city', 'billing_state', 'billing_country'];
                    @endphp
                    
                    @foreach($billingFields as $field)
                        @php $setting = $settings->firstWhere('data_key', $field); @endphp
                        <div class="setting-item">
                            <label>{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                            <div class="setting-view" data-field="{{ $field }}">
                                <span>{{ $setting?->data_value ?? 'Not set' }}</span>
                            </div>
                            <div class="setting-edit" style="display: none;">
                                <input type="text" name="settings[{{ $field }}]" value="{{ $setting?->data_value ?? '' }}" placeholder="Enter {{ str_replace('_', ' ', $field) }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Social Media -->
                <div class="settings-section">
                    <h4><i class="fas fa-share-alt"></i> Social Media</h4>
                    
                    @php
                        $socialFields = ['facebook', 'instagram', 'linkedin'];
                    @endphp
                    
                    @foreach($socialFields as $field)
                        @php $setting = $settings->firstWhere('data_key', $field); @endphp
                        <div class="setting-item">
                            <label>{{ ucwords($field) }}</label>
                            <div class="setting-view" data-field="{{ $field }}">
                                <a href="{{ $setting?->data_value ?? '#' }}" target="_blank" class="social-link">
                                    <i class="fab fa-{{ $field }}"></i> {{ Str::limit($setting?->data_value ?? 'Not set', 40) }}
                                </a>
                            </div>
                            <div class="setting-edit" style="display: none;">
                                <input type="url" name="settings[{{ $field }}]" value="{{ $setting?->data_value ?? '' }}" placeholder="https://...">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Services & Policies -->
                <div class="settings-section">
                    <h4><i class="fas fa-info-circle"></i> Services & Policies</h4>
                    
                    @php
                        $policyFields = ['services', 'comment1', 'comment2', 'comment3', 'comment4'];
                        $policyLabels = ['services' => 'Services Description', 'comment1' => 'Payment Policy', 'comment2' => 'Cancellation Policy', 'comment3' => 'Refund Policy', 'comment4' => 'Confidentiality Policy'];
                    @endphp
                    
                    @foreach($policyFields as $field)
                        @php 
                            $setting = $settings->firstWhere('data_key', $field);
                            $label = $policyLabels[$field] ?? ucwords(str_replace('_', ' ', $field));
                        @endphp
                        <div class="setting-item">
                            <label>{{ $label }}</label>
                            <div class="setting-view" data-field="{{ $field }}">
                                <span class="text-truncate">{{ $setting?->data_value ?? 'Not set' }}</span>
                            </div>
                            <div class="setting-edit" style="display: none;">
                                <textarea name="settings[{{ $field }}]" rows="3" placeholder="Enter {{ strtolower($label) }}">{{ $setting?->data_value ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Save Actions -->
            <div class="form-actions" id="saveActions" style="display: none;">
                <button type="button" class="btn btn-ghost" onclick="toggleEditAll()">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save All Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
.site-info-page { max-width: 1200px; margin: 0 auto; }

.settings-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
    padding: 24px;
}

@media (max-width: 900px) {
    .settings-grid { grid-template-columns: 1fr; }
}

.settings-section h4 {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 10px;
}

.settings-section h4 i {
    color: #4f46e5;
    font-size: 16px;
}

.setting-item {
    margin-bottom: 20px;
}

.setting-item label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.setting-view {
    padding: 12px 16px;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #f1f5f9;
    min-height: 44px;
    display: flex;
    align-items: center;
}

.setting-view span {
    font-size: 14px;
    color: #0f172a;
    font-weight: 500;
}

.setting-view .text-truncate {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.social-link {
    color: #4f46e5;
    text-decoration: none;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.social-link:hover { text-decoration: underline; }

.setting-edit input,
.setting-edit textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    background: #fff;
    transition: all 0.2s;
    resize: vertical;
}

.setting-edit input:focus,
.setting-edit textarea:focus {
    outline: none;
    border-color: #4f46e5;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding: 20px 24px;
    border-top: 1px solid #f1f5f9;
    background: #fafafa;
}

/* Quick Edit Button per row */
.quick-edit-btn {
    opacity: 0;
    transition: opacity 0.2s;
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 13px;
    margin-left: 8px;
}

.setting-item:hover .quick-edit-btn {
    opacity: 1;
}

.setting-item:hover .quick-edit-btn:hover {
    color: #4f46e5;
}
</style>
@endsection

@section('scripts')
<script>
let isEditing = false;

function toggleEditAll() {
    isEditing = !isEditing;
    
    const views = document.querySelectorAll('.setting-view');
    const edits = document.querySelectorAll('.setting-edit');
    const saveActions = document.getElementById('saveActions');
    const btnText = document.getElementById('editBtnText');
    
    views.forEach(v => v.style.display = isEditing ? 'none' : 'block');
    edits.forEach(e => e.style.display = isEditing ? 'block' : 'none');
    saveActions.style.display = isEditing ? 'flex' : 'none';
    btnText.textContent = isEditing ? 'Cancel Editing' : 'Edit All';
}

// Individual field quick edit
document.querySelectorAll('.setting-view').forEach(view => {
    view.addEventListener('dblclick', function() {
        if (!isEditing) toggleEditAll();
        const field = this.dataset.field;
        const input = document.querySelector(`[name="settings[${field}]"]`);
        if (input) {
            setTimeout(() => input.focus(), 100);
        }
    });
});
</script>
@endsection