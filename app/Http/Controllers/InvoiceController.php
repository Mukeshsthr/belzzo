<?php

namespace App\Http\Controllers;

use App\Models\tbl_order;
use App\Services\InvoiceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected InvoiceService $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function customerPreview(Request $request, $id)
    {
        $orderId = $this->resolveOrderId($id);
        $this->authorizeCustomer($request, $orderId);

        $invoice = $this->invoiceService->build($orderId);

        return view('invoices.preview', [
            'invoice' => $invoice,
            'downloadUrl' => url('my-order/invoice-download/' . base64_encode((string) $orderId)),
            'isAdmin' => false,
        ]);
    }

    public function customerDownload(Request $request, $id)
    {
        $orderId = $this->resolveOrderId($id);
        $this->authorizeCustomer($request, $orderId);

        return $this->downloadPdf($orderId);
    }

    public function adminPreview($id)
    {
        $orderId = $this->resolveOrderId($id);
        $invoice = $this->invoiceService->build($orderId);

        return view('invoices.preview', [
            'invoice' => $invoice,
            'downloadUrl' => url('admin/order/invoice-download/' . base64_encode((string) $orderId)),
            'isAdmin' => true,
        ]);
    }

    public function adminDownload($id)
    {
        $orderId = $this->resolveOrderId($id);

        return $this->downloadPdf($orderId);
    }

    private function downloadPdf(int $orderId)
    {
        $invoice = $this->invoiceService->build($orderId, true, true);

        $pdf = Pdf::loadView('invoices.tax-invoice-pdf', compact('invoice'))
            ->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false)
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('dpi', 150)
            ->setOption('chroot', base_path());

        $binary = $pdf->output();
        $this->invoiceService->storePdf($orderId, $binary);

        $filename = ($invoice['invoice_no'] ?? 'invoice') . '.pdf';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function resolveOrderId($id): int
    {
        $decoded = base64_decode((string) $id, true);
        if ($decoded !== false && ctype_digit($decoded)) {
            return (int) $decoded;
        }

        return (int) $id;
    }

    private function authorizeCustomer(Request $request, int $orderId): void
    {
        $userId = $request->session()->get('website_user_id');
        $order = tbl_order::where('order_id', $orderId)->firstOrFail();

        if (!$userId || (int) $order->user_id !== (int) $userId) {
            abort(403, 'Unauthorized access to invoice.');
        }
    }
}
