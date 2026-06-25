<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $employees = new Employee();

        return view('employees.create', compact('employees'));
        
    }

    public function store(StoreEmployeeRequest $request)
    {
        Employee::create($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado creado exitosamente.');
    }

    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado actualizado.');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }

}
//<!-------------------------------------------->
//namespace App\Http\Controllers;

// use App\Http\Requests\StoreEmployeeRequest;
// use App\Http\Requests\UpdateEmployeeRequest;
// use Illuminate\Http\Request;
// use App\Models\Employee;

//class EmployeeController extends Controller
{
    // public function index() {
    //     $employees = Employee::all();
    //     return view('employees.index', compact('employees'));
    // }

    // public function create() {
    //     $employee = new Employee();
    //     return view('employees.create', compact('employee'));
    // }

    // public function store(StoreEmployeeRequest $request) {
    //     Employee::create($request->validated());
    //     return redirect()->route('employees.index')->with('success','Empleado creado exitosamente.');
    // }

    // public function show(string $id) {
    //     $employee = Employee::findOrFail($id);
    //     return view('employees.show', compact('employee'));
    // }

    // public function edit(string $id) {
    //     $employee = Employee::findOrFail($id);
    //     return view('employees.edit', compact('employee'));
    // }

    // public function update(UpdateEmployeeRequest $request, string $id) {
    //     $employee = Employee::findOrFail($id);
    //     $employee->update($request->validated());
    //     return redirect()->route('employees.index')->with('success','Empleado actualizado.');
    // }

    // public function destroy(string $id) {
    //     $employee = Employee::findOrFail($id);
    //     $employee->delete();
    //     return redirect()->route('employees.index')->with('success','Employee eliminado correctamente.');
    // }
}
