<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department')->orderBy('name')->paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        // Tidak perlu kirim departemen kalau kamu mau ketik manual
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:employees,email',
            'position'=>'required|string|max:255',
            'salary'=>'nullable|numeric',
            'department_name'=>'required|string|max:255',
        ]);

        $department = Department::firstOrCreate(['name' => $request->department_name]);

        Employee::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'position'=>$request->position,
            'salary'=>$request->salary,
            'department_id'=>$department->id
        ]);

        return redirect()->route('employees.index')->with('success','Karyawan berhasil ditambahkan!');
    }

    public function show(Employee $employee)
    {
        $employee->load('department');
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        // pass employee and department name so input prefill
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:employees,email,'.$employee->id,
            'position'=>'required|string|max:255',
            'salary'=>'nullable|numeric',
            'department_name'=>'required|string|max:255',
        ]);

        $department = Department::firstOrCreate(['name' => $request->department_name]);

        $employee->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'position'=>$request->position,
            'salary'=>$request->salary,
            'department_id'=>$department->id
        ]);

        return redirect()->route('employees.index')->with('success','Karyawan berhasil diperbarui!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success','Karyawan berhasil dihapus!');
    }

    // optional export csv
    public function export()
    {
        $employees = Employee::with('department')->get();
        $csv = "Nama,Email,Jabatan,Departemen,Gaji\n";
        foreach($employees as $e){
            $csv .= "\"{$e->name}\",\"{$e->email}\",\"{$e->position}\",\"".($e->department->name ?? '')."\",\"{$e->salary}\"\n";
        }
        return response($csv,200,[
            'Content-Type'=>'text/csv',
            'Content-Disposition'=>'attachment; filename="employees.csv"'
        ]);
    }
}
