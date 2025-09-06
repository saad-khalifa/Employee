<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;
class EmployeeController extends Controller
{
    // عرض قائمة الموظفين مع الترقيم
    public function index()
    {
        $employees = Employee::with('department')->paginate(10);
        return view('employees.index', compact('employees'));
    }

    // إنشاء موظف جديد
    public function create()
    {
        $departments = Department::all();
        return view('employees.create', compact('departments'));
    }

    // تخزين موظف جديد في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'salary' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index');
    }

    // عرض تفاصيل الموظف
    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    // عرض نموذج لتعديل الموظف
    public function edit(Employee $employee)
    {
        $departments = Department::all();
        return view('employees.edit', compact('employee', 'departments'));
    }

    // تحديث بيانات الموظف
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'salary' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index');
    }

    // حذف الموظف
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index');
    }


public function exportPdf()
{
    $employees = Employee::all();
    $pdf = PDf::loadView('employees.pdf', compact('employees'));
    return $pdf->download('employees.pdf');
}


public function export()
{
    return Excel::download(new EmployeesExport, 'employees.csv');
}

}
