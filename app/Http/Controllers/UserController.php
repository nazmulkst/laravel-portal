<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
Use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function getRoles($role){
        $roles = [];
        if($role == 'admin'){
            $roles = [
                'admin',
                'dealer',
                'supplier'
            ];
        } else if($role == 'dealer'){
            $roles = ['supplier'];
        }

        return $roles;
    }
    public function index(){
        $role = Auth::user()->role;
        $userId = Auth::user()->id;
        if($role == 'admin')
            $userList = User::where('id', '!=', $userId)->orderBy('id', 'DESC')->get();
        else if($role == 'dealer')
            $userList = User::where('parent_id', '=', $userId)->orderBy('id', 'DESC')->get();
        else
            $userList = [];

        $roles = $this->getRoles($role);

        return view('admin.user.index', compact('userList', 'roles'));
    }

    public function create(){
        // $userList = User::where('id', '!=', Auth::user()->id)->orderBy('id', 'DESC')->get();
        $dealerList = User::select('id', 'name', 'parent_id')->where('role', 'dealer')->get();
        $role = Auth::user()->role;
        $roles = $this->getRoles($role);
        return view('admin.user.create', compact('dealerList', 'roles'));
    }

    public function store(Request $request)
    {
        if(empty($request->role)){
            $request->role = 'supplier';
        }


        $role = Auth::user()->role;
        $roles = $this->getRoles($role);

        if($request->role == 'supplier' && $role == 'admin'){
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'role' => ['required', 'string'],
                'parent_id' => ['required', 'integer'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
        } else {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                //'role' => ['required', 'string'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
        }

        if (in_array($request->role, $roles)) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'parent_id' => $request->parent_id ? $request->parent_id : Auth::user()->id,
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect('/admin/user/index');
    }


    public function delete($id)
    {
        // $currentUser = Auth::user();
        $user = User::where('id', $id)->first();
        if ($id != 1) {
                $childUser = User::where('parent_id', '=', $id)->where('role', '=', 'supplier');
                if($childUser->count() > 0)
                    $childUser->delete();
            $user->delete();
        }
        return redirect('/admin/user/index');
    }

    public function edit($id)
    {
        $role = Auth::user()->role;
        $roles = $this->getRoles($role);
        $user = User::select('id', 'role', 'name', 'email', 'parent_id')->where('id', $id)->first();
        $dealerList = User::select('id', 'name')->where('role', 'dealer')->get();
        return view('admin.user.edit', compact('user', 'dealerList', 'roles'));
    }

    public function update(Request $request)
    {
        if(empty($request->role)){
            $request->role = 'supplier';
        }
        $role = Auth::user()->role;
        $roles = $this->getRoles($role);

        if($request->role == 'supplier' && $role == 'admin'){
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'role' => ['required', 'string'],
                'parent_id' => ['required', 'integer']
            ],
            [
                'parent_id.required' => 'The Parent User Field is required'
            ]
        );
        } else {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                // 'role' => ['required', 'string']
            ]);
        }


        if (in_array($request->role, $roles)) {
            $user = User::where('id', $request->id)->first();
            $user->name = $request->name;
            $user->role = $request->role;
            if($role == 'admin'){
                $user->parent_id = $request->role == 'supplier' ? $request->parent_id : Auth::user()->id;
            }
            
            $user->save();
        }

        return redirect('/admin/user/index');
    }

    public function profile()
    {
        $user = User::find(Auth::user()->id);
        return view('admin.user.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        if ($request->password) {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
        } else {
            $request->validate([
                'name' => ['required', 'string', 'max:255']
            ]);
        }


        $user = User::find(Auth::user()->id);
        $user->name = $request->name;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return back()->with('message', 'Profile Updated Successfully.');
        // return back();
    }
}
