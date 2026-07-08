<?php

namespace Modules\Procurement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Procurement\Models\Supplier;
use Illuminate\Support\Facades\Hash;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        $provinces = \App\Models\Provinsi::with('kabupatens')->orderBy('name', 'asc')->get();
        return Inertia::render('Procurement::Suppliers/Index', [
            'suppliers' => $suppliers,
            'provinces' => $provinces
        ]);
    }

    public function create() {}

    private function validationRules(): array
    {
        return [
            'name'                => 'required|string|max:255',
            'contact_person'      => 'nullable|string|max:255',
            'contact_position'    => 'nullable|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:50',
            'phone_secondary'     => 'nullable|string|max:50',
            'whatsapp'            => 'nullable|string|max:50',
            'website'             => 'nullable|url|max:255',
            'supplier_type'       => 'nullable|string|max:100',
            'npwp'                => 'nullable|string|max:50',
            'nib_siup'            => 'nullable|string|max:100',
            'address'             => 'nullable|string',
            'city'                => 'nullable|string|max:100',
            'province'            => 'nullable|string|max:100',
            'postal_code'         => 'nullable|string|max:10',
            'country'             => 'nullable|string|max:100',
            'bank_name'           => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name'   => 'nullable|string|max:255',
            'payment_terms'       => 'nullable|string|max:50',
            'credit_limit'        => 'nullable|numeric|min:0',
            'rating'              => 'nullable|integer|min:0|max:5',
            'product_categories'  => 'nullable|array',
            'partnership_since'   => 'nullable|date',
            'internal_notes'      => 'nullable|string',
            'status'              => 'boolean',
            'npwp_file'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'siup_file'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    private function handleFileUpload(Request $request, $key, $existingPath = null)
    {
        if ($request->hasFile($key)) {
            $file = $request->file($key);
            $fileName = time() . '_' . $key . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/procurement'), $fileName);
            return '/uploads/procurement/' . $fileName;
        }
        return $existingPath;
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        
        if ($request->hasFile('npwp_file')) {
            $validated['npwp_file'] = $this->handleFileUpload($request, 'npwp_file');
        }
        if ($request->hasFile('siup_file')) {
            $validated['siup_file'] = $this->handleFileUpload($request, 'siup_file');
        }

        Supplier::create($validated);
        return redirect()->back()->with('success', 'Supplier berhasil ditambahkan');
    }

    public function show($id)
    {
        \Illuminate\Support\Facades\Log::info('SupplierController::show called', ['id' => $id]);
        $supplier = Supplier::findOrFail($id);
        \Illuminate\Support\Facades\Log::info('Supplier found', ['name' => $supplier->name]);
        return Inertia::render('Procurement::Suppliers/Show', [
            'supplier' => $supplier,
        ]);
    }
    public function edit($id) {}

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $validated = $request->validate($this->validationRules());
        
        if ($request->hasFile('npwp_file')) {
            $validated['npwp_file'] = $this->handleFileUpload($request, 'npwp_file', $supplier->npwp_file);
        }
        if ($request->hasFile('siup_file')) {
            $validated['siup_file'] = $this->handleFileUpload($request, 'siup_file', $supplier->siup_file);
        }

        $supplier->update($validated);
        return redirect()->back()->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return redirect()->back()->withErrors(['password' => 'Password salah. Penghapusan dibatalkan.']);
        }

        Supplier::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Supplier berhasil dihapus');
    }
}
