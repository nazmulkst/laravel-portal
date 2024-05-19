<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){
        if(Auth::id()){
            $userRole = Auth()->user()->role;

            if($userRole == 'admin'){
                return view('admin.home');
            } else if($userRole == 'dealer'){
                return view('admin.homedealer');
            } else if($userRole == 'supplier'){
                return view('admin.homesupplier');
            } else {
                return redirect()->back();
            }
        }
    }
}
