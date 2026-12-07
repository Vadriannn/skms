@php
    $pdfParams = $pdfParams ?? [];
    $excelParams = $excelParams ?? [];
    $showPdf = $showPdf ?? true;
    $showExcel = $showExcel ?? true;
@endphp

@if($showPdf)
    <a href="{{ route('reports.faq_pdf', $pdfParams) }}"
       class="btn-secondary"
       title="Unduh Buku Panduan FAQ Resmi (PDF)"
       style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; font-size: 13px; font-weight: 600; color: #8B0D18; background: #FDF2F3; border: 1px solid #F1CFD3; text-decoration: none;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="12" y1="18" x2="12" y2="12"></line>
            <polyline points="9 15 12 18 15 15"></polyline>
        </svg>
        <span>Panduan FAQ (PDF)</span>
    </a>
@endif

@if($showExcel)
    <a href="{{ route('reports.recap_excel', $excelParams) }}"
       class="btn-secondary"
       title="Unduh Rekapitulasi Data SKMS (Excel .xlsx)"
       style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; font-size: 13px; font-weight: 600; color: #047857; background: #ECFDF5; border: 1px solid #A7F3D0; text-decoration: none;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="3" y1="9" x2="21" y2="9"></line>
            <line x1="9" y1="21" x2="9" y2="9"></line>
        </svg>
        <span>Rekap Data (Excel)</span>
    </a>
@endif
