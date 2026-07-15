<?php

namespace App\Http\Controllers;

use App\Mail\AdminInquiryMail;
use App\Mail\CustomerReceiptMail;
use App\Models\ContactInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => ['required', 'string', 'min:10', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'message' => 'required|string|min:5|max:2000',
        ]);

        $inquiry = ContactInquiry::create($validated);

        // Send notification to admin
        try {
            $adminEmail = \App\Models\tbl_setting::where('id', 1)->value('email_1') ?? 'belzzollp@gmail.com';
            Mail::to($adminEmail)->send(new AdminInquiryMail($inquiry));
        } catch (\Exception $e) {
            Log::error('AdminInquiryMail failed: ' . $e->getMessage());
        }

        // Send confirmation receipt to customer
        try {
            Mail::to($inquiry->email)->send(new CustomerReceiptMail($inquiry));
        } catch (\Exception $e) {
            Log::error('CustomerReceiptMail failed: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Thank you! Your inquiry has been submitted. We\'ll get back to you within 24–48 business hours.',
        ]);
    }
}
