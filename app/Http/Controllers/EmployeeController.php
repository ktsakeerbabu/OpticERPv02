<?php
namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['branch', 'user'])->latest()->paginate(25);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('employees.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'branch_id'      => ['required','exists:branches,id'],
            'name'           => ['required','string','max:255'],
            'username'       => ['nullable','string','min:3','max:50','alpha_num', 'unique:employees,username', 'unique:users,username'],
            'password'       => ['nullable','string','min:6','required_with:username'],
            'role'           => ['required','in:admin,sales_staff,accountant,technician'],
            'designation'    => ['nullable','string','max:100'],
            'phone'          => ['nullable','string','max:50'],
            'email'          => ['nullable','email','max:255','unique:employees,email','unique:users,email'],
            'date_of_joining'=> ['nullable','date'],
            'is_active'      => ['nullable','boolean'],
            'is_sales_person'=> ['nullable','boolean'],
        ]);

        DB::transaction(function () use ($v) {
            $plainPassword = $v['password'] ?? null;
            if ($plainPassword) {
                $v['password'] = Hash::make($plainPassword);
            } else {
                unset($v['password']);
            }

            $employee = Employee::create($v);

            if (!empty($v['username'])) {
                $email = $v['email'] ?: $this->loginEmail($v['username']);
                User::create([
                    'name' => $employee->name,
                    'username' => $employee->username,
                    'email' => $email,
                    'password' => Hash::make($plainPassword),
                    'role' => $employee->role === 'admin' ? 'admin' : 'user',
                    'branch_id' => $employee->branch_id,
                ]);
            }
        });

        return redirect()->route('employees.index')->with('success','Employee saved.');
    }

    public function show(string $id) { return redirect()->route('employees.index'); }
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('employees.edit', compact('employee', 'branches'));
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        $v = $request->validate([
            'branch_id'      => ['required','exists:branches,id'],
            'name'           => ['required','string','max:255'],
            'username'       => ['nullable','string','min:3','max:50','alpha_num', Rule::unique('employees','username')->ignore($id), Rule::unique('users','username')->ignore($employee->user?->id)],
            'password'       => ['nullable','string','min:6'],
            'role'           => ['required','in:admin,sales_staff,accountant,technician'],
            'designation'    => ['nullable','string','max:100'],
            'phone'          => ['nullable','string','max:50'],
            'email'          => ['nullable','email','max:255', Rule::unique('employees','email')->ignore($id), Rule::unique('users','email')->ignore($employee->user?->id)],
            'date_of_joining'=> ['nullable','date'],
            'is_active'      => ['nullable','boolean'],
            'is_sales_person'=> ['nullable','boolean'],
        ]);

        DB::transaction(function () use ($v, $employee) {
            $oldUsername = $employee->username;
            $linkedUser = $oldUsername ? User::where('username', $oldUsername)->first() : null;
            $plainPassword = $v['password'] ?? null;

            if ($plainPassword) {
                $v['password'] = Hash::make($plainPassword);
            } else {
                unset($v['password']);
            }

            $employee->update($v);

            if (!empty($employee->username)) {
                $userData = [
                    'name' => $employee->name,
                    'username' => $employee->username,
                    'email' => $employee->email ?: ($linkedUser?->email ?: $this->loginEmail($employee->username)),
                    'role' => $employee->role === 'admin' ? 'admin' : 'user',
                    'branch_id' => $employee->branch_id,
                ];
                if ($plainPassword) {
                    $userData['password'] = Hash::make($plainPassword);
                }

                if ($linkedUser) {
                    $linkedUser->update($userData);
                } else {
                    if (!$plainPassword) {
                        throw ValidationException::withMessages(['password' => 'Enter a password to create login access for this employee.']);
                    }
                    User::create($userData + ['password' => Hash::make($plainPassword)]);
                }
            }
        });

        return redirect()->route('employees.index')->with('success','Employee updated.');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success','Employee deleted.');
    }
    public function accounts() { return view('employees.accounts'); }
    public function attendance() { return view('employees.simple-placeholder', ['title'=>'Attendance']); }
    public function leave()      { return view('employees.simple-placeholder', ['title'=>'Leave Management']); }
    public function payroll()    { return view('employees.simple-placeholder', ['title'=>'Payroll']); }

    private function loginEmail(string $username): string
    {
        return $username . '@optical.local';
    }
}
