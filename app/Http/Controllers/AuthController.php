<?php

namespace App\Http\Controllers;

use App\Enums\Authorization\PermissionStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    /**
     * 登入並取得 JWT Token
     *
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->only('account', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['error' => '帳號或密碼錯誤'], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * 回傳當前登入者資訊
     *
     * @return JsonResponse
     */
    public function me(): JsonResponse
    {
        return response()->json(Auth::guard('api')->user());
    }

    /**
     * 登出（使 token 失效
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        try {
            Auth::guard('api')->logout();

            return response()->json(['message' => '已登出']);
        } catch (JWTException $e) {
            return response()->json(['error' => '無法登出'], 500);
        }
    }

    /**
     * 刷新 token
     *
     * @return JsonResponse
     */
    public function refresh(): JsonResponse
    {
        try {
            $newToken = Auth::guard('api')->refresh();

            return $this->respondWithToken($newToken);
        } catch (JWTException $e) {
            return response()->json(['error' => '無法刷新 token'], 401);
        }
    }

    /**
     * 回傳格式化的 token 資訊
     *
     * @return JsonResponse
     */
    protected function respondWithToken($token): JsonResponse
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => Auth::guard('api')->factory()->getTTL() * 60,
            'user'         => Auth::user()
        ]);
    }
}
