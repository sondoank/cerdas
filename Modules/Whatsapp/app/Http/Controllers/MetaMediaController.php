<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\MetaMedia;
use Inertia\Inertia;

class MetaMediaController extends Controller
{
    /**
     * Display a listing of official media assets.
     */
    public function index()
    {
        $media = MetaMedia::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Whatsapp::MetaMediaIndex', [
            'media' => $media
        ]);
    }

    /**
     * Upload media to Meta Cloud API
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:64000', // Max 64MB based on Meta limits for video, lower for images
        ]);

        try {
            // 1. Get official device credentials
            $device = Device::where('user_id', Auth::id())
                ->where('provider', 'official')
                ->whereNotNull('meta_phone_number_id')
                ->whereNotNull('meta_access_token')
                ->first();

            if (!$device) {
                return redirect()->back()->with('error', 'Silakan hubungkan device Official Meta terlebih dahulu untuk mengunggah media.');
            }

            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $size = $file->getSize();

            // Determine file type category
            $fileType = 'document';
            if (str_contains($mimeType, 'image')) $fileType = 'image';
            elseif (str_contains($mimeType, 'video')) $fileType = 'video';
            elseif (str_contains($mimeType, 'audio')) $fileType = 'audio';

            // 2. Upload to Meta
            // Note: Meta expects multipart/form-data
            $response = Http::withToken($device->meta_access_token)
                ->attach('file', file_get_contents($file->path()), $fileName)
                ->post("https://graph.facebook.com/v21.0/{$device->meta_phone_number_id}/media", [
                    'messaging_product' => 'whatsapp'
                ]);

            if (!$response->successful()) {
                Log::error("Meta Media Upload Error: " . $response->body());
                return redirect()->back()->with('error', 'Gagal mengunggah ke Meta: ' . ($response->json()['error']['message'] ?? 'Unknown Error'));
            }

            $metaMediaId = $response->json()['id'];

            // 3. Save locally (optional, but good for library preview if stored)
            $path = $file->store('public/wom/media');
            $publicPath = Storage::url($path);

            // 4. Save to database
            MetaMedia::create([
                'user_id'       => Auth::id(),
                'meta_media_id' => $metaMediaId,
                'file_name'     => $fileName,
                'file_type'     => $fileType,
                'mime_type'     => $mimeType,
                'size'          => $size,
                'path'          => $publicPath,
            ]);

            return redirect()->back()->with('success', 'Media berhasil diunggah dan didaftarkan ke Meta.');
        } catch (\Exception $e) {
            Log::error("Meta Media Upload Exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat proses unggah.');
        }
    }

    /**
     * Delete media from local and Meta (Meta doesn't have a direct delete API for media per item usually, just expires after 30 days)
     */
    public function destroy($id)
    {
        $media = MetaMedia::where('user_id', Auth::id())->findOrFail($id);
        
        // Remove local file
        if ($media->path) {
            $localPath = str_replace('/storage/', 'public/', $media->path);
            Storage::delete($localPath);
        }

        $media->delete();

        return redirect()->back()->with('success', 'Media dihapus dari pustaka lokal.');
    }
}
