<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Finance\Models\FinanceAccount;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return view('finance::index');
        return Inertia::render('Finance::Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense'
        ]);

        $validated['user_id'] = auth()->id();
        FinanceAccount::create($validated);

        return redirect()->back()->with('success', __('Akun berhasil ditambahkan.'));
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $account = FinanceAccount::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense'
        ]);

        $account->update($validated);

        return redirect()->back()->with('success', __('Akun berhasil diperbarui.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $account = FinanceAccount::where('user_id', auth()->id())->findOrFail($id);
        
        // Prevent deleting if there are transactions
        if ($account->transactions()->count() > 0) {
            return redirect()->back()->with('error', __('Tidak dapat menghapus akun karena sudah ada transaksi.'));
        }

        $account->delete();

        return redirect()->back()->with('success', __('Akun berhasil dihapus.'));
    }
}
