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
            ->where('id', $request->id )
            ->first();


        if (!$user) {
            return "User not found!";
        }

        if ($user->name === $request->name &&
            $request->password == $user->password ){

            if($user->role == 'Admin') {
                  session([
                'id' => $request->id,
            'name' => $request->name,
            'password' => $request->password,
            'profile' =>$user->profile,
            'role' => 'Admin' ]);
                return redirect('/employees');
            } else {
            session([
            'id' => $request->id,
            'name' => $request->name,
            'password' => $request->password,
            'profile' =>$user->profile,
            'role' => 'Employee' ]);    
            return view('test',compact('user'));}
        } else echo"Try again!";  
        
    }

    public function showtime(){
        $username = session('name');
        $id = session('id');
        $password = session('password');
        $role=session('role');
        if($role == 'Admin'){
            $data = DB::table('time')
            ->orderBy('id','desc')
            ->get();
        } else {
        $data = Time::where('employeenumber', $id)->orderBy('id','desc')->get();
        }
        return view('showtime',compact('data'));
    }
    
    public function checkin(){
        $username = session('name');
        $id = session('id');
        $password = session('password');
        DB::table('time')->insert([
        'employeenumber' =>$id,
        'name' =>$username,
        'checkin' => now('Asia/Bangkok'),
        'checkout' => now('Asia/Bangkok'),
        ]);
        echo "checkin successfully!";
        return view('checkin');   
    }

    public function checkout(){
        $username = session('name');
        $id = session('id');
        $password = session('password');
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
    return view('checkin');
    }

    public function showprofile(Request $request){

       
        $buffer=$request->profile;
        return view('showprofile',compact('buffer'));
    }
    public function latetime(){
        $username = session('name');
        $id = session('id');
        $password = session('password');
        $data = Time::where('employeenumber', $id)->whereTime('checkin','>', '08:30:00' )->orderBy('id','desc')->get();
        return view('latetime',compact('data'));   
    }

    public function earlyout(){
        $username = session('name');
        $id = session('id');
        $password = session('password');
        $data = Time::where('employeenumber', $id)->whereTime('checkout','<', '17:30:00' )->orderBy('id','desc')->get();
        return view('earlyout',compact('data'));   
    }
    public function edittime($timeid){
        $username = session('name');
        $id = session('id');
        $password = session('password');
        $data = Time::where('id', $timeid)->first();

        return view('edittime',compact('data')); 
         
    }

    public function updatetime(Request $request,$timeid){
        $username = session('name');
        $id = session('id');
        $password = session('password');
        DB::table('time')
    ->where('id', $timeid)
    ->update([
    'checkin' => $request->updatecheckin,
    'checkout'=> $request->updatecheckout
    ]);
        return redirect('/showtime');
         
    }

    public function addtime(){

        return view('addtime');
       
    }
    public function storetime(Request $request){
        $buffer= new Time();
        $buffer->employeenumber= $request->enumber;
        $buffer->name= $request->ename;
        $buffer->checkin= $request->checkintime;
        $buffer->checkout= $request->checkouttime;
        $buffer->save();
        return redirect('/showtime');
       
    }
}
    

