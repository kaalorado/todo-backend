<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function register(Request $request)
    {
         $validated = $request->validate([      //validate
             'name' => 'required|string|max:255',
             'email' => 'required|email|unique:users,email',
             'password' => 'required|min:6',
        ]);

        $user = User::create([    //create user
              'name' => $validated['name'],
              'email' => $validated['email'],
              'password' => Hash::make($validated['password']),   //hash password
        ]);

        $token = $user->createToken('api-token')->plainTextToken;   //genrate token

        return response()->json([     //return token
            'status' => 'success',
            'message' => 'User registered successfully',
            'token' => $token,
            'user' => $user,
        ], 201);
    }


    public function login(Request $request) {
        $credentials = $request->validate([    //validate inpute
             'email' => 'required|email',
             'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {   //check if email and passwordl exixt in d data base  
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials'
            ],  401);
        }

        $user = User::where('email', $request->email)->first();    // get the first matching e-mail form the user database

        $token = $user->createToken('api-token')->plainTextToken; // generate token

            return response()->json([
                 'status' => 'success',
                 'message' => 'Login successful',    
                 'token' => $token,     // return tokrn
                 'user' => $user,
        ]);
    }
}
