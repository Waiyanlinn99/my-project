<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\employees;
use App\Models\Time;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimeController extends Controller
{
    public function validate(Request $request)
    {
        $user = DB::table('employees')
            ->where('id', $request->id)
            ->first();

        if (!$user) {
            return "User not found!";
        }

        if ($user->name === $request->name &&
            $request->password == $user->password){

            if($user->role == 'Admin') {
                  session([
                'id' => $request->id,
            'name' => $request->name ]);
                return redirect('/employees');
            } else {
            session([
            'id' => $request->id,
            'name' => $request->name ]);    
            return view('test',compact('user'));}
        } else echo"Try again!";  
        
    }

    public function time(Request $request){
        $data = new employees();
        $data->id = $request->id;
        $data->name = $request->name;
        $data->password = $request->password;
        echo $request->id . "and " . $request->name;

        return view('test',compact('data'));
    }
    public function checkin(){
        $username = session('name');
        $id = session('id');
        DB::table('time')->insert([
        'employeenumber' =>$id,
        'name' =>$username,
        'checkin' => now('Asia/Bangkok'),
        'checkout' => now(),
        ]);
    echo "checkin successfully!";
    return view('checkin');
       
        
    }
    public function checkout(){
        $username = session('name');
        $id = session('id');
        $time = DB::table('time')
    ->where('employeenumber', $id)
    ->orderBy('checkin', 'desc')
    ->first();
    DB::table('time')
    ->where('id', $time->id)
    ->update([
    'checkout' => now('Asia/Bangkok')
    ]);
    echo "checkout successfully!";
    }
}
    

