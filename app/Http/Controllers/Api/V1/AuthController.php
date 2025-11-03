<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class AuthController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::once($validated)) {
            throw new AuthenticationException('Invalid credentials.');
        }

        $token = Auth::user()->createToken('token');

        return ['token' => $token->plainTextToken];
    }

    public function destroy(User $user)
    {
        Auth::user()->currentAccessToken()->delete();

        return Response::noContent();
    }
}
