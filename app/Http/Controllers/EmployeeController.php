<?php
namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('branch')->latest()->paginate(25);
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
            'username'       => ['nullable','string','min:3','max:50','alpha_num','unique:employees,username'],
            'password'       => ['nullable','string','min:6'],
            'role'           => ['required','in:admin,sales_staff,optometrist,accountant,technician'],
            'designation'    => ['nullable','string','max:100'],
            'phone'          => ['nullable','string','max:50'],
            'email'          => ['nullable','email','max:255'],
            'date_of_joining'=> ['nullable','date'],
            'is_active'      => ['nullable','boolean'],
            'is_sales_person'=> ['nullable','boolean'],
        ]);

        if (!empty($v['password'])) {
            $v['password'] = Hash::make($v['password']);
        } else {
            unset($v['password']);
        }

        Employee::create($v);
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
            'username'       => ['nullable','string','min:3','max:50','alpha_num','unique:employees,username,'.$id],
            'password'       => ['nullable','string','min:6'],
            'role'           => ['required','in:admin,sales_staff,optometrist,accountant,technician'],
            'designation'    => ['nullable','string','max:100'],
            'phone'          => ['nullable','string','max:50'],
            'email'          => ['nullable','email','max:255','unique:employees,email,'.$id],
            'date_of_joining'=> ['nullable','date'],
            'is_active'      => ['nullable','boolean'],
            'is_sales_person'=> ['nullable','boolean'],
        ]);

        if (!empty($v['password'])) {
            $v['password'] = Hash::make($v['password']);
        } else {
            unset($v['password']);
        }

        $employee->update($v);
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
}
