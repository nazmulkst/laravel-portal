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
                $totalDealer = User::where('role', '=', 'dealer')->count();
                $totalSupplier = User::where('role', '=', 'supplier')->count();
                return view('admin.home', compact('totalDealer', 'totalSupplier'));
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
