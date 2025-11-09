<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request (API Login).
     *
     * সেশন-ভিত্তিক লগইনের পরিবর্তে Sanctum Token ব্যবহার করে লগইন হ্যান্ডেল করা হচ্ছে।
     */
    public function store(Request $request): JsonResponse
    {
        // ১. ইনপুট ডেটা ভ্যালিডেশন
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // ২. ইমেল দ্বারা ইউজারকে খোঁজা
        $user = User::where('email', $request->email)->first();

        // ৩. ইউজার পাওয়া না গেলে বা পাসওয়ার্ড ভুল হলে ত্রুটি দেওয়া
        if (!$user || !Hash::check($request->password, $user->password)) {
            // auth.failed মেসেজটি ভাষা ফাইলে সংজ্ঞায়িত করা আছে
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')], 
            ]);
        }

        // ৪. পুরনো সব টোকেন বাতিল করে নতুন টোকেন তৈরি করা (ঐচ্ছিক, তবে নিরাপত্তা বাড়ায়)
        $user->tokens()->delete();
        
        // ৫. নতুন Sanctum Token তৈরি
        $token = $user->createToken('auth_token')->plainTextToken;

        // ৬. ইউজার ডেটা এবং টোকেন JSON রেসপন্সে পাঠানো
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    /**
     * Destroy an authenticated session (API Logout).
     */
    public function destroy(Request $request): Response
    {
        // API লগআউটের জন্য, বর্তমান ব্যবহৃত টোকেনটি মুছে ফেলা হয়।
        // auth:sanctum মিডলওয়্যার ব্যবহার করলে $request->user() পাওয়া যায়।
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->noContent();
    }
}
