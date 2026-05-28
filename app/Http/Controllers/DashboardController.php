<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Request as HttpFoundationRequest;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{

    //
    public function index()
    {
        $users = User::all();
        $count_users = $users->count();
        return view('dashboard',[
            'count_users' => $count_users,
            'users' => $users,
        ]);
    }

    public function show($id)
    {
        $user = User::find($id);
        return view('viewUser',[
            'user' => $user,
        ]);
    }

    public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('dashboard');
    }

    public function update($id)
    {
        $user = User::find($id);
        $user->update([
            'name' => "Update: ".$user->name,
        ]);
        return redirect()->route('dashboard');
    }

    public function delete($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('dashboard');
    }
}
