<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\salary;
use Illuminate\Http\Request;
use Illuminate\Session\Store;

class SalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $username = session('name');
        $id = session('id');
        $password = session('password');
        $role=session('role');
        if($role == 'Admin'){
        $salary = salary::all();
        return view('salary.index',compact('salary'));
        } else { 
        $salary = salary::where('id', $id)->first();
        return view('salary.user',compact('salary'));

        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('salary.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $salary = new salary();
        $salary->id = $request->id;
        $salary->salary = $request->salary;
        $salary->payrate = (float) $salary->salary / 20;
        if($request->fine <= 3){
            $salary->fine = 0;
        } else {
            $salary->fine = (float) ($request->fine - 3.0) ;
        }
        $salary->payleave = 10;
        $salary->annualleave = 10;
        $salary->withoutpaidleave = $request->withoutpaidleave;
        $salary->overtime = $request->overtime;
        $totalreduction = (float) (($salary->fine * 0.5) + $salary->withoutpaidleave) * $salary->payrate;
        $salary->totalsalary = $salary->salary +($salary->payrate * 1.5 *($salary->overtime)) - $totalreduction;
        $salary->save();
        return redirect('/salarys');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = salary::findOrFail($id);
        return view('salary.show',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = salary::findOrFail($id);
        return view('salary.edit',compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = salary::findOrFail($id);
        $data->id = $request->id;
        $data->salary = $request->salary;
        $data->payrate = (float) $data->salary / 20;
        $data->fine = $request->fine;
        $data->payleave = $request->payleave;
        $data->annualleave = $request->annualleave;
        $data->withoutpaidleave = $request->withoutpaidleave;
        if($request->fine <= 3){
            $finecount = 0;
        } else {
            $finecount = (float) ($request->fine - 3.0) ;
        }
        $totalreduction = (float) (($finecount * 0.5) + $data->withoutpaidleave) * $data->payrate;
        $data->overtime = $request->overtime;
        $data->totalsalary = $data->salary +($data->payrate * 1.5 *($data->overtime)) - $totalreduction;
        $data->save();
        return redirect('/salarys');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data =  salary::findOrFail($id);
        $data->delete();
        return redirect('/salarys');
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
