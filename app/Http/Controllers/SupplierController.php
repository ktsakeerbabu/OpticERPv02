<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(25);
        $accounting = app(\App\Services\PartyAccountingService::class);
        $suppliers->getCollection()->each(fn ($supplier) => $accounting->syncSupplier($supplier));
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:suppliers,code'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        if (empty($validated['code'])) {
            $lastId = Supplier::max('id') ?? 0;
            $validated['code'] = 'SUPP-' . str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);
        }

        Supplier::create($validated);
        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function show(string $id) { return redirect()->route('suppliers.index'); }
    public function edit(string $id) { return redirect()->route('suppliers.index'); }
    public function update(Request $request, string $id) { return redirect()->route('suppliers.index'); }
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        
        // Check if supplier has purchases before deleting
        if ($supplier->purchases()->exists()) {
            return redirect()->route('suppliers.index')->with('error', 'Cannot delete supplier because it has associated purchases.');
        }

        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
