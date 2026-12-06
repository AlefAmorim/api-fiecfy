<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Mail\WelcomeMail;
use App\Models\Playlist;
use Exception;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function register(AuthRequest $request): JsonResponse
    {
        try{
            $validated = $request->validated();
            $validated["password"] = Hash::make($validated["password"]);
            $validated["pic_url"] = asset("/defaults/default_profile_pic.png");
            $user = User::create($validated);
            Playlist::create([
                "name" => "Favorites",
                "public" => false,
                "picture_url" => asset("/defaults/bg_default_playlist_favorites.jpg"),
                "user_id" => $user->id
            ]);
            Mail::to($user, $user->name)->send(new WelcomeMail($user->name));
            return response()->json([
                "message" => "Register made successfully!",
                "data" => $user
            ], 200);
        } catch(Throwable $e) {
            if($e->getCode() == "23000") {
                return response()->json([
                    "message" => "If this email is not yet registered, you will receive a email shortly.",
                ], 400);
            }
            return response()->json([
                "error" => "Internal server error!",
            ], 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {

            $credentials = $request->validate([
                "email" => "required|email",
                "password" => "required|min:8"
            ]); 
    
            if (!Auth::attempt($credentials)) {
                return response()->json(['error' => "Email or password wrong!"], 400);
            }
    
            $user =  User::whereEmail($request['email'])->firstOrFail();
    
            if (!$user) {
                throw new Exception("Not found");
            }
    
            $token = $user->createToken('auth-token')->plainTextToken;
    
    
            return response()->json([
                'tkn' => $token,
                'data' => $user
            ]);
        } catch(Throwable $e) {
            if($e instanceof ValidationException) {
                return response()->json([
                    "error" => "Email or password wrong!"
                ], 400);
            }

            return response()->json([
                    "error" => "Fail on login! Try again later."
                ], 500);
        }
    }
    public function me(Request $request)
    {
        $user = $request->user()->toResource();
            return response()->json([
                "data" => $user
            ], 200);    
    }
}
