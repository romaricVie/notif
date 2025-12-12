<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dd("admins");
        $users = User::all();
        return view('admins.index', compact('users'));
     
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('register.register');

    }


   

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
      //dd('storage!');
      $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required',
        ]);
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->save();


        return redirect()->route('users.index')->with('success', 'User created successfully');


    }


    //Login



    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
