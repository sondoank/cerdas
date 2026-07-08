<?php

namespace Modules\Diskon\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Diskon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DiskonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $diskons = Diskon::get();
        //return view('diskon::index');
        return Inertia::render('Diskon::Index', [
            'diskons' => $diskons
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function form(request $request)
    {
        $diskon = Diskon::where('id', $request->id)->first();
        return Inertia::render('Diskon::Form', [
            'diskon' => $diskon
        ]);
    }
    public function create()
    {
        return view('diskon::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        Diskon::updateOrCreate(['id' => $request->id], $request->all());
        return redirect()->route('diskon.index');
    }

    public function delete(Request $request)
    {
        Diskon::where('id', $request->id)->delete();
        return response()->json(['status' => 200]);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('diskon::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('diskon::edit');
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
