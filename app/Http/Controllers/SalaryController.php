<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\salary;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('salary.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function explaination(Request $request)
    {
        $salary= new salary();
        $salary->salary = $request->salary;
        $salary->payrate = (float) $salary->salary / 20;
        $salary->fine = 0;
        $salary->payleave = 10;
        $salary->annualleave = 10;
        $salary->withoutpaidleave = 30;
        $salary->overtime = 1;
        $salary->totalsalary = $salary->salary + ($salary->payrate * $salary->overtime * 1.5);  
        return view('salary.explain',compact('salary') );
    }


}
