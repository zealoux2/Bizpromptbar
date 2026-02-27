<?php

namespace App\Http\Controllers\Api\Staff;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends BaseController
{
    public function login(Request $request)
    {
        $request->validate([
            'loginid' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::guard('staff')->attempt([
            'loginid' => $request->loginid,
            'password' => $request->password,
        ])) {
            return $this->error('Invalid credentials', 401);
        }

        $staff = Auth::guard('staff')->user();
        $bar = $staff->bar;

        $user = $bar->owner;

        return $this->success([
            'staff' => $staff,
            'token' => $staff->createToken('staff-token')->plainTextToken,
            'bar' => [
                'id' => $bar->id,
                'currency' => $user->currency,
            ]
        ], 'Login successful');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->success([], 'Logged out');
    }
}