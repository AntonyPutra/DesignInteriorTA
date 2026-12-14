<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ConsultationController extends Controller
{
    public function create()
    {
        return view('public.consultation.create');
    }

    public function store(Request $request)
    {
        // Support both modal quick-consult ('phone', 'subject', 'service_type', 'project_description') and full consultation form
        $whatsappNumber = $request->input('whatsapp') ?? $request->input('phone');
        $request->merge([
            'whatsapp'         => $whatsappNumber,
            'project_location' => $request->input('project_location') ?? 'Jakarta / Jabodetabek',
            'project_type'     => $request->input('project_type') ?? $request->input('subject') ?? $request->input('service_type') ?? 'Interior Design',
            'room_type'        => $request->input('room_type') ?? 'General Interior',
            'area_size'        => $request->input('area_size') ?? 1,
            'message'          => $request->input('message') ?? $request->input('project_description'),
        ]);

        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'whatsapp'         => 'required|string|max:20',
            'email'            => 'nullable|email|max:255',
            'project_location' => 'nullable|string|max:255',
            'project_type'     => 'nullable|string|max:100',
            'room_type'        => 'nullable|string|max:100',
            'area_size'        => 'nullable|numeric|min:1',
            'estimated_budget' => 'nullable|string|max:100',
            'design_style'     => 'nullable|string|max:100',
            'message'          => 'nullable|string|max:2000',
            'reference_file'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'name.required'             => 'Nama lengkap wajib diisi.',
            'whatsapp.required'         => 'Nomor WhatsApp / HP wajib diisi.',
            'email.email'               => 'Format email tidak valid.',
            'reference_file.mimes'      => 'File referensi harus berformat JPG, PNG, atau PDF.',
            'reference_file.max'        => 'Ukuran file tidak boleh lebih dari 5MB.',
        ]);

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('reference_file')) {
            $filePath = $request->file('reference_file')->store('consultations/references', 'public');
        }

        $consultation = Consultation::create([
            'name'             => $validated['name'],
            'whatsapp'         => $validated['whatsapp'],
            'email'            => $validated['email'] ?? null,
            'project_location' => $validated['project_location'] ?? 'Jakarta / Jabodetabek',
            'project_type'     => $validated['project_type'] ?? 'Interior Design',
            'room_type'        => $validated['room_type'] ?? 'General Interior',
            'area_size'        => $validated['area_size'] ?? 1,
            'estimated_budget' => $validated['estimated_budget'] ?? null,
            'design_style'     => $validated['design_style'] ?? null,
            'message'          => $validated['message'] ?? null,
            'reference_file'   => $filePath,
            'status'           => 'pending',
        ]);

        $adminWa         = $this->resolveAdminWhatsApp();
        $waMessage       = $this->buildWhatsAppMessage($consultation);
        $whatsappLink    = 'https://wa.me/' . $adminWa . '?text=' . rawurlencode($waMessage);
        $waSentViaApi    = $this->sendWhatsAppGateway($adminWa, $waMessage);

        $message = "Terima kasih! Form konsultasi berhasil dikirim. Nomor Referensi Tiket Anda: #{$consultation->ticket_code}. Tim kami akan menghubungi Anda segera.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'            => true,
                'ticket_code'        => $consultation->ticket_code,
                'message'            => $message,
                'whatsapp_link'      => $whatsappLink,
                'whatsapp_sent_auto' => $waSentViaApi,
            ]);
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('whatsapp_link', $whatsappLink)
            ->with('whatsapp_sent_auto', $waSentViaApi);
    }

    /**
     * Ambil nomor WhatsApp admin dari CompanyProfile dalam format 62xxx.
     */
    private function resolveAdminWhatsApp(): string
    {
        try {
            $raw = CompanyProfile::getInstance()->whatsapp ?? '';
        } catch (\Throwable $e) {
            $raw = '';
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (empty($digits)) {
            return '6282213641995';
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Susun pesan WhatsApp terformat lengkap untuk tim admin.
     */
    private function buildWhatsAppMessage(Consultation $consultation): string
    {
        $lines = [
            '*KONSULTASI PROYEK BARU - PRATAMA DESIGN STUDIO*',
            '━━━━━━━━━━━━━━━━━━━━━━',
            "*Kode Tiket:* #{$consultation->ticket_code}",
            "*Nama Klien:* {$consultation->name}",
            "*No. WhatsApp:* {$consultation->whatsapp}",
        ];

        if (!empty($consultation->email)) {
            $lines[] = "*Email:* {$consultation->email}";
        }

        $lines[] = "*Lokasi Proyek:* {$consultation->project_location}";
        $lines[] = "*Jenis Proyek:* {$consultation->project_type}";
        $lines[] = "*Ruangan:* {$consultation->room_type}";
        $lines[] = "*Perkiraan Luas:* {$consultation->area_size} m2";

        if (!empty($consultation->estimated_budget)) {
            $lines[] = "*Estimasi Budget:* {$consultation->estimated_budget}";
        }
        if (!empty($consultation->design_style)) {
            $lines[] = "*Gaya Desain:* {$consultation->design_style}";
        }
        if (!empty($consultation->message)) {
            $lines[] = '';
            $lines[] = '*Catatan / Kebutuhan:*';
            $lines[] = $consultation->message;
        }
        if (!empty($consultation->reference_file)) {
            $lines[] = '';
            $lines[] = '*Berkas Referensi:* ' . url(Storage::url($consultation->reference_file));
        }

        $lines[] = '━━━━━━━━━━━━━━━━━━━━━━';
        $lines[] = 'Mohon segera ditindaklanjuti. Terima kasih!';

        return implode("\n", $lines);
    }

    /**
     * Kirim pesan otomatis ke WhatsApp Gateway (Fonnte / compatible) jika token dikonfigurasi.
     */
    private function sendWhatsAppGateway(string $target, string $message): bool
    {
        $token    = config('services.whatsapp.token');
        $endpoint = config('services.whatsapp.endpoint');

        if (empty($token) || empty($endpoint)) {
            return false;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post($endpoint, [
                    'target'  => $target,
                    'message' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('WhatsApp gateway notification failed: ' . $e->getMessage());
            return false;
        }
    }
}
