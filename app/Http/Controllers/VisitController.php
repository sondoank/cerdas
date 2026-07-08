<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use App\Models\VisitPhoto;
use App\Models\UserPlace;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VisitController extends Controller
{
    public function getVisitDetails($user_place_id)
    {
        $user = Auth::user();
        $visit = Visit::with('photos')
            ->where('user_place_id', $user_place_id)
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'visit' => $visit
        ]);
    }

    public function checkInVisit(Request $request)
    {
        $request->validate([
            'user_place_id' => 'required|exists:user_places,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $user = Auth::user();

        // Check if there's already an active visit
        $activeVisit = Visit::where('user_place_id', $request->user_place_id)
            ->where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if ($activeVisit) {
            return response()->json(['success' => true, 'visit' => $activeVisit]);
        }

        $visit = Visit::create([
            'user_place_id' => $request->user_place_id,
            'user_id' => $user->id,
            'status' => 'in_progress',
            'check_in_lat' => $request->latitude,
            'check_in_lng' => $request->longitude,
            'check_in_at' => now(),
        ]);

        return response()->json(['success' => true, 'visit' => $visit->load('photos')]);
    }

    public function updateVisit(Request $request, $id)
    {
        $request->validate([
            'pic_name' => 'nullable|string|max:255',
            'pic_position' => 'nullable|string|max:255',
            'pic_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'lead_temperature' => 'nullable|string|in:hot,warm,cold',
            'next_follow_up_date' => 'nullable|date',
            'status' => 'nullable|string|in:in_progress,completed,pending,cancelled'
        ]);

        $visit = Visit::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $visit->update($request->only([
            'pic_name', 'pic_position', 'pic_phone', 'notes', 'lead_temperature', 'next_follow_up_date', 'status'
        ]));

        return response()->json(['success' => true, 'visit' => $visit->load('photos')]);
    }

    public function uploadVisitPhoto(Request $request, $id)
    {
        $request->validate([
            'photo' => 'required|image|max:5120', // max 5MB
            'caption' => 'nullable|string|max:255'
        ]);

        $visit = Visit::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $path = $request->file('photo')->store('visit_photos', 'public');

        $photo = VisitPhoto::create([
            'visit_id' => $visit->id,
            'photo_path' => $path,
            'caption' => $request->caption
        ]);

        return response()->json(['success' => true, 'photo' => $photo]);
    }

    public function checkOutVisit(Request $request, $id)
    {
        $request->validate([
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $visit = Visit::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $visit->update([
            'status' => 'completed',
            'check_out_lat' => $request->latitude,
            'check_out_lng' => $request->longitude,
            'check_out_at' => now(),
        ]);

        return response()->json(['success' => true, 'visit' => $visit->load('photos')]);
    }
}
