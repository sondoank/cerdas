<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TrainingZoomController extends Controller
{
    /**
     * Halaman publik training zoom (bisa diakses semua orang).
     */
    public function show()
    {
        $training = TrainingSession::active()
            ->orderBy('scheduled_at', 'asc')
            ->first();

        return view('training-zoom.public', compact('training'));
    }

    /**
     * Verifikasi apakah pengunjung adalah pengguna AIWhat aktif.
     * POST /training-zoom/verify
     */
    public function verify(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string|max:200',
        ]);

        $identifier = trim($request->input('identifier'));

        // Bersihkan nomor HP (hapus spasi, tanda +, strip)
        $cleanPhone = preg_replace('/[\s\-\+\(\)]/', '', $identifier);

        // Normalisasi: 08xx → 628xx, 628xx tetap
        if (str_starts_with($cleanPhone, '08')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        // Cari user berdasarkan email ATAU phone
        $user = User::where(function ($q) use ($identifier, $cleanPhone) {
            $q->where('email', $identifier)
              ->orWhere('phone', $identifier)
              ->orWhere('phone', $cleanPhone)
              ->orWhere('phone', 'LIKE', '%' . substr($cleanPhone, -9)); // last 9 digits
        })->first();

        if (!$user) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Email atau nomor HP tidak ditemukan. Pastikan kamu sudah mendaftar di AIWhat.',
                'register_url' => route('register'),
            ], 200);
        }

        // Cek apakah akun masih aktif
        $isActive = $user->exp_date && Carbon::parse($user->exp_date)->isFuture();

        if (!$isActive) {
            $expFormatted = $user->exp_date
                ? Carbon::parse($user->exp_date)->locale('id')->isoFormat('D MMMM YYYY')
                : 'tidak diketahui';

            return response()->json([
                'status' => 'expired',
                'message' => "Akun AIWhat kamu sudah tidak aktif (kedaluwarsa: {$expFormatted}). Perpanjang berlangganan untuk mengikuti training.",
                'register_url' => route('register.path'),
            ], 200);
        }

        // User aktif → ambil training yang sedang berlaku
        $training = TrainingSession::active()->orderBy('scheduled_at', 'asc')->first();

        if (!$training) {
            return response()->json([
                'status' => 'no_training',
                'message' => 'Belum ada training yang dijadwalkan saat ini. Pantau terus ya!',
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Selamat! Kamu berhasil terverifikasi sebagai pengguna AIWhat aktif.',
            'user_name' => $user->name ?? $user->panggilan ?? 'Pengguna',
            'exp_date' => Carbon::parse($user->exp_date)->locale('id')->isoFormat('D MMMM YYYY'),
            'training' => [
                'title' => $training->title,
                'zoom_link' => $training->zoom_link,
                'zoom_meeting_id' => $training->zoom_meeting_id,
                'zoom_password' => $training->zoom_password,
                'scheduled_at' => $training->formatted_scheduled_at,
                'host_name' => $training->host_name,
            ],
        ]);
    }

    /**
     * Admin panel untuk kelola training sessions (harus login).
     */
    public function adminIndex()
    {
        $sessions = TrainingSession::orderBy('scheduled_at', 'desc')->get();

        return Inertia::render('TrainingZoom/Admin', [
            'sessions' => $sessions,
        ]);
    }

    /**
     * Simpan training session baru.
     */
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'zoom_link' => 'required|url|max:500',
            'zoom_meeting_id' => 'nullable|string|max:50',
            'zoom_password' => 'nullable|string|max:50',
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'nullable|integer|min:15|max:480',
            'host_name' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        TrainingSession::create($validated);

        return back()->with('success', 'Training berhasil ditambahkan!');
    }

    /**
     * Update training session.
     */
    public function adminUpdate(Request $request, $id)
    {
        $training = TrainingSession::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'zoom_link' => 'required|url|max:500',
            'zoom_meeting_id' => 'nullable|string|max:50',
            'zoom_password' => 'nullable|string|max:50',
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'nullable|integer|min:15|max:480',
            'host_name' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $training->update($validated);

        return back()->with('success', 'Training berhasil diperbarui!');
    }

    /**
     * Hapus training session.
     */
    public function adminDestroy($id)
    {
        TrainingSession::findOrFail($id)->delete();

        return back()->with('success', 'Training berhasil dihapus!');
    }

    /**
     * Toggle status aktif.
     */
    public function adminToggle($id)
    {
        $training = TrainingSession::findOrFail($id);
        $training->update(['is_active' => !$training->is_active]);

        return back()->with('success', $training->is_active ? 'Training diaktifkan.' : 'Training dinonaktifkan.');
    }
}
