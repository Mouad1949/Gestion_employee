<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employe = Employee::get();
        return view('Employes.index')->with('employe' , $employe);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $status = 'create';
      return view('Employes.create')->with('status',$status);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
        $employe = new Employee();
        $employe->email = $request->input('email');
        $employe->first_name = $request->input('first_name');
        $employe->last_name = $request->input('last_name');
        $employe->poste = $request->input('poste');
        $employe->save();
        return redirect('/employees')->with('status','Employee Added Successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employes.show')->with('employee',$employee);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $status = 'update';
        return view('employes.create')->with('employee',$employee)->with('status',$status);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::find($id);
        $employee->email = $request->input('email');
        $employee->first_name = $request->input('first_name');
        $employee->last_name = $request->input('last_name');
        $employee->poste = $request->input('poste');
        $employee->update();
        return redirect('/employees')->with('status','Employee Edit Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $employee = Employee::find($id);
        $employee->delete();
        return redirect('/employees')->with('status','Employee Delete Successfully');
    }
}
