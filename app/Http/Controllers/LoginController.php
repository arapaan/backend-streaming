<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\AuthRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\error;

class LoginController extends Controller
{
    use ApiResponse;
    public function __invoke(Request $request)
    {
        try {
            $validate = Validator::make($request->all(), [
                'email' => 'required|email|string',
                'password' => 'required|string|min:8',
            ]);

            if($validate->fails()) {
                return $this->errorResponse($validate->errors()->toArray(), 401);
            }

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->errorResponse('Invalid credentials', 401);
            }

            $token = $user->createToken('authToken')->plainTextToken;

            return $this->successResponse([
                'user' => $user,
                'token_type' => 'Bearer',
                'token' => $token, 
            ], 'Berhasil login', 200);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), $e->getCode() ?: 500);
        }        
    }
}
