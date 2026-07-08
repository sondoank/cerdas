<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Contact;
use App\Models\Komisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Produk\Models\Produk;
use Modules\SettingAi\Models\SettingAi;
use Modules\Order\Models\Order;
use Carbon\Carbon;

class CrmController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role_id == 1) {
            $deviceCount    = Device::count();
            $userCount      = User::count();
            $settingAiCount = SettingAi::count();
            $productCount   = Produk::count();
            $devices        = Device::all();
            $aiSettings     = SettingAi::all();
        } else {
            $deviceCount    = Device::where('user_id', $user->id)->count();
            $userCount      = User::where('role_id', 2)->count();
            $settingAiCount = SettingAi::where('user_id', $user->id)->count();
            $productCount   = Produk::where('user_id', $user->id)->count();
            $devices        = Device::where('user_id', $user->id)->get();
            $aiSettings     = SettingAi::where('user_id', $user->id)->get();
        }

        $referrals     = Order::with('package')->whereNotNull('referral')->where('referral', $user->kode_referral)->get();
        $referralCount = $referrals->count();
        $totalNominal  = Komisi::where('user_id', $user->id)->sum('nominal');
        $totalKomisi   = 'Rp ' . number_format($totalNominal, 0, ',', '.');
        $exp           = Carbon::parse($user->exp_date)->format('d-m-Y');

        // Tambahan data statistik khusus untuk CRM multi-bahasa
        $contactsTable = 'zu' . $user->id . '_contacts';
        $totalContacts = \Illuminate\Support\Facades\Schema::hasTable($contactsTable) 
            ? \Illuminate\Support\Facades\DB::table($contactsTable)->count() 
            : 0;

        $totalBlast = Antrian::where('user_id', $user->id)->count();

        // Calculate AI Efficiency
        $responsesTable = 'zu' . $user->id . '_responses';
        $aiEfficiency = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable($responsesTable)) {
            $totalOut = \Illuminate\Support\Facades\DB::table($responsesTable)->where('from_me', 'Y')->count();
            if ($totalOut > 0) {
                $aiOut = \Illuminate\Support\Facades\DB::table($responsesTable)->where('from_me', 'Y')->where('ai', 1)->count();
                $aiEfficiency = round(($aiOut / $totalOut) * 100, 1);
            }
        }

        return Inertia::render('Crm/Index', [
            'deviceCount'    => $deviceCount,
            'userCount'      => $userCount,
            'settingAiCount' => $settingAiCount,
            'productCount'   => $productCount,
            'devices'        => $devices,
            'aiSettings'     => $aiSettings,
            'referralCount'  => $referralCount,
            'totalKomisi'    => $totalKomisi,
            'exp'            => $exp,
            'totalContacts'  => $totalContacts,
            'totalBlast'     => $totalBlast,
            'aiEfficiency'   => $aiEfficiency,
        ]);
    }
}
