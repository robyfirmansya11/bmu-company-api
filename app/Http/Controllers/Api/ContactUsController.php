<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Mail\ContactUsMail;
use App\Mail\ContactUsAutoReplyMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactUsController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        // Simpan ke database
        $contact = ContactUs::create([
            ...$data,
            'ip_address' => $request->ip(),
        ]);

        // ✅ LOG: data berhasil masuk sistem
        Log::info('Contact message received', [
            'contact_id' => $contact->id,
            'email' => $contact->email,
            'ip' => $request->ip(),
        ]);

        // Kirim email (fail-safe)
        try {
            // Email ke admin
            Mail::to(config('mail.admin_address'))
                ->send(new ContactUsMail($contact));

            // Auto-reply ke user
            Mail::to($contact->email)
                ->send(new ContactUsAutoReplyMail($contact));

        } catch (\Throwable $e) {
            // ❌ LOG kalau email gagal
            Log::error('Contact email failed', [
                'error' => $e->getMessage(),
                'contact_id' => $contact->id,
                'email' => $contact->email,
            ]);
        }

        // ✅ WAJIB ADA RETURN RESPONSE
        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
        ]);
    }
}
