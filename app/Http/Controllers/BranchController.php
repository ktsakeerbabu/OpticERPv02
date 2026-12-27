<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::latest()->paginate(25);
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        $this->authorizeBranchManagement();
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $this->authorizeBranchManagement();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:50'],
            'code' => ['nullable', 'string', 'max:50', 'unique:branches,code'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address_line1' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = 'BR-' . strtoupper(\Illuminate\Support\Str::random(6));
        }

        Branch::create($validated);
        return redirect()->route('branches.index')->with('success', 'Branch created successfully.');
    }

    public function show(string $id) { return redirect()->route('branches.index'); }
    public function edit(string $id) { return redirect()->route('branches.index'); }
    public function update(Request $request, string $id) { return redirect()->route('branches.index'); }
    public function destroy(string $id) { return redirect()->route('branches.index'); }

    private function authorizeBranchManagement(): void
    {
        $user = auth()->user();
        abort_unless(
            $user && (($user->role ?? 'user') === 'admin' || $user->hasPermission('Branch Management', 'add')),
            403,
            'You do not have permission to create branches.'
        );
    }
}
