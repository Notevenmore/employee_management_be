<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('access-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request) {
      if (!$request->user() || !$request->user()->currentAccessToken()) {
          return response()->json([
              'message' => 'Token tidak valid atau sudah logout',
              'success' => false
          ], 400);
      }
      
      $request->user()->currentAccessToken()->delete();
      
      return response()->json([
        'message' => 'Berhasil keluar dari situs',
        'success' => true
      ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
