@php
    $variant = $variant ?? 'light'; // 'hero' (beranda) | 'light' (detail, tanya, masuk)
@endphp

<button type="button"
        onclick="openSkmsHelpModal()"
        class="skms-help-btn {{ $variant === 'hero' ? 'skms-help-btn-hero' : 'skms-help-btn-light' }}"
        title="Bantuan &amp; Cara Kerja Portal SKMS"
        aria-label="Bantuan dan Cara Kerja Portal SKMS">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
        <line x1="12" y1="17" x2="12.01" y2="17"></line>
    </svg>
</button>
