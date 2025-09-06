<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
	$validator = Validator::make($request->all(), [
	    'email' => 'required|email',
	    'password' => 'required',
	]);

	if ($validator->fails()) {
	    return response()->json($validator->errors(), 422);
	}

	$credentials = $request->only('email', 'password');

	if (!$token = auth()->guard('api_admin')->attempt($credentials)) {
	    return response()->json([
		'success' => false,
		'message' => 'Email atau Password salah'
	    ], 401);
	}

	return response()->json([
	    'success' => true,
	    'user' => auth()->guard('api_admin')->user(),
	    'token' => $token
	], 200);
     }

     public function getUser()
     {
	return response()->json([
	    'success' => true,
	    'user' => auth()->guard('api_admin')->user()
	]);
     }

     public function refreshToken(Request $request)
     {
	$refreshToken = JWTAuth::refresh(JWTAuth::getToken());
	$user = JWTAuth::setToken($refreshToken)->toUser();
	$request->headers->set('Authorization', 'Bearer '.$refreshToken);

	return response()->json([
	    'success' => true,
	    'user' => $user,
	    'token' => $refreshToken,
	]);
      }

      public function logout()
      {
	JWTAuth::invalidate(JWTAuth::getToken());
	return response()->json(['success' => true]);
      }
}
