<?php

namespace App\Modules\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class AuthController extends Controller
{
    #[NoReturn]
    public function register(Request $request)
    {
        // to register we need your email and password
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'first_name' => 'required|string|min:4|max:24',
            'last_name' => 'required|string|min:4|max:24',
            'password' => 'required|min:8|confirmed',
        ]);
        // dd($validated);
        // the request is successfully validated
        // create the user
        $user = new User();
        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->email = $validated['email'];
        $user->password = $validated['password']; // hashed automatically
        $user->save();

        return response()->json(["success" => true, "message" => "User registered successfully", "data" => $user]);

    }
}
