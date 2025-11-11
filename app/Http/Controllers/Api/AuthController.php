<?php

namespace App\Http\Controllers\Api;

use App\Http\Traits\GeneralTrait;
use App\Models\Deck;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendVerificationCode;
use App\Mail\SendPasswordResetCode;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Log;

class AuthController extends Controller
{

    use GeneralTrait;

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        $user->decks()->create();
        // Generate and send OTP
        $this->sendVerificationCode($user);

        return $this->successResponse($user);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'حقل البريد الإلكتروني مطلوب',
            'password.required' => 'حقل كلمة المرور مطلوب'
        ]);


        $user = User::where('email', $request->email)->first();

        if (!$user || $user->role !== 'user' || !Hash::check($request->password, $user->password)) {
            return $this->notFoundResponse('The user was not found');
        }

        if (!$user->hasVerifiedEmail()) {
            return $this->forbiddenResponse();
        }

        $token = $user->createToken('spaced-repetition-token')->plainTextToken;

        $data['user'] = [
            'name' => $user->name,
            'email' => $user->email,
            'mlanguage_id' => $user->primaryLanguage == null ? 0 : $user->primaryLanguage->id,
            'flanguage_id' => count($user->decks) == 0 ? 0 : $user->decks[0]->language_id,
            'deck_id' => $user->primaryLanguage == null ? 0 : $user->decks[0]->id,
        ];
        $data['token'] = $token;
        return $this->successResponse($data);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->successResponse();
    }

    public function verifyEmail(Request $request)
    {

        $request->validate([
            'code' => 'required|string|digits:6',
            'email' => 'required|email|exists:users,email'
        ]);

        $cacheKey = 'verification_code_' . $request->email;

        if (Cache::get($cacheKey) !== $request->code) {
            throw ValidationException::withMessages([
                'code' => ['رمز التحقق غير صحيح أو منتهي الصلاحية']
            ]);
        }

        $user = User::where('email', '=', $request->email)->first();
        // Mark email as verified
        $user->markEmailAsVerified();
        Cache::forget($cacheKey);

        // Only create token AFTER verification

        return $this->successResponse();
    }

    public function resendVerificationEmail(Request $request)
    {
        $user = User::where('email', '=', $request->email)->first();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'البريد الإلكتروني مفعل بالفعل'
            ], 400);
        }

        $this->sendVerificationCode($user);

        return $this->successResponse();
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'حقل كلمة المرور الحالية مطلوب',
            'new_password.required' => 'حقل كلمة المرور الجديدة مطلوب',
            'new_password.min' => 'يجب أن تتكون كلمة المرور الجديدة من 8 أحرف على الأقل',
            'new_password.confirmed' => 'تأكيد كلمة المرور الجديدة غير متطابق'
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['كلمة المرور الحالية غير صحيحة']
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return $this->successResponse();
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], );

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'This email is not exists'], 404);
        }

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT); // or rand(100000, 999999)
        $cacheKey = 'password_reset_code_' . $user->email;

        // Store code in cache for 15 minutes
        Cache::put($cacheKey, $code, now()->addMinutes(15));

        // Send email with code
        Mail::to($user->email)->send(new SendPasswordResetCode($code));

        return $this->successResponse();
    }

    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|digits:6',
        ]);

        $cacheKey = 'password_reset_code_' . $request->email;
        $storedCode = Cache::get($cacheKey);

        if (!$storedCode || $storedCode !== $request->code) {
            throw ValidationException::withMessages([
                'code' => ['This Code is invalid']
            ]);
        }

        // Generate a one-time token for password reset
        $resetToken = Str::random(60);
        Cache::put('password_reset_token_' . $request->email, $resetToken, now()->addMinutes(15));

        return $this->successResponse([
            'reset_token' => $resetToken
        ]);
    }

    public function resetPassword(Request $request)
    {

        Log::info($request->all());

        $request->validate([
            'email' => 'required|email|exists:users,email',
            'reset_token' => 'required|string',
            'password' => 'required|min:8|confirmed',
        ]);

        // Validate the reset token
        $tokenKey = 'password_reset_token_' . $request->email;
        $storedToken = Cache::get($tokenKey);

        if (!$storedToken || $storedToken !== $request->reset_token) {
            return $this->apiResponse(null, false, 'This reset-token is invalid', 422);
        }

        // Update password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Cleanup
        Cache::forget($tokenKey);
        Cache::forget('password_reset_code_' . $request->email);

        return $this->successResponse();
    }

    protected function sendVerificationCode(User $user)
    {
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT); // or rand(100000, 999999)
        $cacheKey = 'verification_code_' . $user->email;

        // Store code in cache for 15 minutes
        Cache::put($cacheKey, $code, now()->addMinutes(15));

        // Send email with code
        Mail::to($user->email)->send(new SendVerificationCode($code));

        return $this->successResponse();
    }

    /*     public function sendVerificationEmail(Request $request)
    // {
    //     if ($request->user()->hasVerifiedEmail()) {
    //         return response()->json([
    //             'message' => __('البريد الإلكتروني مفعل بالفعل')
    //         ], 400);
    //     }

    //     $request->user()->sendEmailVerificationNotification();

    //     return response()->json([
    //         'message' => __('تم إرسال رابط التحقق إلى بريدك الإلكتروني')
    //     ]);
    // }

    // public function verifyEmail(EmailVerificationRequest $request)
    // {
    //     if ($request->user()->hasVerifiedEmail()) {
    //         return response()->json(['message' => 'Email already verified'], 400);
    //     }

    //     if ($request->user()->markEmailAsVerified()) {
    //         event(new Verified($request->user()));
    //     }

    //     // Generate new token for immediate use
    //     $token = $request->user()->createToken('spaced-repetition-token')->plainTextToken;

    //     return response()->json([
    //         'message' => 'Email successfully verified',
    //         'verified' => true,
    //         'token' => $token
    //     ]);
    // }
    */


    public function destroyUser(Request $request)
    {
        try {
            // Validate email format
            $request->validate([
                'email' => 'required|email|exists:users,email'
            ]);

            // Find user with eager loading to optimize database queries
            $user = User::with(['decks.cards'])->where('email', $request->email)->first();

            if (!$user) {
                return $this->notFoundResponse('The User was not found');
            }

            // Use transaction to ensure all deletions succeed or fail together
            DB::transaction(function () use ($user) {
                // Loop through each deck and delete its cards first
                foreach ($user->decks as $deck) {
                    $deck->cards()->delete(); // Delete all cards associated with this deck
                }

                // Delete all associated decks
                $user->decks()->delete();

                // Delete the user
                $user->delete();
            });

            return $this->successResponse();

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}