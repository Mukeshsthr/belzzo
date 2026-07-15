@php
    $printTargetId = $printTargetId ?? 'invoicePrintArea';
    $toolbarClass = $toolbarClass ?? '';
    $centered = !empty($centered);
@endphp
<div class="invoice-action-bar {{ $toolbarClass }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;{{ $centered ? 'justify-content:center;width:100%;' : '' }}">
    <button type="button" class="btn-invoice-print"
        onclick="printInvoiceSection('{{ $printTargetId }}')"
        style="background:#c9225f;color:#fff;padding:10px 24px;border-radius:4px;font-weight:600;border:none;cursor:pointer;font-size:14px;letter-spacing:0.3px;">
        Print Invoice
    </button>
</div>
@include('invoices.partials.invoice-print-script')
