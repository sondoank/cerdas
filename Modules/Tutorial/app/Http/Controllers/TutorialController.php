<?php

namespace Modules\Tutorial\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Tutorial\Models\Tutorial;

class TutorialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return view('tutorial::index');
        $role_id = Auth::user()->role_id;
        $tutorials = Tutorial::get();
        return Inertia::render('Tutorial::Index', [
            'role_id' => $role_id,
            'tutorials' => $tutorials
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $tutorial = Tutorial::where('id', $request->id)->first();
        return Inertia::render(
            'Tutorial::Create',
            [
                'tutorial' => $tutorial
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $url = $request->url;
        $link = null;

        // Ekstrak ID Video YouTube dari berbagai format (youtu.be, youtube.com/watch?v=..., youtube.com/embed/...)
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            $link = $match[1];
        } else {
            // Fallback aman jika formatnya tidak lazim
            $parsedUrl = parse_url($url);
            if (isset($parsedUrl['query'])) {
                parse_str($parsedUrl['query'], $queryParams);
                $link = $queryParams['v'] ?? null;
            }
        }

        // dd($link);  // Output: sYtw5sQRGZM

        // dd($request->all());
        Tutorial::updateOrCreate(
            ['id' => $request->id],
            [
                'judul'     => $request->judul,
                'url'       => $request->url,
                'link'      => $link,
                'page_path' => $request->page_path
            ]
        );
        return redirect()->route('tutorial');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('tutorial::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('tutorial::edit');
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
    public function delete(Request $request)
    {
        Tutorial::where('id', $request->id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus', 'status' => 200]);
    }
}
