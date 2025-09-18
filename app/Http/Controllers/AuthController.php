<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // tao token de thuc hien cac chuc nang khac nhu getAll
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'status' => 'active'
        ]);

         $token = $user->createToken('api-token')->plainTextToken;

         return response()->json([
            'success' => true,
            'message' => 'User resgister successfully',
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
        ], 201);
    }
    public function login(Request $request)
    {
          try {
           $credentials=  $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);
            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'response_code' => 401,
                    'status'        => 'error',
                    'message'       => 'Unauthorized',
                   ], 401);
            }
            // if (!Auth::attempt($request->only('email', 'password'))) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Unauthenticated AuthController.',
            //     ], 401);
            // }

            $user = Auth::user();
            $token = $user->createToken('token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function logout(Request $request)
    {
        $request()->user()->tokens()->delete();

        return response()->json([
            'succes' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => $request->user(),
        ]);
    }
}