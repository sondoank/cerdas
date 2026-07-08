<?php

namespace Modules\Whatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AdminPortalController extends Controller
{
    /**
     * Display a listing of all portal clients (Role Client).
     */
    public function clientList(Request $request)
    {
        $search = $request->get('search', '');
        $perPage = $request->get('per_page', 10);

        // Filter specifically for role_id = 3 (Client Portal)
        $query = User::where('role_id', 3) 
            ->orderBy('created_at', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('produk', 'like', "%{$search}%");
            });
        }

        $clients = $query->paginate($perPage)->withQueryString();

        return Inertia::render('Whatsapp::Admin/ClientList', [
            'clients' => $clients,
            'filters' => [
                'search' => $search,
                'per_page' => $perPage
            ]
        ]);
    }

    /**
     * Toggle OTP feature for a client.
     */
    public function toggleOtpStatus(Request $request, User $user)
    {
        $user->is_otp_active = !$user->is_otp_active;
        $user->save();

        return redirect()->back()->with('success', 'Status layanan OTP berhasil diperbarui.');
    }

    /**
     * Display portal statistics.
     */
    public function stats()
    {
        $totalClients = User::where('role_id', 3)->count();
        $activeClients = User::where('role_id', 3)->whereDate('exp_date', '>=', now())->count();
        $trialClients = User::where('role_id', 3)->where('produk', 'Trial')->count();
        $premiumClients = User::where('role_id', 3)->whereIn('produk', ['Personal', 'Office', 'Corporate'])->count();

        // Count total messages sent across all user tables (simplified)
        // In a real scenario, you'd aggregate this from a central log or specific tables
        $totalMessagesSent = 0; 
        
        return Inertia::render('Whatsapp::Admin/PortalStats', [
            'stats' => [
                'total_clients' => $totalClients,
                'active_clients' => $activeClients,
                'trial_clients' => $trialClients,
                'premium_clients' => $premiumClients,
                'total_messages' => $totalMessagesSent
            ]
        ]);
    }
}
