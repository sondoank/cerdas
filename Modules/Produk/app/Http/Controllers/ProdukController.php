<?php

namespace Modules\Produk\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Produk\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = Produk::paginate(1000); // Misalnya SettingAi adalah model yang menyimpan data terkait
        //return view('produk::index');
        return Inertia::render('Produk::Index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $waTypes = [
            ['id' => 'official', 'title' => 'Official'],
            ['id' => 'unofficial', 'title' => 'Unofficial'],
        ];
        return Inertia::render('Produk::Create', [
            'users' => $users,
            'waTypes' => $waTypes,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Simpan data ke database
            // SettingAi::create([
            //     'name' => $validated['name'],
            //     'user_id' => $validated['user_id'],
            //     'device_id' => $validated['device_id'],
            //     'apikey' => $validated['apikey'],
            //     'prompt_ai' => $validated['prompt_ai'],
            //     'model_ai' => $validated['model_ai'],
            // ]);

            Produk::insert([
                'user_id'       => $request->user_id,
                'limitation'    => $request->limitation,
                'wa_type'       => $request->wa_type,
                'created_at'    => now(),
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('produk.index')
                ->with('success', 'Produk berhasil disimpan');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('produk.index')
                ->with('error', 'Gagal menyimpan Produk. ' . $e->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('produk::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $setting = Produk::findOrFail($id);

        $users = User::all();
        $waTypes = [
            ['id' => 'official', 'title' => 'Official'],
            ['id' => 'unofficial', 'title' => 'Unofficial'],
        ];

        return Inertia::render('Produk::Edit', [
            'setting' => $setting,
            'users' => $users,
            'waTypes' => $waTypes,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Update data
            Produk::where('id', $id)->update([
                'user_id'       => $request->user_id,
                'limitation'    => $request->limitation,
                'wa_type'       => $request->wa_type,
                'updated_at'    => now(),
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('produk.index')
                ->with('success', 'Produk berhasil diperbarui');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('produk.index')
                ->with('error', 'Gagal memperbarui Produk. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $settingAi = Produk::findOrFail($id);

        $settingAi->delete();

        return redirect()->route('produk.index');
    }
}
