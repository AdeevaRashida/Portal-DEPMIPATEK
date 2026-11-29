@if(session('status'))
<div class="admin-alert admin-alert-success" role="status" data-alert="success">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <polyline points="8 12.5 11 15.5 16 9.5"></polyline>
    </svg>
    <span>{{ session('status') }}</span>
</div>
@endif

@if(session('error'))
<div class="admin-alert admin-alert-error" role="alert">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="12" y1="8" x2="12" y2="12"></line>
        <line x1="12" y1="16" x2="12.01" y2="16"></line>
    </svg>
    <span>{{ session('error') }}</span>
</div>
@endif
