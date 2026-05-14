<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function addprofile(Request $request){

        $path = $request->file('propic')->store('Images', 'public');

       $buffer= new profile();
        $buffer->profile= $path;
        $buffer->save();
        return redirect('/testing');
    }

    public function showprofile(Request $request){

        $data = profile::all();
       return view('showprofile',compact('data'));
    }

}
