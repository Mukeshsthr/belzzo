{{-- Legacy include: web invoice only. PDF uses tax-invoice-pdf-body.blade.php --}}
@include('invoices.partials.tax-invoice-web', ['invoice' => $invoice])
