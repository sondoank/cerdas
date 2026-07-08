<?php

namespace Modules\Label\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Modules\Label\Models\ContactCategory;

class LabelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ContactCategory::all();
        // dd($categories);
        //return view('label::index');
        return Inertia::render(
            'Label::Index',
            ['categories' => $categories]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function form(Request $request)
    {
        $label = ContactCategory::where('id', $request->id)->first();

        return Inertia::render('Label::Form', [
            'label' => $label
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        ContactCategory::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'user_id' => $user_id
            ]
        );

        return redirect()->route('label.index');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        ContactCategory::where('id', $request->id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus', 'status' => 200]);
    }

    public function change(Request $request)
    {

        $contact = Contact::where('phone', $request->phone)->first();
        $contact->update(['category' => $request->category]);
        return response()->json(['message' => $contact, 'status' => 200]);
    }

    public function edit(Request $request)
    {
        $contact = Contact::where('phone', $request->phone)->first();
        $provinsi = DB::table('provinsis')->select('id', 'name')->get();
        $kabupaten = DB::table('kabupatens')->select('id', 'province_id', 'full_name')->get();
        $kecamatan = DB::table('kecamatans')->select('id', 'regency_id', 'name')->get();
        $category = Contact::select('category')->distinct()->get();

        return Inertia::render('Whatsapp::ContactEdit', [
            'contact' => $contact,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
            'kecamatan' => $kecamatan,
            'category' => $category
        ]);
    }
}
