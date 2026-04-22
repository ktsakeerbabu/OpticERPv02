<?php

namespace App\Http\Controllers;

use App\Models\LabJob;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Http\Request;

class LabJobController extends Controller
{
    public function index()
    {
        $this->syncPendingOrdersToLabJobs();
        $jobs = LabJob::with(['branch', 'customer', 'technician'])->latest()->paginate(25);
        return view('lab-jobs.index', compact('jobs'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $technicians = Employee::where('is_active', true)->orderBy('name')->get();
        return view('lab-jobs.create', compact('branches', 'customers', 'technicians'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'technician_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', 'in:received,in_lab,lens_cutting,assembly,quality_check,ready,delivered'],
            'received_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'frame_type' => ['nullable', 'string', 'max:100'],
            'lens_type' => ['nullable', 'string', 'max:100'],
            'instructions' => ['nullable', 'string'],
        ]);
        $last = LabJob::max('id') ?? 0;
        $validated['job_no'] = 'LAB-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
        $validated['received_date'] = $validated['received_date'] ?? now();
        LabJob::create($validated);
        return redirect()->route('lab-jobs.index')->with('success', 'Lab job created successfully.');
    }

    public function show(string $id) { return redirect()->route('lab-jobs.index'); }
    public function edit(string $id) { return redirect()->route('lab-jobs.index'); }
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:received,in_lab,lens_cutting,assembly,quality_check,ready,delivered'],
        ]);

        $job = LabJob::findOrFail($id);
        $job->status = $validated['status'];
        if ($validated['status'] === 'delivered') {
            $job->delivered_date = now();
        }
        $job->save();

        if ($job->sale_id) {
            \App\Models\Sale::where('id', $job->sale_id)->update([
                'job_status' => $job->status,
            ]);
        }

        return redirect()->route('lab-jobs.index')->with('success', 'Lab job status updated.');
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'job_ids' => ['required', 'array', 'min:1'],
            'job_ids.*' => ['required', 'exists:lab_jobs,id'],
            'status' => ['required', 'in:received,in_lab,lens_cutting,assembly,quality_check,ready,delivered'],
        ]);

        $jobs = LabJob::whereIn('id', $validated['job_ids'])->get();
        foreach ($jobs as $job) {
            $job->status = $validated['status'];
            if ($validated['status'] === 'delivered') {
                $job->delivered_date = now();
            }
            $job->save();

            if ($job->sale_id) {
                \App\Models\Sale::where('id', $job->sale_id)->update([
                    'job_status' => $job->status,
                ]);
            }
        }

        return redirect()->route('lab-jobs.index')->with('success', 'Bulk status updated for selected jobs.');
    }
    public function destroy(string $id) { return redirect()->route('lab-jobs.index'); }

    private function syncPendingOrdersToLabJobs(): void
    {
        $sales = \App\Models\Sale::where('order_type', 'sales_order')
            ->where('status', 'confirmed')
            ->whereNotIn('job_status', ['delivered', 'cancelled'])
            ->get();

        foreach ($sales as $sale) {
            LabJob::firstOrCreate(
                ['sale_id' => $sale->id],
                [
                    'job_no' => 'LAB-' . str_pad((string)((LabJob::max('id') ?? 0) + 1), 5, '0', STR_PAD_LEFT),
                    'branch_id' => $sale->branch_id,
                    'customer_id' => $sale->customer_id,
                    'prescription_id' => $sale->prescription_id,
                    'technician_id' => $sale->technician_id,
                    'status' => $sale->job_status === 'received' ? 'received' : 'in_lab',
                    'received_date' => $sale->invoice_date,
                    'due_date' => $sale->delivery_date,
                    'frame_type' => null,
                    'lens_type' => null,
                    'instructions' => $sale->remarks,
                ]
            );
        }
    }
}
