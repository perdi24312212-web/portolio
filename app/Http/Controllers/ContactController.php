<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function sendApi(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:100'],
            'email_pengirim' => ['required', 'email', 'max:150'],
            'subjek' => ['nullable', 'string', 'max:150'],
            'isi_pesan' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Message::create([
            'sender_name' => $data['nama_pengirim'],
            'sender_email' => $data['email_pengirim'],
            'subject' => $data['subjek'] ?: 'Pesan baru',
            'body' => $data['isi_pesan'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan berhasil dikirim.',
            'data' => null,
        ], 201);
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['prohibited'], // honeypot anti-spam
        ]);

        $body = "Dari: {$data['name']} <{$data['email']}>\n"
            ."Subjek: ".($data['subject'] ?? '-')."\n\n"
            .$data['message'];

        try {
            Message::create([
                'sender_name' => $data['name'],
                'sender_email' => $data['email'],
                'subject' => $data['subject'] ?: 'Pesan baru',
                'body' => $data['message'],
            ]);
        } catch (\Throwable $e) {
            Log::error('Pesan kontak gagal disimpan.', [
                'email' => $data['email'],
                'error' => $e->getMessage(),
            ]);

            return redirect()->to(route('home').'#contact')
                ->withInput()
                ->with('error', 'Pesan belum dapat disimpan. Silakan coba lagi atau hubungi saya melalui WhatsApp.');
        }

        $mailDelivered = true;

        try {
            Mail::raw($body, function ($mail) use ($data) {
                $mail->to(config('portfolio.email'))
                    ->replyTo($data['email'], $data['name'])
                    ->subject('[Portofolio] '.($data['subject'] ?: 'Pesan baru'));
            });
        } catch (\Throwable $e) {
            $mailDelivered = false;
            Log::warning('Pesan kontak tersimpan, tetapi email gagal dikirim.', [
                'email' => $data['email'],
                'error' => $e->getMessage(),
            ]);
        }

        $status = $mailDelivered
            ? 'Terima kasih! Pesan Anda sudah terkirim dan tersimpan.'
            : 'Pesan Anda sudah tersimpan. Email pemberitahuan belum dapat dikirim.';

        return redirect()->to(route('home').'#contact')
            ->with('status', $status);
    }
}
