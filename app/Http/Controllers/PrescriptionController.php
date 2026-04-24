<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Customer;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with('customer')->latest('prescribed_at')->paginate(25);
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        return view('prescriptions.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'prescribed_at' => ['required', 'date'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'pd' => ['nullable', 'string', 'max:50'],
            'lens_recommendation' => ['nullable', 'string', 'max:255'],
            'od_sphere' => ['nullable', 'string', 'max:50'],
            'od_cylinder' => ['nullable', 'string', 'max:50'],
            'od_axis' => ['nullable', 'string', 'max:50'],
            'od_add' => ['nullable', 'string', 'max:50'],
            'os_sphere' => ['nullable', 'string', 'max:50'],
            'os_cylinder' => ['nullable', 'string', 'max:50'],
            'os_axis' => ['nullable', 'string', 'max:50'],
            'os_add' => ['nullable', 'string', 'max:50'],
            'remarks' => ['nullable', 'string'],
        ]);
        $prescription = Prescription::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'prescription' => $prescription,
            ]);
        }

        return redirect()->route('prescriptions.index')->with('success', 'Prescription saved successfully.');
    }

    public function print(Prescription $prescription)
    {
        return view('prescriptions.print', compact('prescription'));
    }

    public function history(Request $request)
    {
        $customerId = $request->get('customer_id');
        if (!$customerId) return '';

        $history = Prescription::where('customer_id', $customerId)
            ->orderBy('prescribed_at', 'desc')
            ->get();

        return view('prescriptions.history-list', compact('history'));
    }

    public function show(string $id) { return redirect()->route('prescriptions.index'); }
    public function edit(string $id) { return redirect()->route('prescriptions.index'); }
    public function update(Request $request, string $id) { return redirect()->route('prescriptions.index'); }
    public function destroy(string $id) { return redirect()->route('prescriptions.index'); }
}
