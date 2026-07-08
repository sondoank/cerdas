<?php

namespace Modules\Website\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Website\Models\Website;

class WebsiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = Website::first();
        //return view('website::index');
        return Inertia::render('Website::Index', [
            'setting' => $setting
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('website::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        // validasi file image
        $request->validate([
            'image'     => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'image.image'       => 'File yang diupload harus berupa gambar',
            'image.mimes'       => 'File yang diupload harus berupa gambar dengan format jpeg, png, jpg, gif, svg',
            'image.max'         => 'Ukuran file yang diupload maksimal 2MB',
        ]);

        $data = Website::first();

        // upload image
        if ($request->file('favicon')) {
            $favicon = $request->file('favicon');
            $favicon->move(public_path('images/websites/'), now()->timestamp . '_favicon_' . $favicon->getClientOriginalName());
            $favicon_url = asset('images/websites/' . now()->timestamp . '_favicon_' . $favicon->getClientOriginalName());
        } else {
            $favicon_url = $data->favicon ?? null;
        }

        if ($request->file('lp_logo')) {
            $logo = $request->file('lp_logo');
            $logo->move(public_path('images/websites/'), now()->timestamp . '_logo_' . $logo->getClientOriginalName());
            $logo_url = asset('images/websites/' . now()->timestamp . '_logo_' . $logo->getClientOriginalName());
        } else {
            $logo_url = $data->lp_logo ?? null;
        }

        // insert or update data
        $website = Website::where('id', 1)->update([
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'favicon'           => $favicon_url,
            'lp_artikel'        => $request->lp_artikel,
            'lp_logo'           => $logo_url,
            'lp_kontak'         => $request->lp_kontak,
            'updated_at'        => now(),
        ]);
        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('website::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('website::edit');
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
