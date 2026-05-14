<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\employees;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $data = employees::all();
        return view('home',compact('data'));
    }

   

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $path = $request->file('profile')->store('Images', 'public');
        $data = New employees();
        
        $data->id = $request->id;
        $data->name = $request->name;
        $data->password = $request->password;
        $data->role = $request->role;
        $data->estartdate = now();
        $data->created_at = now();
        $data->updated_at = now();
        $data->profile =$path;
        $data->save();
        return redirect('/employees');
    }

    /**
     * Display the specified resource.
     */
    public function show(employees $employee)
    {
        
        return view('show',compact('employee'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(employees $employee)
    {
        return view('edit',compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, employees $employee)
    {
        $path = $request->file('profile')->store('Images', 'public');
        $employee->id = $request->id;
        $employee->name = $request->name;
        $employee->password = $request->password;
        $employee->role = $request->role;
        $employee->profile=$path;
        $employee->estartdate = now();
        $employee->created_at = now();
        $employee->updated_at = now();
        $employee->save();
        return redirect('/employees');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(employees $employee)
    {
        $employee->truncate();
        return redirect('/employees');
    }

}
