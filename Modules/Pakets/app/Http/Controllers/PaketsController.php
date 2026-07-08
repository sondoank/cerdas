<?php

namespace Modules\Pakets\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Pakets\Models\Paket;

class PaketsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pakets = Paket::get();
        return Inertia::render('Pakets::Index', [
            'pakets' => $pakets
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Pakets::Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        Paket::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
                'name' => $request->name,
                'perbulan' => $request->perbulan,
                'persemester' => $request->persemester,
                'pertahun' => $request->pertahun,
                'description' => $request->description,
                'komisi' => $request->komisi,
                'komisi_6' => $request->komisi_6,
                'komisi_12' => $request->komisi_12,
            ]
        );

        return redirect()->route('paket.index');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pakets::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $paket = Paket::find($request->id);
        // dd($request->all());
        return Inertia::render('Pakets::Edit', [
            'paket' => $paket
        ]);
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
    public function destroy(Request $request)
    {
        // return response()->json($request->all());
        Paket::destroy($request->id);
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
