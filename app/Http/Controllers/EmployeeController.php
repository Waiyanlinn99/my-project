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
        $data = New employees();
        
        $data->id = $request->id;
        $data->name = $request->name;
        $data->password = $request->password;
        $data->role = $request->role;
        $data->estartdate = now();
        $data->created_at = now();
        $data->updated_at = now();
        $data->save();
        return redirect('/employees');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = employees::findOrFail($id);
        session([
                'id' => $id, ]);
        return view('show',compact('employee'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = employees::findOrFail($id);
        return view('edit',compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = employees::findOrFail($id);
        $employee->id = $request->id;
        $employee->name = $request->name;
        $employee->password = $request->password;
        $employee->role = $request->role;
        $employee->estartdate = now();
        $employee->created_at = now();
        $employee->updated_at = now();
        $employee->save();
        return redirect('/employees');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        employees::findOrFail($id)->delete();
        return redirect('/employees');
    }

    public function checkin( )
    {
       return view('check');
    }

    public function checkout( )
    {
       
    }

    public function valid(Request $request)
    {
       $employee = employees::findOrFail($request->id);
        $Emp = New employees();
        $Emp->username = $request->username;
        $Emp->code = $request->code;
        $Emp->password = $request->password;

        return view('valid',compact('Emp'));

    }
}
