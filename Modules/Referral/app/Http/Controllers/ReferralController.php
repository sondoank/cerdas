<?php

namespace Modules\Referral\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Komisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Order\Models\Order;
use Modules\Pakets\Models\Paket;

class ReferralController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Check if user exists and has kode_referral
        if (!$user || !isset($user->kode_referral)) {
            return Inertia::render('Referral::NonRef');
        }
        
        $ref = $user->kode_referral;
        
        // Additional check if kode_referral is empty
        if (!$ref) {
            return Inertia::render('Referral::NonRef');
        }

        if ($user->role_id  == 1) {
            $referrals = Komisi::with('pengundang')->with('produk')->with('order')->get();
            $memberPro = Order::where('referral', $ref)->count();
        } else {
            $referrals = Komisi::where('user_id', $user->id)->with('pengundang')->with('produk')->with('order')->get();
        }
        $memberPro = Order::where('referral', $ref)->where('paket', 'Pro')->count();
        $memberTrial = Order::where('referral', $ref)->where('paket', 'Trial')->count();
        $komisiPending = Komisi::where('user_id', $user->id)->where('status', 0)->sum('nominal');
        $komisiSuccess = Komisi::where('user_id', $user->id)->where('status', 1)->sum('nominal');
        $komisiTotal = Komisi::where('user_id', $user->id)->sum('nominal');
        $role_id = $user->role_id;
        // dd($referrals);
        //return view('referral::index');
        return Inertia::render(
            'Referral::Index',
            [
                'referrals' => $referrals,
                'role_id' => $role_id,
                'memberPro' => $memberPro,
                'memberTrial' => $memberTrial,
                'komisiPending' => $komisiPending,
                'komisiSuccess' => $komisiSuccess,
                'komisiTotal' => $komisiTotal,
                'refCode' => $ref
            ]
        );
    }

    public function approve($id)
    {

        $komisi = Komisi::find($id);
        $komisi->status = 1;
        $komisi->save();

        return response()->json(['message' => 'Komisi berhasil di approve', 'status' => 200]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('referral::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('referral::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('referral::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
