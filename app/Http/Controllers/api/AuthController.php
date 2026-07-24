<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{


public function login(Request $request)
     {
        $credentials = $request->validate([
             'email' => 'required|email',
             'password' => 'required',
         ]);


        $user = User::where('email', $credentials['email'])
            ->first();

        if (!$user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        $response = [
            'user' => $user,
            'token' => $token,
        ];

        return response($response, 200);

     }



    public function register(Request $request)
    {

        $validated = $request->validate([


            'name' => ['required', 'string', 'max:255'],


            'email' => ['required', 'email', 'unique:users,email'],


            'password' => ['required', 'string', 'min:8'],
        ]);




        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make($validated['password']),
        ]);


        $token = $user->createToken('api-token')->plainTextToken;



        return response()->json([
            'user'  => $user,   // dados do usuário recém-criado
            'token' => $token,  // o "crachá" para ele já poder usar a API
        ], 201);

    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso!'
        ]);
    }


    public function user(Request $request){
    return response()->json($request->user());
    }


 }



