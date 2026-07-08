<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Finance\Models\FinanceMapping;

class MappingController extends Controller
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
        $userId = auth()->id();
        $mappings = [
            ['module' => 'pos', 'event' => 'sale_cash', 'account_id' => $request->pos_cash_account],
            ['module' => 'pos', 'event' => 'sale_revenue', 'account_id' => $request->pos_revenue_account],
            ['module' => 'hr', 'event' => 'payroll_expense', 'account_id' => $request->hr_expense_account],
            ['module' => 'hr', 'event' => 'payroll_cash', 'account_id' => $request->hr_cash_account],
        ];

        foreach ($mappings as $map) {
            if (!empty($map['account_id'])) {
                FinanceMapping::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'module_name' => $map['module'],
                        'event_name' => $map['event'],
                    ],
                    ['account_id' => $map['account_id']]
                );
            } else {
                // If empty, delete existing mapping
                FinanceMapping::where('user_id', $userId)
                    ->where('module_name', $map['module'])
                    ->where('event_name', $map['event'])
                    ->delete();
            }
        }

        return redirect()->back();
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
